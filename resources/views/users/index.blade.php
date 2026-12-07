<x-jobs.layout :title="$isCompanyOwner ? __('Applicants') : __('User Management')">
    @php
        $currentRole = $filters['role'] ?? '';
        $currentStatus = $filters['status'] ?? '';
        $currentSearch = $filters['search'] ?? '';

        $roleTabs = [
            '' => __('All'),
            \Shagalni\Shared\Enums\UserRole::JobSeeker->value => __('Job Seekers'),
            \Shagalni\Shared\Enums\UserRole::CompanyOwner->value => __('Company Owners'),
        ];

        $statusChips = [
            '' => __('All statuses'),
            \Shagalni\Shared\Enums\AccountStatus::Active->value => __('Active'),
            \Shagalni\Shared\Enums\AccountStatus::Suspended->value => __('Suspended'),
            \Shagalni\Shared\Enums\AccountStatus::Deactivated->value => __('Deactivated'),
        ];
    @endphp

    <div class="flex flex-col gap-6">
        <x-ui.page-header
            :title="$isCompanyOwner ? __('Applicants') : __('User Management')"
            :description="$isCompanyOwner ? __('Job seekers who applied to your company.') : __('Manage company owners and job seekers across the platform.')"
        >
            <x-slot:actions>
                @can('create', \Shagalni\Shared\Models\User::class)
                    <a href="{{ route('company-owners.create') }}" wire:navigate
                        class="inline-flex items-center gap-1.5 rounded-lg bg-indigo-600 px-3.5 py-2 text-sm font-semibold text-white shadow-xs transition hover:bg-indigo-700 dark:bg-indigo-500 dark:hover:bg-indigo-600">
                        <flux:icon.plus class="size-4" />
                        {{ __('Invite Company Owner') }}
                    </a>
                @endcan
            </x-slot:actions>
        </x-ui.page-header>

        {{-- Role Tabs + Search + Status Filter Chips --}}
        <div class="flex flex-col gap-4">
            @unless ($isCompanyOwner)
                <nav aria-label="{{ __('User roles') }}" class="flex flex-wrap items-center gap-1 border-b border-slate-200 dark:border-slate-800">
                    @foreach ($roleTabs as $roleValue => $roleLabel)
                        @php
                            $isTabActive = $currentRole === $roleValue;
                            $tabUrl = route('users.index', array_filter([
                                'role' => $roleValue ?: null,
                                'status' => $currentStatus ?: null,
                                'search' => $currentSearch ?: null,
                            ]));
                        @endphp
                        <a href="{{ $tabUrl }}" wire:navigate
                            @class([
                                'relative px-4 py-2.5 text-sm font-medium transition-colors',
                                'text-indigo-600 dark:text-indigo-400' => $isTabActive,
                                'text-slate-600 hover:text-slate-900 dark:text-slate-400 dark:hover:text-slate-200' => !$isTabActive,
                            ])>
                            {{ $roleLabel }}
                            @if ($isTabActive)
                                <span aria-hidden="true" class="absolute inset-x-0 bottom-0 h-0.5 bg-indigo-600 dark:bg-indigo-400"></span>
                            @endif
                        </a>
                    @endforeach
                </nav>
            @endunless

            <x-ui.filter-bar
                :action="route('users.index')"
                :reset-url="$currentSearch || $currentStatus || $currentRole ? route('users.index') : null"
            >
                @if ($currentRole && !$isCompanyOwner)
                    <input type="hidden" name="role" value="{{ $currentRole }}">
                @endif
                @if ($currentStatus)
                    <input type="hidden" name="status" value="{{ $currentStatus }}">
                @endif

                <div class="min-w-60 flex-1">
                    <label for="search" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500 dark:text-slate-400">
                        {{ __('Search') }}
                    </label>
                    <input id="search" type="text" name="search" value="{{ $currentSearch }}"
                        placeholder="{{ __('Search by name or email...') }}"
                        class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-hidden dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100">
                </div>

                <div class="flex flex-col gap-1.5">
                    <span class="text-xs font-medium uppercase tracking-wide text-slate-500 dark:text-slate-400">
                        {{ __('Status') }}
                    </span>
                    <div class="flex flex-wrap items-center gap-1.5">
                        @foreach ($statusChips as $statusValue => $statusLabel)
                            @php
                                $isChipActive = $currentStatus === $statusValue;
                                $chipUrl = route('users.index', array_filter([
                                    'role' => !$isCompanyOwner && $currentRole ? $currentRole : null,
                                    'status' => $statusValue ?: null,
                                    'search' => $currentSearch ?: null,
                                ]));
                            @endphp
                            <a href="{{ $chipUrl }}" wire:navigate
                                @class([
                                    'inline-flex items-center rounded-full border px-3 py-1 text-xs font-medium transition-colors',
                                    'border-indigo-200 bg-indigo-50 text-indigo-700 dark:border-indigo-800/50 dark:bg-indigo-950/50 dark:text-indigo-300' => $isChipActive,
                                    'border-slate-200 bg-white text-slate-600 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-slate-700' => !$isChipActive,
                                ])>
                                {{ $statusLabel }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </x-ui.filter-bar>
        </div>

        {{-- Users Table --}}
        <x-ui.card
            :title="$isCompanyOwner ? __('Applicants') : __('Users')"
            :description="__(':count users found', ['count' => number_format($users->total())])"
            :padding="false"
        >
            @if ($users->isEmpty())
                <div class="p-5">
                    <x-ui.empty-state
                        icon="users"
                        :title="__('No users found')"
                        :text="__('Try adjusting your search or status filter criteria.')"
                    >
                        @if ($currentSearch || $currentStatus || $currentRole)
                            <x-slot:action>
                                <a href="{{ route('users.index') }}" wire:navigate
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
                        __('User'),
                        $isCompanyOwner ? __('Applications') : __('Role'),
                        __('Status'),
                        __('Verified'),
                        __('Joined'),
                        ['label' => __('Actions'), 'align' => 'right'],
                    ]"
                    class="rounded-none border-0 shadow-none"
                >
                    @foreach ($users as $user)
                        @php
                            $isActive = $user->status === \Shagalni\Shared\Enums\AccountStatus::Active;
                            $isSuspended = $user->status === \Shagalni\Shared\Enums\AccountStatus::Suspended;
                            $isDeactivated = $user->status === \Shagalni\Shared\Enums\AccountStatus::Deactivated;
                            $isOwner = $user->role === \Shagalni\Shared\Enums\UserRole::CompanyOwner;
                        @endphp
                        <tr>
                            <td class="px-5 py-3">
                                <div class="flex items-center gap-3">
                                    <x-ui.avatar :src="$user->profile_picture_url" :name="$user->full_name" size="sm" />
                                    <div class="min-w-0">
                                        <a href="{{ route('users.show', $user) }}" wire:navigate
                                            class="block truncate font-medium text-slate-900 transition hover:text-indigo-600 dark:text-white dark:hover:text-indigo-400">
                                            {{ $user->full_name }}
                                        </a>
                                        <p class="truncate text-xs text-slate-500 dark:text-slate-400">
                                            {{ $user->email }}
                                        </p>
                                    </div>
                                </div>
                            </td>

                            <td class="px-5 py-3">
                                @if ($isCompanyOwner)
                                    <span class="font-medium tabular-nums text-slate-700 dark:text-slate-300">
                                        {{ $user->company_applications_count }}
                                    </span>
                                @else
                                    <span @class([
                                        'inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-medium whitespace-nowrap',
                                        'border-indigo-200 bg-indigo-50 text-indigo-700 dark:border-indigo-800/50 dark:bg-indigo-950/40 dark:text-indigo-300' => $isOwner,
                                        'border-slate-200 bg-slate-100 text-slate-700 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300' => !$isOwner,
                                    ])>
                                        {{ $isOwner ? __('Company Owner') : __('Job Seeker') }}
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-3">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <x-ui.badge type="account" :status="$user->status" />
                                    @if ($user->deletion_requested_at)
                                        <x-ui.badge type="account" status="deletion_pending" />
                                    @endif
                                </div>
                            </td>

                            <td class="px-5 py-3">
                                @if ($user->email_verified_at)
                                    <span title="{{ __('Email verified on :date', ['date' => $user->email_verified_at->format('M j, Y')]) }}"
                                        class="inline-flex items-center gap-1 text-emerald-600 dark:text-emerald-400">
                                        <flux:icon.check-circle class="size-4.5" />
                                        <span class="sr-only">{{ __('Verified') }}</span>
                                    </span>
                                @else
                                    <span title="{{ __('Email not verified') }}"
                                        class="inline-flex items-center gap-1 text-slate-400 dark:text-slate-500">
                                        <flux:icon.clock class="size-4.5" />
                                        <span class="sr-only">{{ __('Not verified') }}</span>
                                    </span>
                                @endif
                            </td>

                            <td class="px-5 py-3 whitespace-nowrap text-slate-500 dark:text-slate-400">
                                {{ $user->created_at->format('M j, Y') }}
                            </td>

                            <td class="px-5 py-3 text-right">
                                <x-ui.dropdown>
                                    <a href="{{ route('users.show', $user) }}" wire:navigate role="menuitem"
                                        class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left text-sm text-slate-700 transition hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-slate-800">
                                        <flux:icon.eye class="size-4 text-slate-400" />
                                        {{ __('View details') }}
                                    </a>

                                    @if (!$isCompanyOwner)
                                        @canany(['suspend', 'deactivate', 'reactivate'], $user)
                                            <div class="my-1 border-t border-slate-100 dark:border-slate-800"></div>

                                            @if ($isActive || $isDeactivated)
                                                <button type="button" role="menuitem"
                                                    x-on:click="open = false; $dispatch('open-confirm-modal', 'suspend-user-{{ $user->id }}')"
                                                    class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left text-sm text-red-700 transition hover:bg-red-50 dark:text-red-400 dark:hover:bg-red-950/40">
                                                    <flux:icon.no-symbol class="size-4" />
                                                    {{ __('Suspend') }}
                                                </button>
                                            @endif

                                            @if ($isActive)
                                                <button type="button" role="menuitem"
                                                    x-on:click="open = false; $dispatch('open-confirm-modal', 'deactivate-user-{{ $user->id }}')"
                                                    class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left text-sm text-slate-700 transition hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800">
                                                    <flux:icon.pause-circle class="size-4 text-slate-400" />
                                                    {{ __('Deactivate') }}
                                                </button>
                                            @endif

                                            @if ($isSuspended || $isDeactivated)
                                                <form method="POST" action="{{ route('users.reactivate', $user) }}">
                                                    @csrf
                                                    <button type="submit" role="menuitem"
                                                        class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-left text-sm text-emerald-700 transition hover:bg-emerald-50 dark:text-emerald-400 dark:hover:bg-emerald-950/40">
                                                        <flux:icon.check-circle class="size-4" />
                                                        {{ __('Reactivate') }}
                                                    </button>
                                                </form>
                                            @endif
                                        @endcanany
                                    @endif
                                </x-ui.dropdown>
                            </td>
                        </tr>
                    @endforeach
                </x-ui.table>
            @endif

            @if ($users->hasPages())
                <x-slot:footer>
                    {{ $users->links() }}
                </x-slot:footer>
            @endif
        </x-ui.card>
    </div>

    {{-- Confirmation modals for Suspend / Deactivate --}}
    @unless ($isCompanyOwner)
        @foreach ($users as $user)
            @canany(['suspend', 'deactivate'], $user)
                @if ($user->status === \Shagalni\Shared\Enums\AccountStatus::Active || $user->status === \Shagalni\Shared\Enums\AccountStatus::Deactivated)
                    <x-ui.confirm-modal
                        name="suspend-user-{{ $user->id }}"
                        :title="__('Suspend :name', ['name' => $user->full_name])"
                        :message="__('The user will be unable to sign in until reactivated.')"
                        :confirm-label="__('Suspend account')"
                        :danger="true"
                        :form-action="route('users.suspend', $user)"
                    />
                @endif

                @if ($user->status === \Shagalni\Shared\Enums\AccountStatus::Active)
                    <x-ui.confirm-modal
                        name="deactivate-user-{{ $user->id }}"
                        :title="__('Deactivate :name', ['name' => $user->full_name])"
                        :message="__('The account will be deactivated. The user can request reactivation later.')"
                        :confirm-label="__('Deactivate account')"
                        :form-action="route('users.deactivate', $user)"
                    />
                @endif
            @endcanany
        @endforeach
    @endunless
</x-jobs.layout>
