<x-jobs.layout :title="__('Companies')">
    @php
        $currentSearch = $filters['search'] ?? '';
        $currentStatus = $filters['status'] ?? '';
    @endphp

    <div class="flex flex-col gap-6">
        <x-ui.page-header
            :title="__('Companies')"
            :description="__('Review company registrations and browse all companies on the platform.')"
        />

        {{-- Filter bar --}}
        <x-ui.filter-bar
            :action="route('companies.index')"
            :reset-url="$currentSearch || $currentStatus ? route('companies.index') : null"
        >
            <div class="min-w-60 flex-1">
                <label for="search" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500 dark:text-slate-400">
                    {{ __('Search') }}
                </label>
                <input id="search" type="text" name="search" value="{{ $currentSearch }}"
                    placeholder="{{ __('Company name, owner name or owner email...') }}"
                    class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-hidden dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100">
            </div>

            <div class="w-full sm:w-56">
                <label for="status" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500 dark:text-slate-400">
                    {{ __('Registration status') }}
                </label>
                <select id="status" name="status"
                    class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-hidden dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100">
                    <option value="">{{ __('All statuses') }}</option>
                    @foreach (\Shagalni\Shared\Enums\RegistrationStatus::cases() as $status)
                        <option value="{{ $status->value }}" @selected($currentStatus === $status->value)>
                            {{ \Illuminate\Support\Str::headline($status->value) }}
                        </option>
                    @endforeach
                </select>
            </div>
        </x-ui.filter-bar>

        {{-- Companies Table --}}
        <x-ui.card
            :title="__('Companies')"
            :description="__(':count companies found', ['count' => number_format($companies->total())])"
            :padding="false"
        >
            @if ($companies->isEmpty())
                <div class="p-5">
                    <x-ui.empty-state
                        icon="building-office-2"
                        :title="__('No companies found')"
                        :text="__('Try adjusting your search or registration status filter.')"
                    >
                        @if ($currentSearch || $currentStatus)
                            <x-slot:action>
                                <a href="{{ route('companies.index') }}" wire:navigate
                                    class="inline-flex items-center rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 shadow-xs transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700">
                                    {{ __('Clear filters') }}
                                </a>
                            </x-slot:action>
                        @endif
                    </x-ui.empty-state>
                </div>
            @else
                <x-ui.table
                    :headers="[
                        __('Company'),
                        __('Industry'),
                        __('Owner'),
                        __('Status'),
                        __('Owner Verified'),
                        __('Jobs'),
                        ['label' => __('Actions'), 'align' => 'right'],
                    ]"
                    class="rounded-none border-0 shadow-none"
                >
                    @foreach ($companies as $company)
                        @php
                            $owner = $company->owner;
                            $ownerVerified = $owner->hasVerifiedEmail();
                            $isPending = $company->registration_status === \Shagalni\Shared\Enums\RegistrationStatus::PendingApproval;
                            $logoUrl = $company->logo ? asset('storage/' . $company->logo) : null;
                        @endphp
                        <tr>
                            <td class="px-5 py-3">
                                <div class="flex items-center gap-3">
                                    <x-ui.avatar :src="$logoUrl" :name="$company->name" size="sm" />
                                    <div class="min-w-0">
                                        <a href="{{ route('companies.show', $company) }}" wire:navigate
                                            class="block truncate font-medium text-slate-900 transition hover:text-indigo-600 dark:text-white dark:hover:text-indigo-400">
                                            {{ $company->name }}
                                        </a>
                                        @if ($company->location)
                                            <p class="truncate text-xs text-slate-500 dark:text-slate-400">
                                                {{ $company->location }}
                                            </p>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            <td class="px-5 py-3 text-slate-700 dark:text-slate-400">
                                {{ $company->industry ?: '—' }}
                            </td>

                            <td class="px-5 py-3">
                                <p class="font-medium text-slate-900 dark:text-white">{{ $owner->full_name }}</p>
                                <p class="text-xs text-slate-500 dark:text-slate-400">{{ $owner->email }}</p>
                            </td>

                            <td class="px-5 py-3">
                                <x-ui.badge type="company" :status="$company->registration_status" />
                            </td>

                            <td class="px-5 py-3">
                                @if ($ownerVerified)
                                    <span title="{{ __('Owner email verified') }}"
                                        class="inline-flex items-center gap-1 text-xs font-medium text-emerald-700 dark:text-emerald-400">
                                        <flux:icon.check-circle class="size-4" />
                                        {{ __('Verified') }}
                                    </span>
                                @else
                                    <span title="{{ __('Owner email not verified') }}"
                                        class="inline-flex items-center gap-1 text-xs font-medium text-amber-700 dark:text-amber-400">
                                        <flux:icon.clock class="size-4" />
                                        {{ __('Unverified') }}
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-3 font-medium tabular-nums text-slate-700 dark:text-slate-400">
                                {{ number_format($company->job_vacancies_count ?? 0) }}
                            </td>

                            <td class="px-5 py-3 text-right">
                                <div class="inline-flex items-center justify-end gap-2">
                                    @if ($isPending)
                                        @if ($ownerVerified)
                                            <form method="POST" action="{{ route('companies.approve', $company) }}">
                                                @csrf
                                                <button type="submit"
                                                    class="inline-flex items-center rounded-lg border border-emerald-200 bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700 transition hover:bg-emerald-100 dark:border-emerald-500/20 dark:bg-emerald-500/10 dark:text-emerald-400 dark:hover:bg-emerald-500/20">
                                                    {{ __('Approve') }}
                                                </button>
                                            </form>
                                        @else
                                            <button type="button" disabled
                                                title="{{ __('Owner email not verified') }}"
                                                class="inline-flex cursor-not-allowed items-center rounded-lg border border-slate-200 bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-400 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-500">
                                                {{ __('Approve') }}
                                            </button>
                                        @endif

                                        <button type="button"
                                            x-data
                                            x-on:click="$dispatch('open-confirm-modal', 'reject-company-{{ $company->id }}')"
                                            class="inline-flex items-center rounded-lg border border-red-200 bg-red-50 px-2.5 py-1 text-xs font-semibold text-red-700 transition hover:bg-red-100 dark:border-red-500/20 dark:bg-red-500/10 dark:text-red-400 dark:hover:bg-red-500/20">
                                            {{ __('Reject') }}
                                        </button>
                                    @endif

                                    <a href="{{ route('companies.show', $company) }}" wire:navigate
                                        class="inline-flex items-center rounded-lg border border-slate-200 bg-white px-2.5 py-1 text-xs font-medium text-slate-700 transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700">
                                        {{ __('View') }}
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </x-ui.table>
            @endif

            @if ($companies->hasPages())
                <x-slot:footer>
                    {{ $companies->links() }}
                </x-slot:footer>
            @endif
        </x-ui.card>
    </div>

    {{-- Reject Modals (FR-33: required reason textarea, solid red only inside modal) --}}
    @foreach ($companies as $company)
        @if ($company->registration_status === \Shagalni\Shared\Enums\RegistrationStatus::PendingApproval)
            <x-ui.confirm-modal
                name="reject-company-{{ $company->id }}"
                :title="__('Reject :name', ['name' => $company->name])"
                :message="__('Provide a clear explanation of what the company owner needs to fix (minimum 10 characters).')"
                :confirm-label="__('Reject registration')"
                :danger="true"
                :require-textarea="true"
                textarea-name="rejection_reason"
                :textarea-label="__('Rejection reason')"
                :textarea-placeholder="__('Explain what needs to be updated...')"
                :form-action="route('companies.reject', $company)"
            />
        @endif
    @endforeach
</x-jobs.layout>
