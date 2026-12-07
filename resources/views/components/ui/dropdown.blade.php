@props([
    'align' => 'right',
])

<div
    x-data="{ open: false }"
    x-on:click.outside="open = false"
    x-on:keydown.escape.window="open = false"
    {{ $attributes->merge(['class' => 'relative inline-block text-left']) }}
>
    @if (isset($trigger))
        <div x-on:click="open = !open">
            {{ $trigger }}
        </div>
    @else
        <button
            type="button"
            x-on:click="open = !open"
            x-bind:aria-expanded="open"
            aria-haspopup="menu"
            aria-label="{{ __('Row actions') }}"
            class="inline-flex size-8 items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-500 transition hover:bg-slate-50 hover:text-slate-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-400 dark:hover:bg-slate-700 dark:hover:text-slate-200"
        >
            <flux:icon.ellipsis-horizontal class="size-4" />
        </button>
    @endif

    <div
        x-show="open"
        x-cloak
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        role="menu"
        @class([
            'app-motion-fade absolute z-30 min-w-44 rounded-xl border border-slate-200 bg-white p-1.5 text-sm shadow-lg dark:border-slate-700 dark:bg-slate-800',
            'right-0 origin-top-right' => $align === 'right',
            'left-0 origin-top-left' => $align === 'left',
        ])
    >
        {{ $slot }}
    </div>
</div>
