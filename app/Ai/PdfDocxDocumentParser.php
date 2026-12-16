<?php

namespace App\Ai;

use App\Services\ResumeStorageService;
use Illuminate\Support\Facades\Http;
use Shagalni\Shared\Ai\DocumentParser;
use Shagalni\Shared\Ai\NonRetryableAnalysisException;
use Shagalni\Shared\Ai\RetryableAnalysisException;
use Shagalni\Shared\Ai\UnsupportedResumeException;
use Shagalni\Shared\Models\ResumeSnapshot;
use Smalot\PdfParser\Parser;
use Throwable;
use ZipArchive;

class PdfDocxDocumentParser implements DocumentParser
{
    private const MAX_CHARS = 20000;

    private const MIN_CHARS = 50;

    public function __construct(private readonly ResumeStorageService $storage) {}

    public function extract(ResumeSnapshot $snapshot): string
    {
        $extension = strtolower(pathinfo($snapshot->file_path, PATHINFO_EXTENSION));

        if (! in_array($extension, ['pdf', 'docx'], true)) {
            throw new UnsupportedResumeException('Unsupported resume file type.');
        }

        try {
            $signedUrl = $this->storage->signedUrl($snapshot->file_path);
        } catch (Throwable) {
            throw new NonRetryableAnalysisException('Resume storage is not configured correctly.');
        }

        try {
            $download = Http::timeout((int) config('services.cloudinary.timeout', 30))
                ->get($signedUrl);
        } catch (Throwable) {
            throw new RetryableAnalysisException('Resume storage is temporarily unavailable.');
        }

        if (in_array($download->status(), [404, 410], true)) {
            throw new UnsupportedResumeException('The resume snapshot could not be found.');
        }

        if (in_array($download->status(), [408, 425, 429], true) || $download->serverError()) {
            throw new RetryableAnalysisException('Resume storage is temporarily unavailable.');
        }

        if ($download->clientError()) {
            throw new NonRetryableAnalysisException('Resume storage rejected the snapshot request.');
        }

        if (! $download->successful()) {
            throw new RetryableAnalysisException('Resume storage is temporarily unavailable.');
        }

        $temporaryFile = tempnam(sys_get_temp_dir(), 'resume-');

        if ($temporaryFile === false) {
            throw new RetryableAnalysisException('The resume could not be prepared for analysis.');
        }

        try {
            if (file_put_contents($temporaryFile, $download->body()) === false) {
                throw new RetryableAnalysisException('The resume could not be prepared for analysis.');
            }

            $text = $extension === 'pdf'
                ? $this->extractPdfText($temporaryFile)
                : $this->extractDocxText($temporaryFile);
        } finally {
            @unlink($temporaryFile);
        }

        $text = preg_replace('/[ \t]+/', ' ', $text) ?? '';
        $text = trim(preg_replace('/\R{3,}/', "\n\n", $text) ?? '');

        if (mb_strlen($text) < self::MIN_CHARS) {
            throw new UnsupportedResumeException('No readable text was found in this resume. It may be a scanned document.');
        }

        return mb_substr($text, 0, self::MAX_CHARS);
    }

    private function extractPdfText(string $path): string
    {
        try {
            return (new Parser)->parseFile($path)->getText();
        } catch (Throwable) {
            throw new UnsupportedResumeException('The PDF file could not be read.');
        }
    }

    private function extractDocxText(string $path): string
    {
        $archive = new ZipArchive;

        if ($archive->open($path) !== true) {
            throw new UnsupportedResumeException('The DOCX file could not be read.');
        }

        $xml = $archive->getFromName('word/document.xml');
        $archive->close();

        if ($xml === false) {
            throw new UnsupportedResumeException('The DOCX file could not be read.');
        }

        $xml = str_replace('</w:p>', "\n", $xml);

        return html_entity_decode(strip_tags($xml), ENT_QUOTES | ENT_XML1, 'UTF-8');
    }
}
