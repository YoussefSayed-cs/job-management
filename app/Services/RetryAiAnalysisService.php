<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Shagalni\Shared\Enums\AiAnalysisStatus;
use Shagalni\Shared\Jobs\ProcessResumeAnalysis;
use Shagalni\Shared\Models\AiAnalysis;

class RetryAiAnalysisService
{
    public function queueRetry(AiAnalysis $analysis): void
    {
        $applicationId = DB::transaction(function () use ($analysis): string {
            $locked = AiAnalysis::query()
                ->whereKey($analysis->id)
                ->lockForUpdate()
                ->firstOrFail();

            abort_unless($locked->status === AiAnalysisStatus::Failed, 409);

            $locked->update([
                'status' => AiAnalysisStatus::Pending,
                'failure_reason' => null,
            ]);

            return $locked->application_id;
        });

        ProcessResumeAnalysis::dispatch($applicationId);
    }
}
