<x-jobs.layout title="Dashboard">
    <div class="space-y-6">
        <x-ui.page-header :title="$company->name" :description="__('Your hiring overview.')">
            <x-slot:badge><x-ui.badge type="company" :status="$company->registration_status" /></x-slot:badge>
            <x-slot:actions>
                <a href="{{ route('jobs.create') }}" class="inline-flex items-center gap-1.5 rounded-lg bg-indigo-600 px-3.5 py-2 text-sm font-semibold text-white shadow-xs hover:bg-indigo-700 dark:bg-indigo-500 dark:hover:bg-indigo-600"><flux:icon.plus class="size-4" />{{ __('Post a job') }}</a>
            </x-slot:actions>
        </x-ui.page-header>

        <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="{{ __('Hiring metrics') }}">
            <x-ui.stat-card :label="__('Active jobs')" :value="number_format($jobStats['active'])" icon="briefcase" :href="route('jobs.index', ['status' => 'active'])" />
            <x-ui.stat-card :label="__('Total applications')" :value="number_format($applicationStats['total'])" icon="document-text" :href="route('applications.index')" />
            <x-ui.stat-card :label="__('Pending review')" :value="number_format($pendingReviewCount)" icon="clock" :href="route('applications.index', ['status' => 'pending'])" accent />
            <x-ui.stat-card :label="__('Interviews scheduled')" :value="number_format($interviewsScheduledCount)" icon="calendar-days" :href="route('applications.index', ['status' => 'interview'])" />
        </section>

        <div class="grid gap-6 xl:grid-cols-5">
            <x-ui.card :padding="false" class="xl:col-span-3">
                <x-slot:header><h2 class="text-base font-semibold tracking-tight text-slate-900 dark:text-white">{{ __('Latest applications') }}</h2></x-slot:header>
                @if ($recentApplications->isEmpty())
                    <div class="p-5"><x-ui.empty-state icon="users" :title="__('No applications yet')" :text="__('New applications for your jobs will appear here.')" /></div>
                @else
                    <div class="divide-y divide-slate-100 dark:divide-slate-800">
                        @foreach ($recentApplications as $application)
                            <a href="{{ route('applications.show', $application) }}" class="flex items-center gap-3 px-5 py-4 transition hover:bg-slate-50 dark:hover:bg-slate-800/50">
                                <x-ui.avatar :src="$application->user?->profile_picture_url" :name="$application->user?->full_name ?? __('Applicant')" />
                                <span class="min-w-0 flex-1">
                                    <span class="block truncate text-sm font-medium text-slate-900 dark:text-white">{{ $application->user?->full_name ?? __('Unavailable') }}</span>
                                    <span class="block truncate text-xs text-slate-500 dark:text-slate-400">{{ $application->job_title }}</span>
                                </span>
                                <span class="shrink-0"><x-ui.badge type="application" :status="$application->status" /></span>
                                <time class="shrink-0 text-xs text-slate-500 dark:text-slate-400" datetime="{{ $application->submitted_at?->toAtomString() }}">{{ $application->submitted_at?->diffForHumans() }}</time>
                            </a>
                        @endforeach
                    </div>
                @endif
            </x-ui.card>

            <x-ui.card :padding="false" class="xl:col-span-2">
                <x-slot:header>
                    <div class="flex items-center justify-between gap-3">
                        <h2 class="text-base font-semibold tracking-tight text-slate-900 dark:text-white">{{ __('My jobs') }}</h2>
                        <a href="{{ route('jobs.create') }}" class="inline-flex items-center gap-1.5 rounded-lg bg-indigo-600 px-3 py-2 text-sm font-semibold text-white hover:bg-indigo-700 dark:bg-indigo-500 dark:hover:bg-indigo-600"><flux:icon.plus class="size-4" />{{ __('Post a job') }}</a>
                    </div>
                </x-slot:header>
                <div class="divide-y divide-slate-100 dark:divide-slate-800">
                    @foreach (['active' => __('Active'), 'closed' => __('Closed'), 'archived' => __('Archived')] as $key => $label)
                        <a href="{{ route('jobs.index', ['status' => $key]) }}" class="flex items-center justify-between px-5 py-4 text-sm hover:bg-slate-50 dark:hover:bg-slate-800/50">
                            <span class="text-slate-600 dark:text-slate-400">{{ $label }}</span>
                            <span class="font-semibold tabular-nums text-slate-900 dark:text-white">{{ number_format($jobStats[$key]) }}</span>
                        </a>
                    @endforeach
                </div>
            </x-ui.card>
        </div>

        <div class="grid gap-6 lg:grid-cols-2">
            <x-ui.card :title="__('Applications by status')" :description="__('Current progress across your hiring pipeline.')">
                <div class="grid grid-cols-2 gap-3 sm:grid-cols-3">
                    @foreach ($statusDistribution as $status => $count)
                        <a href="{{ route('applications.index', ['status' => $status]) }}" class="rounded-lg border border-slate-200 bg-slate-50 px-3 py-3 dark:border-slate-800 dark:bg-slate-800/50"><span class="block text-xs font-medium uppercase tracking-wide text-slate-500 dark:text-slate-400">{{ \Illuminate\Support\Str::headline($status) }}</span><span class="mt-1 block text-xl font-semibold tabular-nums text-slate-900 dark:text-white">{{ number_format($count) }}</span></a>
                    @endforeach
                </div>
            </x-ui.card>

            <x-ui.card :padding="false">
                <x-slot:header><div class="flex items-center justify-between gap-3"><h2 class="text-base font-semibold tracking-tight text-slate-900 dark:text-white">{{ __('Recent jobs') }}</h2><a href="{{ route('jobs.index') }}" class="text-sm font-medium text-indigo-600 dark:text-indigo-400">{{ __('All jobs') }}</a></div></x-slot:header>
                @if ($recentJobs->isEmpty())
                    <div class="p-5"><x-ui.empty-state icon="briefcase" :title="__('No jobs yet')" :text="__('Jobs you publish will appear here.')" /></div>
                @else
                    <div class="divide-y divide-slate-100 dark:divide-slate-800">
                        @foreach ($recentJobs as $job)
                            <a href="{{ route('jobs.show', $job) }}" class="flex items-center justify-between gap-3 px-5 py-3 hover:bg-slate-50 dark:hover:bg-slate-800/50"><span class="min-w-0"><span class="block truncate text-sm font-medium text-slate-900 dark:text-white">{{ $job->title }}</span><span class="text-xs text-slate-500 dark:text-slate-400">{{ $job->created_at->format('M j, Y') }}</span></span><x-ui.badge type="job" :status="$job->status" /></a>
                        @endforeach
                    </div>
                @endif
            </x-ui.card>
        </div>
    </div>
</x-jobs.layout>
