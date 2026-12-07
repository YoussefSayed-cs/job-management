@php
    $owner = $company->owner;
    $ownerVerified = $owner->hasVerifiedEmail();
    $isPending = $company->registration_status === \Shagalni\Shared\Enums\RegistrationStatus::PendingApproval;
    $logoUrl = $company->logo ? asset('storage/' . $company->logo) : null;
    $canAnalytics = \Illuminate\Support\Facades\Route::has('companies.analytics')
        && auth()->user()->can('viewAnalytics', $company);
@endphp

<x-jobs.layout :title="$company->name">
    <div x-data="{ tab: 'overview' }" class="flex flex-col gap-6">
        <x-ui.page-header
            :title="$company->name"
            :description="__('Company details and registration review.')"
            :breadcrumbs="[
                ['label' => __('Companies'), 'url' => route('companies.index')],
                ['label' => $company->name],
            ]"
        >
            <x-slot:badge>
                <div class="flex items-center gap-2.5">
                    <x-ui.avatar :src="$logoUrl" :name="$company->name" size="sm" />
                    <x-ui.badge type="company" :status="$company->registration_status" />
                </div>
            </x-slot:badge>

            <x-slot:actions>
                @if ($isPending)
                    @if ($ownerVerified)
                        <form method="POST" action="{{ route('companies.approve', $company) }}">
                            @csrf
                            <button type="submit"
                                class="inline-flex items-center rounded-lg border border-emerald-200 bg-emerald-50 px-3.5 py-2 text-sm font-semibold text-emerald-700 transition hover:bg-emerald-100 dark:border-emerald-800/60 dark:bg-emerald-950/40 dark:text-emerald-300 dark:hover:bg-emerald-950/70">
                                {{ __('Approve') }}
                            </button>
                        </form>
                    @else
                        <button type="button" disabled
                            title="{{ __('Owner email not verified') }}"
                            class="inline-flex cursor-not-allowed items-center rounded-lg border border-slate-200 bg-slate-100 px-3.5 py-2 text-sm font-semibold text-slate-400 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-500">
                            {{ __('Approve') }}
                        </button>
                    @endif

                    <button type="button"
                        x-on:click="$dispatch('open-confirm-modal', 'reject-company-detail')"
                        class="inline-flex items-center rounded-lg border border-red-200 bg-red-50 px-3.5 py-2 text-sm font-semibold text-red-700 transition hover:bg-red-100 dark:border-red-800/60 dark:bg-red-950/40 dark:text-red-300 dark:hover:bg-red-950/70">
                        {{ __('Reject') }}
                    </button>
                @endif

                <a href="{{ route('companies.index') }}" wire:navigate
                    class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 shadow-xs transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700">
                    ← {{ __('Back to companies') }}
                </a>
            </x-slot:actions>
        </x-ui.page-header>

        @if ($errors->has('company') || $errors->has('rejection_reason'))
            <div role="alert"
                class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-800 dark:border-red-800/50 dark:bg-red-950/50 dark:text-red-200">
                {{ $errors->first('company') ?: $errors->first('rejection_reason') }}
            </div>
        @endif

        {{-- Tabs: Overview | Jobs (| Analytics) --}}
        <nav aria-label="{{ __('Company sections') }}" class="flex items-center gap-1 border-b border-slate-200 dark:border-slate-800">
            <button type="button" x-on:click="tab = 'overview'"
                x-bind:class="tab === 'overview' ? 'text-indigo-600 dark:text-indigo-400' : 'text-slate-600 hover:text-slate-900 dark:text-slate-400 dark:hover:text-slate-200'"
                class="relative px-4 py-2.5 text-sm font-medium transition-colors">
                {{ __('Overview') }}
                <span x-show="tab === 'overview'" aria-hidden="true" class="absolute inset-x-0 bottom-0 h-0.5 bg-indigo-600 dark:bg-indigo-400"></span>
            </button>

            <button type="button" x-on:click="tab = 'jobs'"
                x-bind:class="tab === 'jobs' ? 'text-indigo-600 dark:text-indigo-400' : 'text-slate-600 hover:text-slate-900 dark:text-slate-400 dark:hover:text-slate-200'"
                class="relative inline-flex items-center gap-2 px-4 py-2.5 text-sm font-medium transition-colors">
                {{ __('Jobs') }}
                <span class="rounded-full bg-slate-100 px-2 py-0.5 text-xs font-semibold tabular-nums text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                    {{ $jobs->count() }}
                </span>
                <span x-show="tab === 'jobs'" aria-hidden="true" class="absolute inset-x-0 bottom-0 h-0.5 bg-indigo-600 dark:bg-indigo-400"></span>
            </button>

            @if ($canAnalytics)
                <a href="{{ route('companies.analytics', $company) }}" wire:navigate
                    class="relative inline-flex items-center gap-1.5 px-4 py-2.5 text-sm font-medium text-slate-600 transition-colors hover:text-slate-900 dark:text-slate-400 dark:hover:text-slate-200">
                    {{ __('Analytics') }}
                    <flux:icon.arrow-top-right-on-square class="size-3.5" />
                </a>
            @endif
        </nav>

        {{-- Overview Tab --}}
        <div x-show="tab === 'overview'" class="space-y-6">
            <div class="grid gap-6 lg:grid-cols-2">
                <x-ui.card :title="__('Company profile')">
                    <x-slot:actions>
                        <x-ui.badge type="company" :status="$company->registration_status" />
                    </x-slot:actions>

                    <dl class="space-y-4 text-sm">
                        <div>
                            <dt class="text-xs font-medium uppercase tracking-wide text-slate-500 dark:text-slate-400">{{ __('Industry') }}</dt>
                            <dd class="mt-1 font-medium text-slate-900 dark:text-white">{{ $company->industry ?: '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium uppercase tracking-wide text-slate-500 dark:text-slate-400">{{ __('Location') }}</dt>
                            <dd class="mt-1 font-medium text-slate-900 dark:text-white">{{ $company->location ?: '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium uppercase tracking-wide text-slate-500 dark:text-slate-400">{{ __('Website') }}</dt>
                            <dd class="mt-1 font-medium text-slate-900 dark:text-white">{{ $company->website ?? '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium uppercase tracking-wide text-slate-500 dark:text-slate-400">{{ __('Description') }}</dt>
                            <dd class="mt-1 whitespace-pre-line text-slate-700 dark:text-slate-300">{{ $company->description ?? '—' }}</dd>
                        </div>
                    </dl>
                </x-ui.card>

                <x-ui.card :title="__('Company owner')">
                    <x-slot:actions>
                        <x-ui.badge type="account" :status="$owner->status" />
                    </x-slot:actions>

                    <dl class="space-y-4 text-sm">
                        <div>
                            <dt class="text-xs font-medium uppercase tracking-wide text-slate-500 dark:text-slate-400">{{ __('Full name') }}</dt>
                            <dd class="mt-1 font-medium text-slate-900 dark:text-white">{{ $owner->full_name }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium uppercase tracking-wide text-slate-500 dark:text-slate-400">{{ __('Email') }}</dt>
                            <dd class="mt-1 font-medium text-slate-900 dark:text-white">{{ $owner->email }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium uppercase tracking-wide text-slate-500 dark:text-slate-400">{{ __('Phone') }}</dt>
                            <dd class="mt-1 font-medium text-slate-900 dark:text-white">{{ $owner->phone ?: '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium uppercase tracking-wide text-slate-500 dark:text-slate-400">{{ __('Email verified') }}</dt>
                            <dd class="mt-1">
                                @if ($ownerVerified)
                                    <span class="inline-flex items-center gap-1.5 text-sm font-medium text-emerald-700 dark:text-emerald-400">
                                        <flux:icon.check-circle class="size-4" />
                                        {{ __('Verified') }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 text-sm font-medium text-amber-700 dark:text-amber-400">
                                        <flux:icon.clock class="size-4" />
                                        {{ __('Not verified') }}
                                    </span>
                                @endif
                            </dd>
                        </div>
                    </dl>
                </x-ui.card>
            </div>

            {{-- Registration Review --}}
            <x-ui.card :title="__('Registration review')">
                @if ($isPending)
                    @if (!$ownerVerified)
                        <div class="rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800 dark:border-amber-800/50 dark:bg-amber-950/40 dark:text-amber-200">
                            {{ __('This registration cannot be approved yet. The owner has not verified their email address.') }}
                        </div>
                    @else
                        <p class="text-sm text-slate-600 dark:text-slate-300">
                            {{ __('Approving activates the owner\'s Backoffice access and sends them an email and an in-app notification.') }}
                        </p>
                    @endif

                    <div class="mt-4 flex flex-wrap items-center gap-3">
                        @if ($ownerVerified)
                            <form method="POST" action="{{ route('companies.approve', $company) }}">
                                @csrf
                                <button type="submit"
                                    class="inline-flex items-center rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-2 text-sm font-semibold text-emerald-700 transition hover:bg-emerald-100 dark:border-emerald-800/60 dark:bg-emerald-950/40 dark:text-emerald-300 dark:hover:bg-emerald-950/70">
                                    {{ __('Approve registration') }}
                                </button>
                            </form>
                        @else
                            <button type="button" disabled
                                title="{{ __('Owner email not verified') }}"
                                class="inline-flex cursor-not-allowed items-center rounded-lg border border-slate-200 bg-slate-100 px-4 py-2 text-sm font-semibold text-slate-400 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-500">
                                {{ __('Approve registration') }}
                            </button>
                        @endif

                        <button type="button"
                            x-on:click="$dispatch('open-confirm-modal', 'reject-company-detail')"
                            class="inline-flex items-center rounded-lg border border-red-200 bg-red-50 px-4 py-2 text-sm font-semibold text-red-700 transition hover:bg-red-100 dark:border-red-800/60 dark:bg-red-950/40 dark:text-red-300 dark:hover:bg-red-950/70">
                            {{ __('Reject registration') }}
                        </button>
                    </div>
                @else
                    <dl class="grid gap-4 text-sm sm:grid-cols-2">
                        <div>
                            <dt class="text-xs font-medium uppercase tracking-wide text-slate-500 dark:text-slate-400">{{ __('Reviewed by') }}</dt>
                            <dd class="mt-1 font-medium text-slate-900 dark:text-white">{{ $company->reviewer?->full_name ?? '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium uppercase tracking-wide text-slate-500 dark:text-slate-400">{{ __('Reviewed at') }}</dt>
                            <dd class="mt-1 font-medium text-slate-900 dark:text-white">{{ $company->reviewed_at?->format('M j, Y H:i') ?? '—' }}</dd>
                        </div>
                        @if ($company->rejection_reason)
                            <div class="sm:col-span-2">
                                <dt class="text-xs font-medium uppercase tracking-wide text-slate-500 dark:text-slate-400">{{ __('Rejection reason') }}</dt>
                                <dd class="mt-1 whitespace-pre-line font-medium text-slate-900 dark:text-white">{{ $company->rejection_reason }}</dd>
                            </div>
                        @endif
                    </dl>
                @endif
            </x-ui.card>
        </div>

        {{-- Jobs Tab --}}
        <div x-show="tab === 'jobs'" x-cloak>
            <x-ui.card :title="__('Latest jobs')" :description="__('Recent job vacancies posted by this company.')" :padding="false">
                @if ($jobs->isEmpty())
                    <div class="p-5">
                        <x-ui.empty-state
                            icon="briefcase"
                            :title="__('No jobs yet')"
                            :text="__('This company has not posted any job vacancies yet.')"
                        />
                    </div>
                @else
                    <x-ui.table
                        :headers="[__('Job Title'), __('Status'), ['label' => __('Action'), 'align' => 'right']]"
                        class="rounded-none border-0 shadow-none"
                    >
                        @foreach ($jobs as $job)
                            <tr>
                                <td class="px-5 py-3 font-medium text-slate-900 dark:text-white">
                                    {{ $job->title }}
                                </td>
                                <td class="px-5 py-3">
                                    <x-ui.badge type="job" :status="$job->status" />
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
    </div>

    @if ($isPending)
        <x-ui.confirm-modal
            name="reject-company-detail"
            :title="__('Reject :name', ['name' => $company->name])"
            :message="__('Explain what the company owner needs to fix (minimum 10 characters).')"
            :confirm-label="__('Reject registration')"
            :danger="true"
            :require-textarea="true"
            textarea-name="rejection_reason"
            :textarea-label="__('Rejection reason')"
            :textarea-placeholder="__('Explain what needs to be updated...')"
            :form-action="route('companies.reject', $company)"
        />
    @endif
</x-jobs.layout>
