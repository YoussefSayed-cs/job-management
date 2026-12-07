@php
    $distributionLabels = array_map(
        fn ($status) => \Illuminate\Support\Str::headline($status),
        array_keys($distribution),
    );
    $dailyLabels = array_map(
        fn ($day) => \Illuminate\Support\Carbon::parse($day)->format('M j'),
        array_keys($dailyApplications),
    );
    $jobLabels = $jobBreakdown->pluck('title')->all();
    $jobValues = $jobBreakdown->pluck('applications_count')->map(fn ($count) => (int) $count)->all();
@endphp

<x-jobs.layout title="Company analytics">
    <div class="space-y-6">
        <x-ui.page-header
            :title="__('Analytics')"
            :description="__('Read-only hiring performance for :company.', ['company' => $company->name])"
        />

        <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-5">
            <x-ui.stat-card :label="__('Total jobs')" :value="number_format($overview['jobs'])" icon="briefcase" />
            <x-ui.stat-card :label="__('Applications')" :value="number_format($overview['applications'])" icon="document-text" />
            <x-ui.stat-card :label="__('Unique applicants')" :value="number_format($overview['applicants'])" icon="users" />
            <x-ui.stat-card :label="__('Acceptance rate')" :value="$overview['acceptance_rate'] === null ? '—' : $overview['acceptance_rate'].'%'" icon="check-circle" />
            <x-ui.stat-card :label="__('Rejection rate')" :value="$overview['rejection_rate'] === null ? '—' : $overview['rejection_rate'].'%'" icon="x-circle" />
        </section>

        <div class="grid gap-6 lg:grid-cols-2">
            <x-ui.card :title="__('Applications by status')" :description="__('Current application distribution.')">
                <x-analytics.chart
                    type="bar"
                    label="Applications by status"
                    :labels="$distributionLabels"
                    :values="array_values($distribution)"
                    :horizontal="true"
                    height="h-64"
                />
            </x-ui.card>

            <x-ui.card :title="__('Applications per job')" :description="__('Roles with the most applications.')">
                @if ($jobBreakdown->isEmpty())
                    <x-ui.empty-state icon="briefcase" :title="__('No jobs yet')" :text="__('Published jobs will appear here.')" />
                @else
                    <x-analytics.chart
                        type="bar"
                        label="Applications per job"
                        :labels="$jobLabels"
                        :values="$jobValues"
                        :horizontal="true"
                        height="h-64"
                    />
                    <div class="mt-5">{{ $jobBreakdown->withQueryString()->links() }}</div>
                @endif
            </x-ui.card>
        </div>

        <x-ui.card :title="__('Daily applications')" :description="__('Submissions over the last 30 days.')">
            <x-analytics.chart
                type="line"
                label="Daily applications over the last 30 days"
                :labels="$dailyLabels"
                :values="array_values($dailyApplications)"
                height="h-64"
            />
        </x-ui.card>
    </div>
</x-jobs.layout>
