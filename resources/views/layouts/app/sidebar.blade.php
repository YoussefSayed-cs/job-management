@props(['title' => null])

@php
    $user = auth()->user();
    $unreadNotifications = $user->unreadNotifications()->count();
    $company = $user->company;
    $isAdmin = $user->role === \Shagalni\Shared\Enums\UserRole::Admin;
    $isCompanyOwner = $user->role === \Shagalni\Shared\Enums\UserRole::CompanyOwner;

    $canUsers = \Illuminate\Support\Facades\Gate::allows('viewAny', \Shagalni\Shared\Models\User::class);
    $canCompanies = \Illuminate\Support\Facades\Gate::allows('viewAny', \Shagalni\Shared\Models\Company::class);
    $canChangeRequests = \Illuminate\Support\Facades\Gate::allows('viewAny', \Shagalni\Shared\Models\CompanyChangeRequest::class);
    $canJobs = \Illuminate\Support\Facades\Gate::allows('viewAny', \Shagalni\Shared\Models\JobVacancy::class);
    $canCategories = \Illuminate\Support\Facades\Gate::allows('viewAny', \Shagalni\Shared\Models\JobCategory::class);
    $canApplications = \Illuminate\Support\Facades\Gate::allows('viewAny', \Shagalni\Shared\Models\Application::class);
    $canMyCompany = $company !== null
        && \Illuminate\Support\Facades\Gate::allows('viewOwnProfile', $company);
    $canCompanyAnalytics = $company !== null
        && \Illuminate\Support\Facades\Gate::allows('viewAnalytics', $company);
    $canFailedAi = \Illuminate\Support\Facades\Gate::allows('viewFailed', \Shagalni\Shared\Models\AiAnalysis::class);

    $pendingCompaniesBadge = ($pendingCompanyRegistrationsCount ?? 0) > 0 ? $pendingCompanyRegistrationsCount : null;
    $pendingChangeRequestsBadge = ($pendingChangeRequestsCount ?? 0) > 0 ? $pendingChangeRequestsCount : null;
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    @include('partials.head')
    @livewireStyles
</head>

<body class="app-body min-h-screen bg-slate-50 text-slate-900 antialiased dark:bg-slate-950 dark:text-slate-100">

    {{-- ================= Sidebar (Desktop sticky + Mobile < lg off-canvas drawer with overlay) ================= --}}
    <flux:sidebar sticky collapsible class="app-sidebar">

        {{-- Branding + collapse / close button --}}
        <flux:sidebar.header class="px-1">
            @if (\Illuminate\Support\Facades\Route::has('dashboard'))
                <x-app-logo :sidebar="true" href="{{ route('dashboard') }}" wire:navigate />
            @else
                <x-app-logo :sidebar="true" />
            @endif

            <flux:sidebar.collapse
                class="in-data-flux-sidebar-on-desktop:not-in-data-flux-sidebar-collapsed-desktop:-me-2" />
        </flux:sidebar.header>

        {{-- Navigation --}}
        <flux:sidebar.nav class="app-nav py-3">

            {{-- Overview --}}
            <div class="app-nav-group">
                <div class="app-nav-heading in-data-flux-sidebar-collapsed-desktop:hidden">
                    {{ __('Overview') }}
                </div>

                @if (\Illuminate\Support\Facades\Route::has('dashboard'))
                    <flux:sidebar.item icon="home" :href="route('dashboard')" :current="request()->routeIs('dashboard')"
                        title="{{ __('Dashboard') }}" class="app-nav-item" wire:navigate>
                        {{ __('Dashboard') }}
                    </flux:sidebar.item>
                @endif

                @if (\Illuminate\Support\Facades\Route::has('notifications.index'))
                    <flux:sidebar.item icon="bell" :href="route('notifications.index')" :current="request()->routeIs('notifications.*')"
                        :badge="$unreadNotifications ?: null" title="{{ __('Notifications') }}" class="app-nav-item" wire:navigate>
                        {{ __('Notifications') }}
                    </flux:sidebar.item>
                @endif
            </div>

            @if ($isAdmin)
                {{-- Governance (Admin) --}}
                <div class="app-nav-group">
                    <div class="app-nav-divider hidden in-data-flux-sidebar-collapsed-desktop:block"></div>
                    <div class="app-nav-heading in-data-flux-sidebar-collapsed-desktop:hidden">
                        {{ __('Governance') }}
                    </div>

                    @if ($canUsers && \Illuminate\Support\Facades\Route::has('users.index'))
                        <flux:sidebar.item icon="users" :href="route('users.index')"
                            :current="request()->routeIs('users.*')" title="{{ __('Users') }}" class="app-nav-item" wire:navigate>
                            {{ __('Users') }}
                        </flux:sidebar.item>
                    @endif

                    @if ($canCompanies && \Illuminate\Support\Facades\Route::has('companies.index'))
                        <flux:sidebar.item icon="building-office-2" :href="route('companies.index')"
                            :current="request()->routeIs('companies.*') && !request()->routeIs('companies.analytics')"
                            :badge="$pendingCompaniesBadge" title="{{ __('Companies') }}" class="app-nav-item" wire:navigate>
                            {{ __('Companies') }}
                        </flux:sidebar.item>
                    @endif

                    @if ($canChangeRequests && \Illuminate\Support\Facades\Route::has('company-change-requests.index'))
                        <flux:sidebar.item icon="clipboard-document-check"
                            :href="route('company-change-requests.index')"
                            :current="request()->routeIs('company-change-requests.*')"
                            :badge="$pendingChangeRequestsBadge" title="{{ __('Change Requests') }}" class="app-nav-item"
                            wire:navigate>
                            {{ __('Change Requests') }}
                        </flux:sidebar.item>
                    @endif

                    @if ($canFailedAi && \Illuminate\Support\Facades\Route::has('ai-analyses.failed'))
                        <flux:sidebar.item icon="exclamation-triangle" :href="route('ai-analyses.failed')"
                            :current="request()->routeIs('ai-analyses.failed')" title="{{ __('Failed AI analyses') }}"
                            class="app-nav-item" wire:navigate>
                            {{ __('Failed AI analyses') }}
                        </flux:sidebar.item>
                    @endif
                </div>

                {{-- Recruitment Catalog (Admin) --}}
                <div class="app-nav-group">
                    <div class="app-nav-divider hidden in-data-flux-sidebar-collapsed-desktop:block"></div>
                    <div class="app-nav-heading in-data-flux-sidebar-collapsed-desktop:hidden">
                        {{ __('Recruitment Catalog') }}
                    </div>

                    @if ($canJobs && \Illuminate\Support\Facades\Route::has('jobs.index'))
                        <flux:sidebar.item icon="briefcase" :href="route('jobs.index')"
                            :current="request()->routeIs('jobs.*')" title="{{ __('All Jobs') }}" class="app-nav-item" wire:navigate>
                            {{ __('All Jobs') }}
                        </flux:sidebar.item>
                    @endif

                    @if ($canCategories && \Illuminate\Support\Facades\Route::has('categories.index'))
                        <flux:sidebar.item icon="squares-2x2" :href="route('categories.index')"
                            :current="request()->routeIs('categories.*')" title="{{ __('Job Categories') }}" class="app-nav-item" wire:navigate>
                            {{ __('Job Categories') }}
                        </flux:sidebar.item>
                    @endif
                </div>
            @endif

            @if ($isCompanyOwner)
                {{-- My Company (Company Owner) --}}
                @if ($canMyCompany || $canCompanyAnalytics)
                    <div class="app-nav-group">
                        <div class="app-nav-divider hidden in-data-flux-sidebar-collapsed-desktop:block"></div>
                        <div class="app-nav-heading in-data-flux-sidebar-collapsed-desktop:hidden">
                            {{ __('My Company') }}
                        </div>

                        @if ($canMyCompany && \Illuminate\Support\Facades\Route::has('my-company.show'))
                            <flux:sidebar.item icon="building-office" :href="route('my-company.show')"
                                :current="request()->routeIs('my-company.*')" title="{{ __('Company Profile') }}"
                                class="app-nav-item" wire:navigate>
                                {{ __('Company Profile') }}
                            </flux:sidebar.item>
                        @endif

                        @if ($canCompanyAnalytics && \Illuminate\Support\Facades\Route::has('companies.analytics'))
                            <flux:sidebar.item icon="chart-bar" :href="route('companies.analytics', $company)"
                                :current="request()->routeIs('companies.analytics')" title="{{ __('Analytics') }}"
                                class="app-nav-item" wire:navigate>
                                {{ __('Analytics') }}
                            </flux:sidebar.item>
                        @endif
                    </div>
                @endif

                {{-- Hiring (Company Owner) --}}
                <div class="app-nav-group">
                    <div class="app-nav-divider hidden in-data-flux-sidebar-collapsed-desktop:block"></div>
                    <div class="app-nav-heading in-data-flux-sidebar-collapsed-desktop:hidden">
                        {{ __('Hiring') }}
                    </div>

                    @if ($canJobs && \Illuminate\Support\Facades\Route::has('jobs.index'))
                        <flux:sidebar.item icon="briefcase" :href="route('jobs.index')"
                            :current="request()->routeIs('jobs.*')" title="{{ __('Jobs') }}" class="app-nav-item" wire:navigate>
                            {{ __('Jobs') }}
                        </flux:sidebar.item>
                    @endif

                    @if ($canApplications && \Illuminate\Support\Facades\Route::has('applications.index'))
                        <flux:sidebar.item icon="document-text" :href="route('applications.index')"
                            :current="request()->routeIs('applications.*')" title="{{ __('Applications') }}" class="app-nav-item" wire:navigate>
                            {{ __('Applications') }}
                        </flux:sidebar.item>
                    @endif
                </div>
            @endif

            {{-- Account (both roles) --}}
            <div class="app-nav-group">
                <div class="app-nav-divider hidden in-data-flux-sidebar-collapsed-desktop:block"></div>
                <div class="app-nav-heading in-data-flux-sidebar-collapsed-desktop:hidden">
                    {{ __('Account') }}
                </div>

                @if (\Illuminate\Support\Facades\Route::has('profile.edit'))
                    <flux:sidebar.item icon="user-circle" :href="route('profile.edit')"
                        :current="request()->routeIs('profile.edit')" title="{{ __('Profile') }}" class="app-nav-item" wire:navigate>
                        {{ __('Profile') }}
                    </flux:sidebar.item>
                @endif

                @if (\Illuminate\Support\Facades\Route::has('security.edit'))
                    <flux:sidebar.item icon="shield-check" :href="route('security.edit')"
                        :current="request()->routeIs('security.edit')" title="{{ __('Security') }}" class="app-nav-item" wire:navigate>
                        {{ __('Security') }}
                    </flux:sidebar.item>
                @endif

                @if (\Illuminate\Support\Facades\Route::has('appearance.edit'))
                    <flux:sidebar.item icon="adjustments-horizontal" :href="route('appearance.edit')"
                        :current="request()->routeIs('appearance.edit')" title="{{ __('Appearance') }}" class="app-nav-item" wire:navigate>
                        {{ __('Appearance') }}
                    </flux:sidebar.item>
                @endif
            </div>

        </flux:sidebar.nav>

        <flux:spacer />

        {{-- User menu (desktop + mobile drawer) --}}
        <div class="app-sidebar-footer">
            <x-desktop-user-menu />
        </div>

    </flux:sidebar>

    {{-- Page content (flux:main + topbar are provided by layouts/app.blade.php) --}}
    {{ $slot }}

    {{-- Toast Notifications --}}
    @persist('toast')
        <flux:toast.group>
            <flux:toast />
        </flux:toast.group>
    @endpersist

    @fluxScripts
    @livewireScripts
</body>

</html>
