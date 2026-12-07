@props([
    'type' => 'bar',
    'labels' => [],
    'values' => [],
    'label' => '',
    'colors' => [],
    'horizontal' => false,
    'height' => 'h-64',
])

@php
    $labels = array_values($labels);
    $values = array_values($values);
    $hasData = array_sum($values) > 0;
@endphp

@if ($hasData)
    <div
        x-data="{ ready: false }"
        x-init="$nextTick(() => ready = $refs.chart.dataset.chartReady === 'true')"
        x-on:chart:ready="ready = true"
        class="relative {{ $height }}"
    >
        <canvas role="img" aria-label="{{ $label }}"
            x-ref="chart"
            x-bind:class="ready ? 'opacity-100' : 'opacity-0'"
            class="transition-opacity duration-150"
            data-chart="{{ json_encode(compact('type', 'labels', 'values', 'label', 'colors', 'horizontal')) }}"></canvas>
        <div x-show="!ready" aria-hidden="true" class="absolute inset-0 grid grid-cols-6 items-end gap-3 rounded-lg border border-slate-100 bg-white px-5 pb-8 pt-5 dark:border-slate-800 dark:bg-slate-900">
            <span class="h-1/3 animate-pulse rounded-t bg-slate-200 dark:bg-slate-800 motion-reduce:animate-none"></span>
            <span class="h-2/3 animate-pulse rounded-t bg-slate-200 dark:bg-slate-800 motion-reduce:animate-none"></span>
            <span class="h-1/2 animate-pulse rounded-t bg-slate-200 dark:bg-slate-800 motion-reduce:animate-none"></span>
            <span class="h-3/4 animate-pulse rounded-t bg-slate-200 dark:bg-slate-800 motion-reduce:animate-none"></span>
            <span class="h-2/5 animate-pulse rounded-t bg-slate-200 dark:bg-slate-800 motion-reduce:animate-none"></span>
            <span class="h-4/5 animate-pulse rounded-t bg-slate-200 dark:bg-slate-800 motion-reduce:animate-none"></span>
        </div>
    </div>
@else
    <div
        class="flex {{ $height }} items-center justify-center rounded-xl border border-dashed border-slate-200 text-sm text-slate-500 dark:border-slate-800 dark:text-slate-400">
        {{ __('No data yet') }}
    </div>
@endif
