<?php

use App\Ai\GeminiResumeAnalyzer;
use App\Ai\PdfDocxDocumentParser;
use App\Services\ResumeStorageService;
use Cloudinary\Api\Upload\UploadApi;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Shagalni\Shared\Ai\AnalysisResult;
use Shagalni\Shared\Ai\NonRetryableAnalysisException;
use Shagalni\Shared\Ai\RetryableAnalysisException;
use Shagalni\Shared\Ai\UnsupportedResumeException;
use Shagalni\Shared\Models\ResumeSnapshot;

it('extracts readable text from a DOCX resume using the snapshot public ID', function () {
    $text = 'This resume contains enough readable text to pass the minimum length validation in the parser.';
    $signedUrl = 'https://cloudinary.example/signed-resume';
    $uploadApi = Mockery::mock(UploadApi::class);
    $uploadApi->shouldReceive('privateDownloadUrl')
        ->once()
        ->withArgs(fn (string $publicId, string $format, array $options): bool => $publicId === 'resume-snapshots/test.docx'
            && $format === ''
            && $options['resource_type'] === 'raw'
            && $options['type'] === 'authenticated'
            && $options['expires_at'] >= time()
        )
        ->andReturn($signedUrl);

    app()->instance(ResumeStorageService::class, new ResumeStorageService($uploadApi));
    Http::preventStrayRequests();
    Http::fake([
        $signedUrl => Http::response(resumeAiDocxBytes($text)),
    ]);

    $snapshot = new ResumeSnapshot(['file_path' => 'resume-snapshots/test.docx']);

    expect(app(PdfDocxDocumentParser::class)->extract($snapshot))
        ->toContain($text);

    Http::assertSent(fn (Request $request): bool => $request->url() === $signedUrl);
});

it('extracts readable text from a PDF resume', function () {
    $signedUrl = 'https://cloudinary.example/signed-resume';
    $uploadApi = Mockery::mock(UploadApi::class);
    $uploadApi->shouldReceive('privateDownloadUrl')->once()->andReturn($signedUrl);

    app()->instance(ResumeStorageService::class, new ResumeStorageService($uploadApi));
    Http::preventStrayRequests();
    Http::fake([
        $signedUrl => Http::response(resumeAiPdfBytes('Experienced PHP developer with secure systems delivery experience.')),
    ]);

    $snapshot = new ResumeSnapshot(['file_path' => 'resume-snapshots/test.pdf']);

    expect(app(PdfDocxDocumentParser::class)->extract($snapshot))
        ->toContain('Experienced PHP developer');
});

it('rejects unsupported and missing resume snapshots as invalid input', function () {
    expect(fn () => app(PdfDocxDocumentParser::class)->extract(
        new ResumeSnapshot(['file_path' => 'resume-snapshots/test.txt'])
    ))->toThrow(UnsupportedResumeException::class);

    $signedUrl = 'https://cloudinary.example/signed-resume';
    $uploadApi = Mockery::mock(UploadApi::class);
    $uploadApi->shouldReceive('privateDownloadUrl')->once()->andReturn($signedUrl);
    app()->instance(ResumeStorageService::class, new ResumeStorageService($uploadApi));
    Http::preventStrayRequests();
    Http::fake([
        $signedUrl => Http::response('missing snapshot', 404),
    ]);

    expect(fn () => app(PdfDocxDocumentParser::class)->extract(
        new ResumeSnapshot(['file_path' => 'resume-snapshots/missing.pdf'])
    ))->toThrow(UnsupportedResumeException::class);
});

it('marks transient resume storage errors retryable without exposing the signed URL', function () {
    $signedUrl = 'https://cloudinary.example/private?signature=must-not-be-logged';
    $uploadApi = Mockery::mock(UploadApi::class);
    $uploadApi->shouldReceive('privateDownloadUrl')->once()->andReturn($signedUrl);
    app()->instance(ResumeStorageService::class, new ResumeStorageService($uploadApi));
    Http::preventStrayRequests();
    Http::fake([
        $signedUrl => Http::response('provider unavailable', 503),
    ]);

    try {
        app(PdfDocxDocumentParser::class)->extract(new ResumeSnapshot([
            'file_path' => 'resume-snapshots/test.pdf',
        ]));
        test()->fail('Expected a retryable storage error.');
    } catch (RetryableAnalysisException $exception) {
        expect($exception->getMessage())
            ->not->toContain('must-not-be-logged')
            ->not->toContain('https://');
    }
});

it('sends only the resume and job data to the configured Gemini model', function () {
    configureGeminiForTest();
    Http::preventStrayRequests();
    Http::fake([
        'https://generativelanguage.googleapis.com/v1beta/models/test-model:generateContent' => Http::response([
            'candidates' => [[
                'content' => [
                    'parts' => [['text' => '{"score":82,"feedback":"Good fit"}']],
                ],
            ]],
        ]),
    ]);

    $result = app(GeminiResumeAnalyzer::class)->analyze('Distinctive resume text', [
        'title' => 'Senior Engineer',
        'description' => 'Build reliable systems.',
    ]);

    expect($result)->toEqual(new AnalysisResult(82, 'Good fit'));

    Http::assertSent(function (Request $request): bool {
        $body = json_encode($request->data(), JSON_THROW_ON_ERROR);

        return $request->hasHeader('x-goog-api-key', 'test-key')
            && str_contains($request->url(), '/models/test-model:')
            && str_contains($body, 'Senior Engineer')
            && str_contains($body, 'Distinctive resume text')
            && ! str_contains($body, 'private@example.test')
            && ! str_contains($body, 'Private Applicant');
    });
});

it('clamps Gemini scores to the supported range', function (int $score, int $expected) {
    configureGeminiForTest();
    Http::preventStrayRequests();
    Http::fake([
        '*' => Http::response([
            'candidates' => [[
                'content' => [
                    'parts' => [['text' => json_encode(['score' => $score, 'feedback' => 'Feedback'], JSON_THROW_ON_ERROR)]],
                ],
            ]],
        ]),
    ]);

    expect(app(GeminiResumeAnalyzer::class)->analyze('Resume contents', ['title' => 'Engineer'])->score)
        ->toBe($expected);
})->with([
    'high score' => [150, 100],
    'low score' => [-5, 0],
]);

it('does not retry invalid resume input or invalid AI service configuration', function (int $status, string $expectedException) {
    configureGeminiForTest();
    Http::preventStrayRequests();
    Http::fake([
        '*' => Http::response(['error' => ['message' => 'Invalid request']], $status),
    ]);

    expect(fn () => app(GeminiResumeAnalyzer::class)->analyze('Resume contents', ['title' => 'Engineer']))
        ->toThrow($expectedException);
})->with([
    'invalid resume payload' => [400, UnsupportedResumeException::class],
    'unauthorized API credentials' => [401, NonRetryableAnalysisException::class],
    'invalid API credentials' => [403, NonRetryableAnalysisException::class],
]);

it('marks temporary Gemini errors retryable without including provider response details', function (int $status) {
    configureGeminiForTest();
    Http::preventStrayRequests();
    Http::fake([
        '*' => Http::response('private provider response', $status),
    ]);

    expect(fn () => app(GeminiResumeAnalyzer::class)->analyze('Private resume text', ['title' => 'Engineer']))
        ->toThrow(RetryableAnalysisException::class, 'The AI service is temporarily unavailable.');
})->with([408, 429, 500]);

it('marks malformed Gemini JSON as retryable', function () {
    configureGeminiForTest();
    Http::preventStrayRequests();
    Http::fake([
        '*' => Http::response([
            'candidates' => [[
                'content' => ['parts' => [['text' => '{not valid json']]],
            ]],
        ]),
    ]);

    expect(fn () => app(GeminiResumeAnalyzer::class)->analyze('Resume text', ['title' => 'Engineer']))
        ->toThrow(RetryableAnalysisException::class);
});

it('does not retry when Gemini is not configured', function () {
    config(['services.gemini.key' => null]);

    expect(fn () => app(GeminiResumeAnalyzer::class)->analyze('Resume contents', ['title' => 'Engineer']))
        ->toThrow(NonRetryableAnalysisException::class);
});

function configureGeminiForTest(): void
{
    config([
        'services.gemini.provider' => 'gemini',
        'services.gemini.key' => 'test-key',
        'services.gemini.model' => 'test-model',
        'services.gemini.timeout' => 45,
    ]);
}

function resumeAiDocxBytes(string $text): string
{
    $path = tempnam(sys_get_temp_dir(), 'resume-test-');

    if ($path === false) {
        throw new RuntimeException('Could not create a temporary DOCX file.');
    }

    try {
        $archive = new ZipArchive;

        if ($archive->open($path, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new RuntimeException('Could not create a temporary DOCX archive.');
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'
            .'<w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main">'
            .'<w:body><w:p><w:r><w:t>'.htmlspecialchars($text, ENT_XML1 | ENT_QUOTES, 'UTF-8').'</w:t></w:r></w:p></w:body>'
            .'</w:document>';
        $archive->addFromString('word/document.xml', $xml);
        $archive->close();

        $contents = file_get_contents($path);

        if (! is_string($contents)) {
            throw new RuntimeException('Could not read the temporary DOCX archive.');
        }

        return $contents;
    } finally {
        unlink($path);
    }
}

function resumeAiPdfBytes(string $text): string
{
    $escapedText = str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $text);
    $content = "BT /F1 12 Tf 72 720 Td ({$escapedText}) Tj ET";
    $objects = [
        '<< /Type /Catalog /Pages 2 0 R >>',
        '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
        '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Resources << /Font << /F1 5 0 R >> >> /Contents 4 0 R >>',
        '<< /Length '.strlen($content)." >>\nstream\n{$content}\nendstream",
        '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>',
    ];
    $pdf = "%PDF-1.4\n";
    $offsets = [0];

    foreach ($objects as $index => $object) {
        $offsets[] = strlen($pdf);
        $pdf .= ($index + 1)." 0 obj\n{$object}\nendobj\n";
    }

    $xrefOffset = strlen($pdf);
    $pdf .= "xref\n0 6\n0000000000 65535 f \n";

    foreach (array_slice($offsets, 1) as $offset) {
        $pdf .= sprintf("%010d 00000 n \n", $offset);
    }

    return $pdf."trailer\n<< /Size 6 /Root 1 0 R >>\nstartxref\n{$xrefOffset}\n%%EOF";
}
