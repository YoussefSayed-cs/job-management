<?php

namespace App\Http\Controllers;

use App\Services\RetryAiAnalysisService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Shagalni\Shared\Models\AiAnalysis;

class AiAnalysisController extends Controller
{
    public function __construct(private readonly RetryAiAnalysisService $retryService) {}

    public function retry(AiAnalysis $analysis): RedirectResponse
    {
        Gate::authorize('retry', $analysis);
        $this->retryService->queueRetry($analysis);

        return back()->with('status', 'The analysis has been queued again.');
    }
}
