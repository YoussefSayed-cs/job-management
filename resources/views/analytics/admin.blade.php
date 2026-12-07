<x-jobs.layout title="Dashboard">
    @php
        $maxCompanyApps = !empty($topCompanyValues) ? max($topCompanyValues) : 1;
        $pendingCompanyApprovals = (int) ($attentionCounts['pending_approval'] ?? ($activity['pending_approval'] ?? 0));
        $pendingChangeRequests = (int) ($attentionCounts['pending_change_requests'] ?? ($activity['pending_change_requests'] ?? 0));
        $failedAiAnalyses = (int) ($attentionCounts['failed_ai_analyses'] ?? 0);
        $pendingAttentionCount = $pendingCompanyApprovals + $pendingChangeRequests + $failedAiAnalyses;
    @endphp

    <div class="flex flex-col gap-6">
        {{-- 1. Page Header --}}
        <x-ui.page-header
            :title="__('Platform overview')"
            :description="__('Key metrics, application trends, and items awaiting administrative review.')"
        >
            <x-slot:actions>
                <span class="inline-flex items-center rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium uppercase tracking-wide text-slate-500 shadow-xs dark:border-slate-800 dark:bg-slate-900 dark:text-slate-400">
                    {{ __('Last 30 days') }}
                </span>
            </x-slot:actions>
        </x-ui.page-header>

        {{-- 2. Key metrics --}}
        <section aria-label="{{ __('Key metrics') }}" class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <x-ui.stat-card
                :label="__('Total Users')"
                :value="number_format($totals['users'])"
                icon="users"
                :href="auth()->user()->can('viewAny', \Shagalni\Shared\Models\User::class) ? route('users.index') : null"
            >
                <x-slot:delta>
                    <span class="inline-flex items-center rounded-full border border-emerald-200 bg-emerald-50 px-2 py-0.5 text-xs font-medium text-emerald-700 dark:border-emerald-800/50 dark:bg-emerald-950/40 dark:text-emerald-300">
                        +{{ number_format($activity['new_users']) }} {{ __('this month') }}
                    </span>
                </x-slot:delta>
            </x-ui.stat-card>

            <x-ui.stat-card
                :label="__('Companies')"
                :value="number_format($totals['companies'])"
                icon="building-office-2"
                :href="auth()->user()->can('viewAny', \Shagalni\Shared\Models\Company::class) ? route('companies.index') : null"
            >
                <x-slot:delta>
                    <span class="inline-flex items-center rounded-full border border-emerald-200 bg-emerald-50 px-2 py-0.5 text-xs font-medium text-emerald-700 dark:border-emerald-800/50 dark:bg-emerald-950/40 dark:text-emerald-300">
                        +{{ number_format($activity['company_registrations']) }} {{ __('this month') }}
                    </span>
                </x-slot:delta>
            </x-ui.stat-card>

            <x-ui.stat-card
                :label="__('Published Jobs')"
                :value="number_format($totals['jobs'])"
                icon="briefcase"
                :href="auth()->user()->can('viewAny', \Shagalni\Shared\Models\JobVacancy::class) ? route('jobs.index') : null"
            >
                <x-slot:delta>
                    <span class="inline-flex items-center rounded-full border border-emerald-200 bg-emerald-50 px-2 py-0.5 text-xs font-medium text-emerald-700 dark:border-emerald-800/50 dark:bg-emerald-950/40 dark:text-emerald-300">
                        +{{ number_format($activity['jobs_published']) }} {{ __('this month') }}
                    </span>
                </x-slot:delta>
            </x-ui.stat-card>

            <x-ui.stat-card
                :label="__('Total Applications')"
                :value="number_format($totals['applications'])"
                icon="document-text"
                :accent="true"
            >
                <x-slot:delta>
                    <span class="inline-flex items-center rounded-full border border-indigo-200 bg-indigo-50 px-2 py-0.5 text-xs font-medium text-indigo-700 dark:border-indigo-800/50 dark:bg-indigo-950/40 dark:text-indigo-300">
                        +{{ number_format($activity['applications_submitted']) }} {{ __('this month') }}
                    </span>
                </x-slot:delta>
            </x-ui.stat-card>
        </section>

        {{-- 3. Analytics Charts Row --}}
        <div class="grid gap-6 lg:grid-cols-3">
            {{-- Applications per day (2/3 width) --}}
            <x-ui.card
                class="lg:col-span-2"
                :title="__('Applications per day')"
                :description="__('Candidate applications submitted over the rolling 30-day window.')"
            >
                <x-slot:actions>
                    <span class="inline-flex items-center rounded-full border border-slate-200 bg-slate-50 px-2.5 py-0.5 text-xs font-medium text-slate-600 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300">
                        {{ __('Last 30 days') }}
                    </span>
                </x-slot:actions>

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
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-1 text-xs font-medium text-emerald-700 dark:border-emerald-800/50 dark:bg-emerald-950/40 dark:text-emerald-300">
                            <span>{{ __('Acceptance') }}</span>
                            <span class="font-semibold tabular-nums">
                                {{ $totals['acceptance_rate'] === null ? '—' : $totals['acceptance_rate'] . '%' }}
                            </span>
                        </span>
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-red-200 bg-red-50 px-2.5 py-1 text-xs font-medium text-red-700 dark:border-red-800/50 dark:bg-red-950/40 dark:text-red-300">
                            <span>{{ __('Rejection') }}</span>
                            <span class="font-semibold tabular-nums">
                                {{ $totals['rejection_rate'] === null ? '—' : $totals['rejection_rate'] . '%' }}
                            </span>
                        </span>
                    </div>
                </x-slot:footer>
            </x-ui.card>
        </div>

        {{-- 4. Operations & Tables Row --}}
        <div class="grid gap-6 lg:grid-cols-2">
            {{-- Needs attention actionable list --}}
            <x-ui.card :title="__('Needs attention')" :description="__('Pending company approvals, change requests, and failed AI analyses.')" :padding="false">
                @if ($pendingAttentionCount === 0)
                    <div class="p-5">
                        <x-ui.empty-state
                            icon="check-circle"
                            :title="__('Nothing needs your attention')"
                            :text="__('All company registrations, change requests, and AI analyses are up to date.')"
                        />
                    </div>
                @else
                    <ul class="divide-y divide-slate-100 dark:divide-slate-800">
                        @if ($pendingCompanyApprovals > 0 && \Illuminate\Support\Facades\Route::has('companies.index'))
                            <li class="flex items-center justify-between gap-4 px-5 py-4 transition-colors hover:bg-slate-50/80 dark:hover:bg-slate-800/40">
                                <div class="flex min-w-0 items-center gap-3">
                                    <span class="flex size-9 shrink-0 items-center justify-center rounded-lg border border-amber-200 bg-amber-50 text-amber-700 dark:border-amber-800/50 dark:bg-amber-950/40 dark:text-amber-300">
                                        <flux:icon.building-office-2 class="size-4" />
                                    </span>
                                    <div class="min-w-0">
                                        <p class="text-sm font-medium text-slate-900 dark:text-white">{{ __('Pending company registrations') }}</p>
                                        <p class="text-xs text-slate-500 dark:text-slate-400">{{ __('Awaiting registration review') }}</p>
                                    </div>
                                </div>
                                <div class="flex shrink-0 items-center gap-3">
                                    <x-ui.badge type="company" status="pending_approval" :label="number_format($pendingCompanyApprovals)" />
                                    @can('viewAny', \Shagalni\Shared\Models\Company::class)
                                        <a href="{{ route('companies.index', ['status' => 'pending_approval']) }}" wire:navigate
                                            class="inline-flex items-center gap-1 text-sm font-medium text-indigo-600 transition hover:text-indigo-700 dark:text-indigo-400 dark:hover:text-indigo-300">
                                            <span>{{ __('Review') }}</span>
                                            <flux:icon.arrow-right class="size-3.5" />
                                        </a>
                                    @endcan
                                </div>
                            </li>
                        @endif

                        @if ($pendingChangeRequests > 0 && \Illuminate\Support\Facades\Route::has('company-change-requests.index'))
                            <li class="flex items-center justify-between gap-4 px-5 py-4 transition-colors hover:bg-slate-50/80 dark:hover:bg-slate-800/40">
                                <div class="flex min-w-0 items-center gap-3">
                                    <span class="flex size-9 shrink-0 items-center justify-center rounded-lg border border-amber-200 bg-amber-50 text-amber-700 dark:border-amber-800/50 dark:bg-amber-950/40 dark:text-amber-300">
                                        <flux:icon.clipboard-document-check class="size-4" />
                                    </span>
                                    <div class="min-w-0">
                                        <p class="text-sm font-medium text-slate-900 dark:text-white">{{ __('Pending change requests') }}</p>
                                        <p class="text-xs text-slate-500 dark:text-slate-400">{{ __('Company name or industry updates') }}</p>
                                    </div>
                                </div>
                                <div class="flex shrink-0 items-center gap-3">
                                    <x-ui.badge type="company" status="pending_approval" :label="number_format($pendingChangeRequests)" />
                                    @can('viewAny', \Shagalni\Shared\Models\CompanyChangeRequest::class)
                                        <a href="{{ route('company-change-requests.index') }}" wire:navigate
                                            class="inline-flex items-center gap-1 text-sm font-medium text-indigo-600 transition hover:text-indigo-700 dark:text-indigo-400 dark:hover:text-indigo-300">
                                            <span>{{ __('Review') }}</span>
                                            <flux:icon.arrow-right class="size-3.5" />
                                        </a>
                                    @endcan
                                </div>
                            </li>
                        @endif

                        @if ($failedAiAnalyses > 0 && \Illuminate\Support\Facades\Route::has('ai-analyses.failed'))
                            <li class="flex items-center justify-between gap-4 px-5 py-4 transition-colors hover:bg-slate-50/80 dark:hover:bg-slate-800/40">
                                <div class="flex min-w-0 items-center gap-3">
                                    <span class="flex size-9 shrink-0 items-center justify-center rounded-lg border border-red-200 bg-red-50 text-red-700 dark:border-red-800/50 dark:bg-red-950/40 dark:text-red-300">
                                        <flux:icon.exclamation-triangle class="size-4" />
                                    </span>
                                    <div class="min-w-0">
                                        <p class="text-sm font-medium text-slate-900 dark:text-white">{{ __('Failed AI analyses') }}</p>
                                        <p class="text-xs text-slate-500 dark:text-slate-400">{{ __('Available to retry') }}</p>
                                    </div>
                                </div>
                                <div class="flex shrink-0 items-center gap-3">
                                    <x-ui.badge type="ai" status="failed" :label="number_format($failedAiAnalyses)" />
                                    @can('viewFailed', \Shagalni\Shared\Models\AiAnalysis::class)
                                        <a href="{{ route('ai-analyses.failed') }}" wire:navigate
                                            class="inline-flex items-center gap-1 text-sm font-medium text-indigo-600 transition hover:text-indigo-700 dark:text-indigo-400 dark:hover:text-indigo-300">
                                            <span>{{ __('View') }}</span>
                                            <flux:icon.arrow-right class="size-3.5" />
                                        </a>
                                    @endcan
                                </div>
                            </li>
                        @endif
                    </ul>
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
                                $logo = $topCompanyLogos[$name] ?? null;
                            @endphp
                            <tr>
                                <td class="px-5 py-3 font-medium text-slate-900 dark:text-white">
                                    <div class="flex items-center gap-3">
                                        <span class="flex size-5 shrink-0 items-center justify-center rounded-full bg-slate-100 text-[11px] font-semibold text-slate-600 dark:bg-slate-800 dark:text-slate-400">
                                            {{ $i + 1 }}
                                        </span>
                                        <x-ui.avatar :src="$logo" :name="$name" size="sm" />
                                        <span class="truncate">{{ $name }}</span>
                                    </div>
                                </td>
                                <td class="px-5 py-3">
                                    <div class="flex items-center justify-end gap-3">
                                        <div class="hidden h-1.5 w-24 overflow-hidden rounded-full bg-slate-100 sm:block dark:bg-slate-800" title="{{ number_format($apps) }} applications">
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
