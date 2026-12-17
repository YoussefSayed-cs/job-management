@if (! $analysis || in_array($analysis->status->value, ['pending', 'processing'], true))
    <div class="space-y-4" role="status" aria-live="polite">
        <div class="flex items-center gap-3 rounded-lg bg-sky-50 p-4 text-sm text-sky-800 dark:bg-sky-500/10 dark:text-sky-200">
            <span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-white text-sky-600 shadow-sm dark:bg-slate-900 dark:text-sky-300" aria-hidden="true">
                <flux:icon.arrow-path class="size-5 motion-safe:animate-spin motion-reduce:animate-none" />
            </span>
            <span>
                <span class="block font-semibold">{{ __('Analyzing resume') }}</span>
                <span class="mt-0.5 block text-sky-700 dark:text-sky-300">{{ __('The analysis is queued and will appear here automatically.') }}</span>
            </span>
            <span class="ms-auto flex items-center gap-1" aria-hidden="true">
                <span class="size-1.5 animate-pulse rounded-full bg-sky-500 motion-reduce:animate-none"></span>
                <span class="size-1.5 animate-pulse rounded-full bg-sky-500 [animation-delay:150ms] motion-reduce:animate-none"></span>
                <span class="size-1.5 animate-pulse rounded-full bg-sky-500 [animation-delay:300ms] motion-reduce:animate-none"></span>
            </span>
        </div>
        <div class="h-1.5 overflow-hidden rounded-full bg-sky-100 dark:bg-sky-950" aria-hidden="true">
            <div class="ai-analysis-progress h-full w-1/3 rounded-full bg-sky-500 motion-safe:animate-[ai-analysis-progress_1.6s_ease-in-out_infinite] motion-reduce:w-full motion-reduce:animate-none"></div>
        </div>
    </div>
@elseif ($analysis->status->value === 'failed')
    <div class="rounded-lg border border-red-200 bg-red-50 p-4 dark:border-red-500/20 dark:bg-red-500/10">
        <x-ui.badge type="ai" status="failed" />
        <p class="mt-3 text-sm text-red-800 dark:text-red-200">{{ $analysis->failure_reason ?: __('The analysis could not be completed.') }}</p>
        @can('retry', $analysis)
            <form method="POST" action="{{ route('ai-analyses.retry', $analysis) }}" class="mt-3">
                @csrf
                <button class="inline-flex rounded-lg border border-indigo-200 bg-white px-3 py-2 text-sm font-medium text-indigo-700 hover:bg-indigo-50 dark:border-indigo-800 dark:bg-slate-900 dark:text-indigo-400">{{ __('Retry analysis') }}</button>
            </form>
        @endcan
    </div>
@elseif ($analysis->status->value === 'completed')
    <div class="flex flex-col items-center gap-5 sm:flex-row">
        <div class="flex size-28 shrink-0 items-center justify-center rounded-full border-8 border-emerald-100 bg-white dark:border-emerald-500/20 dark:bg-slate-900">
            <span class="text-2xl font-semibold tabular-nums text-slate-900 dark:text-white">{{ $analysis->match_score !== null ? $analysis->match_score.'%' : '—' }}</span>
        </div>
        <div class="grid flex-1 gap-4 sm:grid-cols-2">
            <div class="rounded-lg bg-emerald-50/70 p-4 dark:bg-emerald-500/10">
                <h3 class="text-sm font-semibold text-slate-900 dark:text-white">{{ __('Strengths') }}</h3>
                <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">{{ __('Not separately provided by the available analysis.') }}</p>
            </div>
            <div class="rounded-lg bg-amber-50/70 p-4 dark:bg-amber-500/10">
                <h3 class="text-sm font-semibold text-slate-900 dark:text-white">{{ __('Areas to improve') }}</h3>
                <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">{{ __('Not separately provided by the available analysis.') }}</p>
            </div>
        </div>
    </div>
    @if ($analysis->feedback)
        <div class="mt-5 rounded-lg border border-slate-200 bg-slate-50 p-4 dark:border-slate-800 dark:bg-slate-800/50">
            <h3 class="text-sm font-semibold text-slate-900 dark:text-white">{{ __('Analysis feedback') }}</h3>
            <p class="mt-2 whitespace-pre-line text-sm text-slate-600 dark:text-slate-400">{{ $analysis->feedback }}</p>
        </div>
    @endif
@endif
