@props([
    'action' => null,
    'method' => 'GET',
    'resetUrl' => null,
])

<div {{ $attributes->merge(['class' => 'app-surface rounded-xl border border-slate-200 bg-white p-4 shadow-sm dark:border-slate-800 dark:bg-slate-900']) }}>
    <form @if ($action) action="{{ $action }}" @endif method="{{ strtoupper($method) === 'GET' ? 'GET' : 'POST' }}"
        class="flex flex-col gap-3 lg:flex-row lg:items-end lg:justify-between">
        @if (!in_array(strtoupper($method), ['GET', 'POST']))
            @method($method)
        @endif

        <div class="flex flex-1 flex-wrap items-end gap-3">
            {{ $slot }}
        </div>

        <div class="flex shrink-0 items-center gap-2">
            @if (isset($actions))
                {{ $actions }}
            @else
                <button type="submit"
                    class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-3.5 py-2 text-sm font-semibold text-white shadow-xs transition hover:bg-indigo-700 dark:bg-indigo-500 dark:hover:bg-indigo-600">
                    {{ __('Filter') }}
                </button>

                @if ($resetUrl)
                    <a href="{{ $resetUrl }}" wire:navigate
                        class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 shadow-xs transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700">
                        {{ __('Reset') }}
                    </a>
                @endif
            @endif
        </div>
    </form>
</div>
