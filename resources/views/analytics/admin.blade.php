<x-jobs.layout title="Dashboard">
    @php
        $maxCompanyApps = !empty($topCompanyValues) ? max($topCompanyValues) : 1;
        $hasAttentionCounts = isset($activity['pending_approval'], $activity['pending_change_requests'])
            && is_numeric($activity['pending_approval'])
            && is_numeric($activity['pending_change_requests']);
        $pendingCompanyApprovals = $hasAttentionCounts ? (int) $activity['pending_approval'] : null;
        $pendingChangeRequests = $hasAttentionCounts ? (int) $activity['pending_change_requests'] : null;
        $pendingAttentionCount = ($pendingCompanyApprovals ?? 0) + ($pendingChangeRequests ?? 0);
    @endphp

    <div class="flex flex-col gap-6">
        {{-- 1. Page Header --}}
        <x-ui.page-header
            :title="__('Platform overview')"
            :description="__('Key metrics, application trends, and items awaiting administrative review.')"
        >
            <x-slot:actions>
                <span class="rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium uppercase tracking-wide text-slate-500 shadow-xs dark:border-slate-800 dark:bg-slate-900 dark:text-slate-400">
                    {{ __('Last 30 days') }}
                </span>
            </x-slot:actions>
        </x-ui.page-header>

        {{-- 2. Key metrics --}}
        <section aria-label="{{ __('Key metrics') }}" class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <x-ui.stat-card
                :label="__('Total Users')"
                :value="number_format($totals['users'])"
                :delta="'+' . number_format($activity['new_users']) . ' ' . __('this month')"
                icon="users"
                :href="auth()->user()->can('viewAny', \Shagalni\Shared\Models\User::class) ? route('users.index') : null"
            />
            <x-ui.stat-card
                :label="__('Companies')"
                :value="number_format($totals['companies'])"
                :delta="'+' . number_format($activity['company_registrations']) . ' ' . __('this month')"
                icon="building-office-2"
                :href="auth()->user()->can('viewAny', \Shagalni\Shared\Models\Company::class) ? route('companies.index') : null"
            />
            <x-ui.stat-card
                :label="__('Published Jobs')"
                :value="number_format($totals['jobs'])"
                :delta="'+' . number_format($activity['jobs_published']) . ' ' . __('this month')"
                icon="briefcase"
                :href="auth()->user()->can('viewAny', \Shagalni\Shared\Models\JobVacancy::class) ? route('jobs.index') : null"
            />
            <x-ui.stat-card
                :label="__('Total Applications')"
                :value="number_format($totals['applications'])"
                :delta="'+' . number_format($activity['applications_submitted']) . ' ' . __('this month')"
                icon="document-text"
                :accent="true"
            />
        </section>

        {{-- 3. Analytics Charts Row --}}
        <div class="grid gap-6 lg:grid-cols-3">
            {{-- Applications per day (2/3 width) --}}
            <x-ui.card
                class="lg:col-span-2"
                :title="__('Applications per day')"
                :description="__('Candidate applications submitted over the rolling 30-day window.')"
            >
                <x-analytics.chart
                    type="line"
                    label="Applications submitted"
                    :labels="$dailyLabels"
                    :values="$dailyValues"
                    height="h-64"
                />
            </x-ui.card>

            {{-- Application Funnel (1/3 width) --}}
            <x-ui.card
                :title="__('Application funnel')"
                :description="__('Current pipeline status distribution.')"
            >
                <x-dashboard.funnel :distribution="$distribution" />

                <x-slot:footer>
                    <div class="flex items-center justify-between text-xs">
                        <span>
                            <span class="text-slate-500 dark:text-slate-400">{{ __('Acceptance:') }}</span>
                            <span class="font-semibold tabular-nums text-slate-900 dark:text-white">
                                {{ $totals['acceptance_rate'] === null ? '—' : $totals['acceptance_rate'] . '%' }}
                            </span>
                        </span>
                        <span class="text-slate-300 dark:text-slate-700">·</span>
                        <span>
                            <span class="text-slate-500 dark:text-slate-400">{{ __('Rejection:') }}</span>
                            <span class="font-semibold tabular-nums text-slate-900 dark:text-white">
                                {{ $totals['rejection_rate'] === null ? '—' : $totals['rejection_rate'] . '%' }}
                            </span>
                        </span>
                    </div>
                </x-slot:footer>
            </x-ui.card>
        </div>

        {{-- 4. Operations & Tables Row --}}
        <div class="grid gap-6 lg:grid-cols-2">
            {{-- Needs attention --}}
            <x-ui.card :title="__('Needs attention')" :description="__('Pending company approvals and change requests.')" :padding="false">
                @if ($hasAttentionCounts && $pendingAttentionCount === 0)
                    <div class="p-5">
                        <x-ui.empty-state
                            icon="check-circle"
                            :title="__('Nothing needs your attention')"
                            :text="__('All company registrations and change requests have been reviewed.')"
                        />
                    </div>
                @else
                    <x-ui.table
                        :headers="[__('Queue / Entity'), __('Status'), ['label' => __('Action'), 'align' => 'right']]"
                        class="rounded-none border-0 shadow-none"
                    >
                        @if (!$hasAttentionCounts || $pendingCompanyApprovals > 0)
                            <tr>
                                <td class="px-5 py-3">
                                    <div class="flex items-center gap-2.5">
                                        <flux:icon.building-office-2 class="size-4 shrink-0 text-slate-400" />
                                        <div>
                                            <p class="font-medium text-slate-900 dark:text-white">{{ __('Company Registrations') }}</p>
                                            <p class="text-xs text-slate-500 dark:text-slate-400">
                                                {{ __('Pending approval') }}
                                            </p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-3">
                                    <x-ui.badge
                                        type="company"
                                        status="pending_approval"
                                        :label="$hasAttentionCounts ? __(':count pending', ['count' => number_format($pendingCompanyApprovals)]) : __('Pending count unavailable')"
                                    />
                                </td>
                                <td class="px-5 py-3 text-right">
                                    @can('viewAny', \Shagalni\Shared\Models\Company::class)
                                        <a href="{{ route('companies.index', ['status' => 'pending']) }}" wire:navigate
                                            class="inline-flex items-center gap-1 font-medium text-indigo-600 transition hover:text-indigo-700 dark:text-indigo-400 dark:hover:text-indigo-300">
                                            <span>{{ __('Review') }}</span>
                                            <flux:icon.arrow-right class="size-3.5" />
                                        </a>
                                    @endcan
                                </td>
                            </tr>
                        @endif

                        @if (!$hasAttentionCounts || $pendingChangeRequests > 0)
                            <tr>
                                <td class="px-5 py-3">
                                    <div class="flex items-center gap-2.5">
                                        <flux:icon.clipboard-document-check class="size-4 shrink-0 text-slate-400" />
                                        <div>
                                            <p class="font-medium text-slate-900 dark:text-white">{{ __('Company Change Requests') }}</p>
                                            <p class="text-xs text-slate-500 dark:text-slate-400">
                                                {{ __('Pending profile and corporate info changes') }}
                                            </p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-3">
                                    <x-ui.badge
                                        type="company"
                                        status="pending_approval"
                                        :label="$hasAttentionCounts ? __(':count pending', ['count' => number_format($pendingChangeRequests)]) : __('Pending count unavailable')"
                                    />
                                </td>
                                <td class="px-5 py-3 text-right">
                                    @can('viewAny', \Shagalni\Shared\Models\CompanyChangeRequest::class)
                                        <a href="{{ route('company-change-requests.index') }}" wire:navigate
                                            class="inline-flex items-center gap-1 font-medium text-indigo-600 transition hover:text-indigo-700 dark:text-indigo-400 dark:hover:text-indigo-300">
                                            <span>{{ __('Review') }}</span>
                                            <flux:icon.arrow-right class="size-3.5" />
                                        </a>
                                    @endcan
                                </td>
                            </tr>
                        @endif
                    </x-ui.table>
                @endif
            </x-ui.card>

            {{-- Top companies --}}
            <x-ui.card :title="__('Top companies')" :description="__('Employers with the highest application volume.')" :padding="false">
                @can('viewAny', \Shagalni\Shared\Models\Company::class)
                    <x-slot:actions>
                        <a href="{{ route('companies.index') }}" wire:navigate
                            class="inline-flex items-center gap-1 text-xs font-medium text-indigo-600 transition hover:text-indigo-700 dark:text-indigo-400 dark:hover:text-indigo-300">
                            {{ __('All companies') }}
                            <flux:icon.arrow-right class="size-3" />
                        </a>
                    </x-slot:actions>
                @endcan

                @if (empty($topCompanyNames))
                    <div class="p-5">
                        <x-ui.empty-state
                            icon="building-office-2"
                            :title="__('No company data recorded yet.')"
                            :text="__('Companies with submitted applications will appear here.')"
                        />
                    </div>
                @else
                    <x-ui.table
                        :headers="[__('Company'), ['label' => __('Applications'), 'align' => 'right']]"
                        class="rounded-none border-0 shadow-none"
                    >
                        @foreach ($topCompanyNames as $i => $name)
                            @php
                                $apps = $topCompanyValues[$i] ?? 0;
                                $pct = $maxCompanyApps > 0 ? ($apps / $maxCompanyApps) * 100 : 0;
                            @endphp
                            <tr>
                                <td class="px-5 py-3 font-medium text-slate-900 dark:text-white">
                                    <div class="flex items-center gap-2.5">
                                        <span class="flex size-5 shrink-0 items-center justify-center rounded-full bg-slate-100 text-[10px] font-semibold text-slate-600 dark:bg-slate-800 dark:text-slate-400">
                                            {{ $i + 1 }}
                                        </span>
                                        <span>{{ $name }}</span>
                                    </div>
                                </td>
                                <td class="px-5 py-3">
                                    <div class="flex items-center justify-end gap-3">
                                        <div class="h-1.5 w-24 overflow-hidden rounded-full bg-slate-100 dark:bg-slate-800" title="{{ number_format($apps) }} applications">
                                            <div class="h-full rounded-full bg-indigo-600 dark:bg-indigo-500" style="width: {{ max($pct, 4) }}%"></div>
                                        </div>
                                        <span class="min-w-8 text-right font-medium tabular-nums text-slate-900 dark:text-white">
                                            {{ number_format($apps) }}
                                        </span>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </x-ui.table>
                @endif
            </x-ui.card>
        </div>
    </div>
</x-jobs.layout>
