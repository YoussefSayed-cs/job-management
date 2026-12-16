<?php

use App\Ai\GeminiResumeAnalyzer;
use App\Ai\PdfDocxDocumentParser;
use Shagalni\Shared\Ai\DocumentParser;
use Shagalni\Shared\Ai\ResumeAnalyzer;
use Shagalni\Shared\Jobs\ProcessResumeAnalysis;

test('the Backoffice resolves the adapters that process the AI queue', function () {
    expect(ProcessResumeAnalysis::QUEUE)->toBe('ai')
        ->and((new ProcessResumeAnalysis('x'))->queue)->toBe('ai')
        ->and(app(DocumentParser::class))->toBeInstanceOf(PdfDocxDocumentParser::class)
        ->and(app(ResumeAnalyzer::class))->toBeInstanceOf(GeminiResumeAnalyzer::class)
        ->and(config('services.gemini.provider'))->toBe('gemini')
        ->and(config('services.gemini.timeout'))->toBe(60);
});
