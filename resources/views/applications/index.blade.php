<x-jobs.layout title="Applications">
    <div class="space-y-6">
        <x-ui.page-header :title="__('Applications')" :description="__('Review candidates who applied to your company’s jobs.')" />
        <nav class="flex gap-2 overflow-x-auto pb-1" aria-label="{{ __('Application status filters') }}">
            <a href="{{ route('applications.index', request()->except(['status', 'page'])) }}" @class(['shrink-0 rounded-lg border px-3.5 py-2 text-sm font-medium', !$statusFilter ? 'border-indigo-200 bg-indigo-50 text-indigo-700 dark:border-indigo-800 dark:bg-indigo-500/10 dark:text-indigo-400' : 'border-slate-200 bg-white text-slate-600 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-400'])>{{ __('All') }} <span class="ml-1 text-xs">{{ array_sum($statusCounts->all()) }}</span></a>
            @foreach ($statuses as $status)
                <a href="{{ route('applications.index', array_merge(request()->except('page'), ['status' => $status->value])) }}" @class(['shrink-0 rounded-lg border px-3.5 py-2 text-sm font-medium', $statusFilter === $status->value ? 'border-indigo-200 bg-indigo-50 text-indigo-700 dark:border-indigo-800 dark:bg-indigo-500/10 dark:text-indigo-400' : 'border-slate-200 bg-white text-slate-600 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-400'])>{{ \Illuminate\Support\Str::headline($status->value) }} <span class="ml-1 text-xs">{{ $statusCounts[$status->value] ?? 0 }}</span></a>
            @endforeach
        </nav>
        <x-ui.filter-bar :action="route('applications.index')" :reset-url="route('applications.index')">
            <input type="hidden" name="status" value="{{ $statusFilter }}">
            <div class="w-full sm:max-w-xs"><label for="search" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500 dark:text-slate-400">{{ __('Applicant name') }}</label><input id="search" name="search" value="{{ $search }}" placeholder="{{ __('Search applicants') }}" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800"></div>
            <div class="w-full sm:max-w-xs"><label for="job_id" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500 dark:text-slate-400">{{ __('Job') }}</label><select id="job_id" name="job_id" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800"><option value="">{{ __('All jobs') }}</option>@foreach ($jobs as $job)<option value="{{ $job->id }}" @selected($jobId === $job->id)>{{ $job->title }}</option>@endforeach</select></div>
        </x-ui.filter-bar>
        @if ($applications->isEmpty())
            <x-ui.empty-state icon="users" :title="__('No applications found')" :text="__('Applications matching these filters will appear here.')" />
        @else
            <x-ui.table :headers="[__('Applicant'), __('Job'), __('Applied'), __('Status'), __('AI match'), ['label' => __('Action'), 'align' => 'right']]">
                @foreach ($applications as $application)
                    <tr>
                        <td class="px-5 py-3"><div class="flex items-center gap-3"><x-ui.avatar :src="$application->user?->profile_picture_url" :name="$application->user?->full_name ?? __('Applicant')" size="sm" /><div class="min-w-0"><p class="truncate font-medium text-slate-900 dark:text-white">{{ $application->user?->full_name ?? __('Unavailable') }}</p><p class="truncate text-xs text-slate-500 dark:text-slate-400">{{ $application->user?->email ?? '' }}</p></div></div></td>
                        <td class="px-5 py-3">{{ $application->job_title }}</td>
                        <td class="px-5 py-3 whitespace-nowrap">{{ $application->submitted_at?->format('M j, Y') ?? '—' }}</td>
                        <td class="px-5 py-3"><x-ui.badge type="application" :status="$application->status" /></td>
                        <td class="px-5 py-3">@if ($application->jobVacancy?->company_id === $application->company_id)@if (!$application->aiAnalysis)<x-ui.badge type="ai" status="pending" label="{{ __('Queued') }}" />@elseif ($application->aiAnalysis->status->value === 'completed' && $application->aiAnalysis->match_score !== null)<span class="inline-flex rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-1 text-xs font-medium text-emerald-700 dark:border-emerald-500/20 dark:bg-emerald-500/10 dark:text-emerald-400">{{ $application->aiAnalysis->match_score }}% {{ __('match') }}</span>@elseif ($application->aiAnalysis->status->value === 'failed')<x-ui.badge type="ai" status="failed" />@elseif ($application->aiAnalysis->status->value === 'processing')<x-ui.badge type="ai" status="processing" />@elseif ($application->aiAnalysis->status->value === 'completed')<x-ui.badge type="ai" status="completed" label="{{ __('Completed') }}" />@else<x-ui.badge type="ai" status="pending" label="{{ __('Queued') }}" />@endif@endif</td>
                        <td class="px-5 py-3 text-right"><a href="{{ route('applications.show', $application) }}" class="font-medium text-indigo-600 hover:text-indigo-700 dark:text-indigo-400">{{ __('Review') }}</a></td>
                    </tr>
                @endforeach
            </x-ui.table>
            <div>{{ $applications->links() }}</div>
        @endif
    </div>
</x-jobs.layout>
