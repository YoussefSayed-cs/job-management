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
    $countValue = preg_match('/^[0-9,]+$/', (string) $value) ? (int) str_replace(',', '', (string) $value) : null;
    $baseClasses = 'app-surface group relative flex flex-col justify-between rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition-[transform,border-color,background-color] duration-200 hover:-translate-y-0.5 hover:border-indigo-200 motion-reduce:transform-none motion-reduce:transition-none dark:border-slate-800 dark:bg-slate-900 dark:hover:border-indigo-500/40';
    $interactiveClasses = $href ? 'hover:bg-slate-50/60 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 dark:hover:bg-slate-800/50' : '';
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

    <p @if ($countValue !== null)
        x-data="{ count: {{ $countValue }}, target: {{ $countValue }} }"
        x-init="if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) { count = 0; const start = performance.now(); const tick = (now) => { const progress = Math.min((now - start) / 600, 1); count = Math.round(target * (1 - Math.pow(1 - progress, 3))); if (progress < 1) requestAnimationFrame(tick); }; requestAnimationFrame(tick); }"
        x-text="count.toLocaleString()"
        aria-label="{{ $value }}"
    @endif
    @class([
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
