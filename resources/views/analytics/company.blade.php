<x-jobs.layout title="Company analytics">
    @php($maxStatus = max(1, max($distribution ?: [0])))
    @php($maxDaily = max(1, max($dailyApplications ?: [0])))
    <div class="space-y-6">
        <x-ui.page-header :title="__('Analytics')" :description="__('Read-only hiring performance for :company.', ['company' => $company->name])" />
        <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-5">
            <x-ui.stat-card :label="__('Total jobs')" :value="number_format($overview['jobs'])" icon="briefcase" />
            <x-ui.stat-card :label="__('Applications')" :value="number_format($overview['applications'])" icon="document-text" />
            <x-ui.stat-card :label="__('Unique applicants')" :value="number_format($overview['applicants'])" icon="users" />
            <x-ui.stat-card :label="__('Acceptance rate')" :value="$overview['acceptance_rate'] === null ? '—' : $overview['acceptance_rate'].'%'" icon="check-circle" />
            <x-ui.stat-card :label="__('Rejection rate')" :value="$overview['rejection_rate'] === null ? '—' : $overview['rejection_rate'].'%'" icon="x-circle" />
        </section>
        <div class="grid gap-6 lg:grid-cols-2">
            <x-ui.card :title="__('Applications by status')" :description="__('Current application distribution.')">
                <div class="space-y-4" role="img" aria-label="{{ __('Horizontal bar chart showing applications by status') }}">
                    @foreach ($distribution as $status => $count)
                        <div><div class="mb-1.5 flex items-center justify-between gap-3"><span class="text-sm text-slate-700 dark:text-slate-300">{{ \Illuminate\Support\Str::headline($status) }}</span><span class="text-sm font-semibold tabular-nums text-slate-900 dark:text-white">{{ number_format($count) }}</span></div><div class="h-2.5 overflow-hidden rounded-full bg-slate-100 dark:bg-slate-800"><div class="h-full rounded-full bg-indigo-600 dark:bg-indigo-500" style="width: {{ min(100, ($count / $maxStatus) * 100) }}%"></div></div></div>
                    @endforeach
                </div>
            </x-ui.card>
            <x-ui.card :title="__('Applications per job')" :description="__('Roles with the most applications.')">
                @if ($jobBreakdown->isEmpty())<x-ui.empty-state icon="briefcase" :title="__('No jobs yet')" :text="__('Published jobs will appear here.')" />@else
                    @php($maxJobApplications = max(1, (int) $jobBreakdown->max('applications_count')))
                    <div class="space-y-4" role="img" aria-label="{{ __('Horizontal bar chart showing applications per job') }}">@foreach ($jobBreakdown as $job)<div><div class="mb-1.5 flex items-center justify-between gap-3"><span class="truncate text-sm text-slate-700 dark:text-slate-300">{{ $job->title }}</span><span class="text-sm font-semibold tabular-nums text-slate-900 dark:text-white">{{ number_format($job->applications_count) }}</span></div><div class="h-2.5 overflow-hidden rounded-full bg-slate-100 dark:bg-slate-800"><div class="h-full rounded-full bg-indigo-600 dark:bg-indigo-500" style="width: {{ min(100, ($job->applications_count / $maxJobApplications) * 100) }}%"></div></div></div>@endforeach</div>
                    <div class="mt-5">{{ $jobBreakdown->withQueryString()->links() }}</div>
                @endif
            </x-ui.card>
        </div>
        <x-ui.card :title="__('Daily applications')" :description="__('Submissions over the last 30 days.')">
            <div class="overflow-x-auto pb-2" role="img" aria-label="{{ __('Bar chart of daily application submissions over the last 30 days') }}">
                <div class="flex h-48 min-w-[720px] items-end gap-1 border-b border-slate-200 px-1 dark:border-slate-700">
                    @foreach ($dailyApplications as $day => $count)
                        <div class="flex h-full min-w-0 flex-1 flex-col items-center justify-end gap-1" title="{{ \Illuminate\Support\Carbon::parse($day)->format('M j') }}: {{ $count }}">
                            <span class="text-[10px] tabular-nums text-slate-500 dark:text-slate-400">{{ $count ?: '' }}</span>
                            <div class="w-full max-w-5 rounded-t bg-indigo-600 dark:bg-indigo-500" style="height: {{ $count === 0 ? 0 : max(3, ($count / $maxDaily) * 78) }}%"></div>
                            @if ($loop->first || $loop->last || $loop->iteration % 5 === 0)<span class="h-4 whitespace-nowrap text-[10px] text-slate-500 dark:text-slate-400">{{ \Illuminate\Support\Carbon::parse($day)->format('M j') }}</span>@else<span class="h-4"></span>@endif
                        </div>
                    @endforeach
                </div>
            </div>
        </x-ui.card>
    </div>
</x-jobs.layout>
