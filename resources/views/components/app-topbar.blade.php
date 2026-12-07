@props(['title' => null])

@php
    $user = auth()->user();
    $company = $user->company;
    $isAdmin = $user->role === \Shagalni\Shared\Enums\UserRole::Admin;
    $unreadCount = $user->unreadNotifications()->count();
    $roleLabel = \Illuminate\Support\Str::headline($user->role->value);
@endphp

<header class="app-topbar">
    <div class="mx-auto flex h-16 w-full max-w-screen-2xl items-center gap-3 px-4 sm:px-6 lg:px-8">

        {{-- Mobile (< lg) off-canvas drawer hamburger --}}
        <flux:sidebar.toggle class="lg:hidden" icon="bars-2" aria-label="{{ __('Toggle navigation') }}" />

        {{-- Mobile brand label --}}
        <span class="min-w-0 truncate text-base font-semibold text-slate-900 lg:hidden dark:text-white">
            {{ config('app.name', 'Shagalni') }}
        </span>

        <div class="ms-auto flex items-center gap-3">
            {{-- Role / Company badge --}}
            @if ($isAdmin)
                <span
                    class="hidden items-center gap-1.5 rounded-full border border-indigo-200 bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700 sm:inline-flex dark:border-indigo-800/40 dark:bg-indigo-950/40 dark:text-indigo-300">
                    <flux:icon.shield-check class="size-3.5" />
                    {{ __('Administrator') }}
                </span>
            @elseif ($company)
                <span
                    class="hidden max-w-56 items-center gap-1.5 rounded-full border border-slate-200 bg-slate-50 px-3 py-1 text-xs font-medium text-slate-700 sm:inline-flex dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200">
                    <flux:icon.building-office class="size-3.5 shrink-0" />
                    <span class="truncate">{{ $company->name }}</span>
                </span>
            @else
                <span
                    class="hidden items-center gap-1.5 rounded-full border border-slate-200 bg-slate-50 px-3 py-1 text-xs font-medium text-slate-700 sm:inline-flex dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200">
                    {{ $roleLabel }}
                </span>
            @endif

            {{-- Notification bell with unread badge --}}
            @if (\Illuminate\Support\Facades\Route::has('notifications.index'))
                <a href="{{ route('notifications.index') }}" wire:navigate
                    title="{{ __('Notifications') }}"
                    aria-label="{{ __('Notifications') }}"
                    class="relative inline-flex size-9 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-600 transition hover:bg-slate-50 hover:text-indigo-600 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-slate-700 dark:hover:text-indigo-400">
                    <flux:icon.bell class="size-4.5" />
                    @if ($unreadCount > 0)
                        <span
                            class="absolute -top-1 -right-1 inline-flex min-w-4.5 items-center justify-center rounded-full bg-indigo-600 px-1 py-0.5 text-[0.625rem] leading-none font-semibold text-white ring-2 ring-white dark:bg-indigo-500 dark:ring-slate-900">
                            {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                        </span>
                    @endif
                </a>
            @endif

            {{-- User menu --}}
            <flux:dropdown position="bottom" align="end">
                <button type="button"
                    aria-label="{{ __('User menu') }}"
                    class="inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-white p-1 pe-2.5 text-sm font-medium text-slate-700 transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700">
                    <x-ui.avatar :src="$user->profile_picture_url" :name="$user->full_name" size="sm" />
                    <span class="hidden max-w-32 truncate md:inline">{{ $user->full_name }}</span>
                    <flux:icon.chevron-down class="size-3.5 text-slate-400" />
                </button>

                <flux:menu class="app-menu min-w-56">
                    <div class="px-3 py-2">
                        <p class="truncate text-sm font-semibold text-slate-900 dark:text-white">{{ $user->full_name }}</p>
                        <p class="truncate text-xs text-slate-500 dark:text-slate-400">{{ $user->email }}</p>
                    </div>

                    <flux:menu.separator />

                    @if (\Illuminate\Support\Facades\Route::has('profile.edit'))
                        <flux:menu.item :href="route('profile.edit')" icon="user-circle" wire:navigate>
                            {{ __('Profile') }}
                        </flux:menu.item>
                    @endif

                    @if (\Illuminate\Support\Facades\Route::has('security.edit'))
                        <flux:menu.item :href="route('security.edit')" icon="shield-check" wire:navigate>
                            {{ __('Security') }}
                        </flux:menu.item>
                    @endif

                    @if (\Illuminate\Support\Facades\Route::has('appearance.edit'))
                        <flux:menu.item :href="route('appearance.edit')" icon="adjustments-horizontal" wire:navigate>
                            {{ __('Appearance') }}
                        </flux:menu.item>
                    @endif

                    <flux:menu.separator />

                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle" class="w-full cursor-pointer">
                            {{ __('Log out') }}
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
        </div>

    </div>
</header>
