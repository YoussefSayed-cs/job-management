@props([
    'label',
    'value',
    'delta' => null,
    'icon' => null,
    'href' => null,
    'accent' => false,
])

@php
    $tag = $href ? 'a' : 'article';
    $baseClasses = 'group relative flex flex-col justify-between rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition-colors dark:border-slate-800 dark:bg-slate-900';
    $interactiveClasses = $href ? 'hover:border-indigo-300 hover:bg-slate-50/60 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 dark:hover:border-indigo-800 dark:hover:bg-slate-800/50' : '';
@endphp

<{{ $tag }}
    @if ($href) href="{{ $href }}" wire:navigate @endif
    {{ $attributes->merge(['class' => trim($baseClasses . ' ' . $interactiveClasses)]) }}
>
    <div class="flex items-start justify-between gap-3">
        <span class="text-xs font-medium uppercase tracking-wide text-slate-500 dark:text-slate-400">
            {{ $label }}
        </span>

        @if ($icon)
            <span class="inline-flex size-8 shrink-0 items-center justify-center rounded-lg border border-slate-200 bg-slate-50 text-slate-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-400">
                <flux:icon :name="$icon" class="size-4" />
            </span>
        @endif
    </div>

    <p @class([
        'mt-3 text-2xl font-semibold tracking-tight tabular-nums',
        'text-indigo-600 dark:text-indigo-400' => $accent,
        'text-slate-900 dark:text-white' => !$accent,
    ])>
        {{ $value }}
    </p>

    @if ($delta)
        <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">
            {{ $delta }}
        </p>
    @endif
</{{ $tag }}>
