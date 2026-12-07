<x-jobs.layout title="Application Review">
    @php
        $stageStatuses = [\Shagalni\Shared\Enums\ApplicationStatus::Pending, \Shagalni\Shared\Enums\ApplicationStatus::UnderReview, \Shagalni\Shared\Enums\ApplicationStatus::Shortlisted, \Shagalni\Shared\Enums\ApplicationStatus::Interview, \Shagalni\Shared\Enums\ApplicationStatus::Accepted];
        $currentIndex = array_search($application->status, $stageStatuses, true);
        $nextStatus = $application->status->next();
        $terminal = $application->status->isTerminal();
    @endphp
    <div class="space-y-6">
        <x-ui.page-header :title="__('Application review')" :description="$application->job_title" :breadcrumbs="[['label' => __('Applications'), 'url' => route('applications.index')], ['label' => __('Review')]]">
            <x-slot:actions><a href="{{ route('applications.index') }}" class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200">{{ __('Back to applications') }}</a></x-slot:actions>
        </x-ui.page-header>
        <x-ui.toast />
        @if ($errors->any())<div role="alert" class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700 dark:border-red-500/20 dark:bg-red-500/10 dark:text-red-400">{{ $errors->first() }}</div>@endif

        <div class="grid items-start gap-6 xl:grid-cols-5">
            <div class="space-y-6 xl:col-span-3">
                <x-ui.card :title="__('Applicant')">
                    <div class="flex items-center gap-4"><x-ui.avatar :src="$application->user?->profile_picture_url" :name="$application->user?->full_name ?? __('Applicant')" size="lg" /><div><p class="text-base font-semibold text-slate-900 dark:text-white">{{ $application->user?->full_name ?? __('Unavailable') }}</p><p class="text-sm text-slate-500 dark:text-slate-400">{{ __('Applicant') }}</p></div></div>
                    <dl class="mt-5 grid gap-4 sm:grid-cols-2"><div><dt class="text-xs font-medium uppercase tracking-wide text-slate-500 dark:text-slate-400">{{ __('Email') }}</dt><dd class="mt-1 break-all text-sm text-slate-800 dark:text-slate-200">{{ $application->user?->email ?? __('Unavailable') }}</dd></div><div><dt class="text-xs font-medium uppercase tracking-wide text-slate-500 dark:text-slate-400">{{ __('Phone') }}</dt><dd class="mt-1 text-sm text-slate-800 dark:text-slate-200">{{ $application->user?->phone ?: __('Not provided') }}</dd></div></dl>
                </x-ui.card>

                <x-ui.card :title="__('Resume snapshot')" :description="__('The resume file preserved for this application.')">
                    @if ($application->resumeSnapshot)
                        <div class="flex flex-wrap items-center justify-between gap-4"><div class="flex min-w-0 items-center gap-3"><span class="flex size-10 items-center justify-center rounded-lg bg-indigo-50 text-indigo-600 dark:bg-indigo-500/10 dark:text-indigo-400"><flux:icon.document-text class="size-5" /></span><span class="truncate text-sm font-medium text-slate-900 dark:text-white">{{ $application->resumeSnapshot->original_name }}</span></div><div class="flex gap-2"><a href="{{ route('applications.resume.download', ['application' => $application, 'inline' => 1]) }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200"><flux:icon.eye class="size-4" />{{ __('View') }}</a><a href="{{ route('applications.resume.download', $application) }}" class="inline-flex items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200"><flux:icon.arrow-down-tray class="size-4" />{{ __('Download') }}</a></div></div>
                    @else<x-ui.empty-state icon="document" :title="__('Resume unavailable')" :text="__('No resume snapshot was stored for this application.')" />@endif
                </x-ui.card>

                <x-ui.card :title="__('AI Analysis')">
                    @if ($application->aiAnalysis)
                        @php($analysis = $application->aiAnalysis)
                        @if ($analysis->status->value === 'processing')<div class="flex items-center gap-3 rounded-lg bg-sky-50 p-4 text-sm text-sky-800 dark:bg-sky-500/10 dark:text-sky-200"><x-ui.badge type="ai" status="processing" /><span>{{ __('The analysis is in progress. Refresh the page in a moment.') }}</span></div>
                        @elseif ($analysis->status->value === 'failed')<div class="rounded-lg border border-red-200 bg-red-50 p-4 dark:border-red-500/20 dark:bg-red-500/10"><x-ui.badge type="ai" status="failed" /><p class="mt-3 text-sm text-red-800 dark:text-red-200">{{ $analysis->failure_reason ?: __('The analysis could not be completed.') }}</p>@can('retry', $analysis)<form method="POST" action="{{ route('ai-analyses.retry', $analysis) }}" class="mt-3">@csrf<button class="inline-flex rounded-lg border border-indigo-200 bg-white px-3 py-2 text-sm font-medium text-indigo-700 hover:bg-indigo-50 dark:border-indigo-800 dark:bg-slate-900 dark:text-indigo-400">{{ __('Retry analysis') }}</button></form>@endcan</div>
                        @elseif ($analysis->status->value === 'completed')<div class="flex flex-col items-center gap-5 sm:flex-row"><div class="flex size-28 shrink-0 items-center justify-center rounded-full border-8 border-emerald-100 bg-white dark:border-emerald-500/20/70 dark:bg-slate-900"><span class="text-2xl font-semibold tabular-nums text-slate-900 dark:text-white">{{ $analysis->match_score !== null ? $analysis->match_score.'%' : '—' }}</span></div><div class="grid flex-1 gap-4 sm:grid-cols-2"><div class="rounded-lg bg-emerald-50/70 p-4 dark:bg-emerald-500/10"><h3 class="text-sm font-semibold text-slate-900 dark:text-white">{{ __('Strengths') }}</h3><p class="mt-2 text-sm text-slate-600 dark:text-slate-400">{{ __('Not separately provided by the available analysis.') }}</p></div><div class="rounded-lg bg-amber-50/70 p-4 dark:bg-amber-500/10"><h3 class="text-sm font-semibold text-slate-900 dark:text-white">{{ __('Areas to improve') }}</h3><p class="mt-2 text-sm text-slate-600 dark:text-slate-400">{{ __('Not separately provided by the available analysis.') }}</p></div></div></div>@if ($analysis->feedback)<div class="mt-5 rounded-lg border border-slate-200 bg-slate-50 p-4 dark:border-slate-800 dark:bg-slate-800/50"><h3 class="text-sm font-semibold text-slate-900 dark:text-white">{{ __('Analysis feedback') }}</h3><p class="mt-2 whitespace-pre-line text-sm text-slate-600 dark:text-slate-400">{{ $analysis->feedback }}</p></div>@endif
                        @else<x-ui.empty-state icon="clock" :title="__('Analysis not available yet')" :text="__('The analysis is queued and will appear here when ready.')" />@endif
                    @else<x-ui.empty-state icon="sparkles" :title="__('Analysis not available yet')" :text="__('No AI analysis is available for this application.')" />@endif
                    <p class="mt-4 border-t border-slate-200 pt-3 text-xs text-slate-500 dark:border-slate-800 dark:text-slate-400">{{ __('AI assistance only - it does not make hiring decisions.') }}</p>
                </x-ui.card>
            </div>

            <div class="space-y-6 xl:col-span-2">
                <x-ui.card :title="__('Application status')">
                    <ol class="space-y-3">
                        @foreach ($stageStatuses as $index => $stage)
                            <li class="flex items-center gap-3"><span @class(['flex size-7 shrink-0 items-center justify-center rounded-full border text-xs font-semibold', 'border-indigo-600 bg-indigo-600 text-white dark:border-indigo-500 dark:bg-indigo-500' => $stage === $application->status, 'border-emerald-300 bg-emerald-50 text-emerald-700 dark:border-emerald-800 dark:bg-emerald-500/10 dark:text-emerald-400' => $currentIndex !== false && $index < $currentIndex, 'border-slate-200 bg-white text-slate-400 dark:border-slate-700 dark:bg-slate-800' => ($currentIndex === false || $index > $currentIndex) && $stage !== $application->status])>@if ($currentIndex !== false && $index < $currentIndex)<flux:icon.check class="size-4" />@else{{ $index + 1 }}@endif</span><span @class(['text-sm font-medium', 'text-slate-900 dark:text-white' => $stage === $application->status, 'text-slate-500 dark:text-slate-400' => $stage !== $application->status])>{{ \Illuminate\Support\Str::headline($stage->value) }}</span></li>
                        @endforeach
                    </ol>
                    @if ($terminal)<div class="mt-5 rounded-lg border border-slate-200 bg-slate-50 p-3 text-sm text-slate-600 dark:border-slate-700 dark:bg-slate-800/60 dark:text-slate-400">{{ __('This application is :status. The status is read-only.', ['status' => \Illuminate\Support\Str::headline($application->status->value)]) }}</div>
                    @elseif (!$application->job_vacancy_id)<div class="mt-5 rounded-lg border border-amber-200 bg-amber-50 p-3 text-sm text-amber-800 dark:border-amber-500/20 dark:bg-amber-500/10 dark:text-amber-200">{{ __('This historical application cannot be moved because its job was deleted.') }}</div>
                    @else<div class="mt-5 flex flex-wrap gap-2">
                        @if ($nextStatus)<button type="button" x-data x-on:click="$dispatch('open-confirm-modal', 'status-next')" class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-3.5 py-2 text-sm font-semibold text-white hover:bg-indigo-700 dark:bg-indigo-500 dark:hover:bg-indigo-600">{{ __('Move to :status', ['status' => \Illuminate\Support\Str::headline($nextStatus->value)]) }}</button>@endif
                        <button type="button" x-data x-on:click="$dispatch('open-confirm-modal', 'status-reject')" class="inline-flex items-center justify-center rounded-lg border border-red-200 bg-red-50 px-3.5 py-2 text-sm font-medium text-red-700 hover:bg-red-100 dark:border-red-500/20 dark:bg-red-500/10 dark:text-red-400">{{ __('Reject') }}</button>
                    </div>@endif
                </x-ui.card>

                @if (!$terminal && $application->job_vacancy_id)
                    @foreach ([['name' => 'status-next', 'target' => $nextStatus], ['name' => 'status-reject', 'target' => \Shagalni\Shared\Enums\ApplicationStatus::Rejected]] as $modal)
                        @if ($modal['target'])
                            <x-ui.confirm-modal :name="$modal['name']" :title="__('Send status update?')" :message="__('Choose an English message and edit it before sending.')" :confirm-label="__('Send update')" :form-action="route('applications.status.update', $application)" form-method="PATCH">
                                <input type="hidden" name="status" value="{{ $modal['target']->value }}">
                                <div x-data="{ message: @js(old('message', '')) }">
                                    <label class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500 dark:text-slate-400">{{ __('Message template') }}</label>
                                    <select @change="message = $event.target.selectedOptions[0]?.dataset.message || ''" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800"><option value="">{{ __('Choose an English template') }}</option>@foreach ($messageTemplates[$modal['target']->value] ?? [] as $template)<option value="{{ $modal['target']->value }}" data-status="{{ $modal['target']->value }}" data-message="{{ $template['message'] }}">{{ $template['label'] }}</option>@endforeach</select>
                                    <label class="mb-1.5 mt-4 block text-xs font-medium uppercase tracking-wide text-slate-500 dark:text-slate-400">{{ __('Edit message') }}</label><textarea name="message" x-model="message" rows="4" maxlength="1000" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800"></textarea>
                                </div>
                            </x-ui.confirm-modal>
                        @endif
                    @endforeach
                @endif

                <x-ui.card :title="__('Status history')">
                    @if ($application->statusHistories->isEmpty())<x-ui.empty-state icon="clock" :title="__('No status history')" :text="__('Status updates will appear here.')" />@else<div class="space-y-5">@foreach ($application->statusHistories as $history)<div class="relative border-l-2 border-indigo-200 pl-4 dark:border-indigo-500/20"><span class="absolute -left-[5px] top-1 size-2 rounded-full bg-indigo-500"></span><p class="text-sm font-semibold text-slate-900 dark:text-white">{{ $history->from_status ? \Illuminate\Support\Str::headline($history->from_status->value).' → ' : '' }}{{ \Illuminate\Support\Str::headline($history->to_status->value) }}</p>@if ($history->message)<p class="mt-1 whitespace-pre-line text-sm text-slate-600 dark:text-slate-400">{{ $history->message }}</p>@endif<p class="mt-2 text-xs text-slate-500 dark:text-slate-400">{{ $history->created_at?->format('M j, Y · g:i A') }} · {{ $history->changedBy?->full_name ?? __('System') }}</p></div>@endforeach</div>@endif
                </x-ui.card>
            </div>
        </div>
    </div>
</x-jobs.layout>
