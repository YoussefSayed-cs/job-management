<x-jobs.layout title="Dashboard">
    @php
        $pendingCount = $statusDistribution[\Shagalni\Shared\Enums\ApplicationStatus::Pending->value] ?? 0;

        $jobChips = [
            [
                'label' => __('Active'),
                'count' => $jobStats['active'],
                'url' => route('jobs.index', ['status' => 'active']),
            ],
            [
                'label' => __('Expired'),
                'count' => $jobStats['expired'],
                'url' => route('jobs.index', ['status' => 'expired']),
            ],
            [
                'label' => __('Closed'),
                'count' => $jobStats['closed'],
                'url' => route('jobs.index', ['status' => 'closed']),
            ],
            [
                'label' => __('Archived'),
                'count' => $jobStats['archived'],
                'url' => route('jobs.index', ['status' => 'archived']),
            ],
        ];
    @endphp

    <div class="flex flex-col gap-6">
        {{-- 1. Page Header --}}
        <x-ui.page-header :title="$company->name">
            <x-slot:badge>
                <x-ui.badge type="company" :status="$company->registration_status" />
            </x-slot:badge>

            <x-slot:meta>
                @if ($company->industry)
                    <span>{{ $company->industry }}</span>
                    <span class="text-slate-300 dark:text-slate-700">·</span>
                @endif

                @if ($company->location)
                    <span>{{ $company->location }}</span>
                    <span class="text-slate-300 dark:text-slate-700">·</span>
                @endif

                @if ($company->website)
                    <a href="{{ $company->website }}" target="_blank" rel="noopener noreferrer"
                        class="transition hover:text-indigo-600 hover:underline dark:hover:text-indigo-400">
                        {{ parse_url($company->website, PHP_URL_HOST) ?? $company->website }}
                    </a>
                    <span class="text-slate-300 dark:text-slate-700">·</span>
                @endif

                <a href="{{ route('my-company.show') }}" wire:navigate
                    class="font-medium text-indigo-600 transition hover:text-indigo-700 dark:text-indigo-400 dark:hover:text-indigo-300">
                    {{ __('Manage company') }}
                </a>
            </x-slot:meta>

            <x-slot:actions>
                @can('create', \Shagalni\Shared\Models\JobVacancy::class)
                    <a href="{{ route('jobs.create') }}" wire:navigate
                        class="inline-flex items-center gap-1.5 rounded-lg bg-indigo-600 px-3.5 py-2 text-sm font-semibold text-white shadow-xs transition hover:bg-indigo-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 dark:bg-indigo-500 dark:hover:bg-indigo-600">
                        <flux:icon.plus class="size-4" />
                        {{ __('Post a Job') }}
                    </a>
                @endcan
            </x-slot:actions>
        </x-ui.page-header>

        {{-- 2. Key metrics --}}
        <section aria-label="{{ __('Key metrics') }}" class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <x-ui.stat-card
                :label="__('Total Applications')"
                :value="number_format($applicationStats['total'])"
                :delta="__('All candidate submissions')"
                icon="document-text"
                :href="route('applications.index')"
            />
            <x-ui.stat-card
                :label="__('Pending Review')"
                :value="number_format($pendingCount)"
                :delta="__('Requires candidate screening')"
                icon="clock"
                :accent="true"
                :href="route('applications.index', ['status' => 'pending'])"
            />
            <x-ui.stat-card
                :label="__('Active Jobs')"
                :value="number_format($jobStats['active'])"
                :delta="__('Open for applicants')"
                icon="briefcase"
                :href="route('jobs.index', ['status' => 'active'])"
            />
            <x-ui.stat-card
                :label="__('Unique Applicants')"
                :value="number_format($applicationStats['applicants'])"
                :delta="__('Distinct talent pool')"
                icon="users"
            />
        </section>

        {{-- 3. Analytics --}}
        <div class="grid gap-6 lg:grid-cols-2">
            <x-ui.card
                :title="__('Jobs by status')"
                :description="__('Current distribution across vacancy lifecycles.')"
            >
                <x-analytics.chart
                    type="bar"
                    label="Jobs by status"
                    :labels="$jobStatusChart['labels']"
                    :values="$jobStatusChart['values']"
                    :horizontal="true"
                    height="h-52"
                />

                <x-slot:footer>
                    <div class="grid grid-cols-2 gap-x-4 gap-y-2 text-xs sm:grid-cols-4">
                        <span>
                            <span class="text-slate-500 dark:text-slate-400">{{ __('Active:') }}</span>
                            <span class="font-semibold tabular-nums text-slate-900 dark:text-white">{{ number_format($jobStats['active']) }}</span>
                        </span>
                        <span>
                            <span class="text-slate-500 dark:text-slate-400">{{ __('Expired:') }}</span>
                            <span class="font-semibold tabular-nums text-slate-900 dark:text-white">{{ number_format($jobStats['expired']) }}</span>
                        </span>
                        <span>
                            <span class="text-slate-500 dark:text-slate-400">{{ __('Closed:') }}</span>
                            <span class="font-semibold tabular-nums text-slate-900 dark:text-white">{{ number_format($jobStats['closed']) }}</span>
                        </span>
                        <span>
                            <span class="text-slate-500 dark:text-slate-400">{{ __('Archived:') }}</span>
                            <span class="font-semibold tabular-nums text-slate-900 dark:text-white">{{ number_format($jobStats['archived']) }}</span>
                        </span>
                    </div>
                </x-slot:footer>
            </x-ui.card>

            <x-ui.card
                :title="__('Applications by status')"
                :description="__('Current candidate progression across all hiring stages.')"
            >
                <x-dashboard.funnel :distribution="$statusDistribution" />

                <x-slot:footer>
                    <div class="flex items-center justify-between text-xs">
                        <span>
                            <span class="text-slate-500 dark:text-slate-400">{{ __('Total:') }}</span>
                            <span class="font-semibold tabular-nums text-slate-900 dark:text-white">{{ number_format($applicationStats['total']) }}</span>
                        </span>
                        <a href="{{ route('applications.index') }}" wire:navigate
                            class="inline-flex items-center gap-1 font-medium text-indigo-600 transition hover:text-indigo-700 dark:text-indigo-400 dark:hover:text-indigo-300">
                            <span>{{ __('View pipeline') }}</span>
                            <flux:icon.arrow-right class="size-3" />
                        </a>
                    </div>
                </x-slot:footer>
            </x-ui.card>
        </div>

        {{-- 4. Jobs --}}
        <x-ui.card :padding="false">
            <x-slot:header>
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex min-w-0 flex-col gap-2">
                        <h2 class="text-base font-semibold tracking-tight text-slate-900 dark:text-white">
                            {{ __('Jobs') }}
                        </h2>
                        <x-dashboard.filter-chips :chips="$jobChips" />
                    </div>
                    @can('viewAny', \Shagalni\Shared\Models\JobVacancy::class)
                        <a href="{{ route('jobs.index') }}" wire:navigate
                            class="inline-flex shrink-0 items-center gap-1 text-xs font-medium text-indigo-600 transition hover:text-indigo-700 dark:text-indigo-400 dark:hover:text-indigo-300">
                            {{ __('All jobs') }}
                            <flux:icon.arrow-right class="size-3" />
                        </a>
                    @endcan
                </div>
            </x-slot:header>

            @if ($recentJobs->isEmpty())
                <div class="p-5">
                    <x-ui.empty-state
                        icon="briefcase"
                        :title="__('No jobs yet')"
                        :text="__('Jobs you publish will appear here.')"
                    >
                        @can('create', \Shagalni\Shared\Models\JobVacancy::class)
                            <x-slot:action>
                                <a href="{{ route('jobs.create') }}" wire:navigate
                                    class="inline-flex items-center gap-1.5 rounded-lg bg-indigo-600 px-3.5 py-2 text-sm font-semibold text-white shadow-xs transition hover:bg-indigo-700 dark:bg-indigo-500 dark:hover:bg-indigo-600">
                                    <flux:icon.plus class="size-4" />
                                    {{ __('Post your first job') }}
                                </a>
                            </x-slot:action>
                        @endcan
                    </x-ui.empty-state>
                </div>
            @else
                <x-ui.table
                    :headers="[__('Job Title'), __('Status'), __('Created'), ['label' => __('Action'), 'align' => 'right']]"
                    class="rounded-none border-0 shadow-none"
                >
                    @foreach ($recentJobs as $job)
                        <tr>
                            <td class="px-5 py-3 font-medium text-slate-900 dark:text-white">
                                @can('view', $job)
                                    <a href="{{ route('jobs.show', $job) }}" wire:navigate
                                        class="transition hover:text-indigo-600 dark:hover:text-indigo-400">
                                        {{ $job->title }}
                                    </a>
                                @else
                                    {{ $job->title }}
                                @endcan
                            </td>
                            <td class="px-5 py-3">
                                <x-ui.badge type="job" :status="$job->status" />
                            </td>
                            <td class="px-5 py-3 text-slate-500 dark:text-slate-400">
                                <time datetime="{{ $job->created_at->toAtomString() }}">
                                    {{ $job->created_at->format('M j, Y') }}
                                </time>
                            </td>
                            <td class="px-5 py-3 text-right">
                                @can('view', $job)
                                    <a href="{{ route('jobs.show', $job) }}" wire:navigate
                                        class="inline-flex items-center gap-1 font-medium text-indigo-600 transition hover:text-indigo-700 dark:text-indigo-400 dark:hover:text-indigo-300">
                                        <span>{{ __('View') }}</span>
                                        <flux:icon.arrow-right class="size-3.5" />
                                    </a>
                                @endcan
                            </td>
                        </tr>
                    @endforeach
                </x-ui.table>
            @endif
        </x-ui.card>
    </div>
</x-jobs.layout>
