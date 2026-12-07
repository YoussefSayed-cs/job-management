@props([
    'distribution' => [],
])

@php
    $total = array_sum($distribution);

    $statusMeta = [
        'pending' => [
            'label' => __('Pending'),
            'bar' => 'bg-slate-400 dark:bg-slate-500',
            'dot' => 'bg-slate-400',
        ],
        'under_review' => [
            'label' => __('Under Review'),
            'bar' => 'bg-sky-500 dark:bg-sky-400',
            'dot' => 'bg-sky-500',
        ],
        'shortlisted' => [
            'label' => __('Shortlisted'),
            'bar' => 'bg-indigo-500 dark:bg-indigo-400',
            'dot' => 'bg-indigo-500',
        ],
        'interview' => [
            'label' => __('Interview'),
            'bar' => 'bg-amber-500 dark:bg-amber-400',
            'dot' => 'bg-amber-500',
        ],
        'accepted' => [
            'label' => __('Accepted'),
            'bar' => 'bg-emerald-500 dark:bg-emerald-400',
            'dot' => 'bg-emerald-500',
        ],
        'rejected' => [
            'label' => __('Rejected'),
            'bar' => 'bg-red-500 dark:bg-red-400',
            'dot' => 'bg-red-500',
        ],
        'withdrawn' => [
            'label' => __('Withdrawn'),
            'bar' => 'bg-slate-400 dark:bg-slate-500',
            'dot' => 'bg-slate-400 dark:bg-slate-500',
        ],
    ];
@endphp

<div class="flex flex-col gap-4">
    @if ($total > 0)
        {{-- Horizontal stacked bar --}}
        <div class="flex h-3.5 w-full overflow-hidden rounded-full bg-slate-100 dark:bg-slate-800" role="progressbar" aria-valuenow="{{ $total }}" aria-valuemin="0" aria-valuemax="{{ $total }}">
            @foreach ($statusMeta as $key => $meta)
                @php
                    $count = $distribution[$key] ?? 0;
                    $pct = $total > 0 ? ($count / $total) * 100 : 0;
                @endphp
                @if ($count > 0)
                    <div
                        x-data="{ width: 0 }"
                        x-init="if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) width = {{ max($pct, 1.5) }}; else requestAnimationFrame(() => width = {{ max($pct, 1.5) }})"
                        x-bind:style="`width: ${width}%`"
                        class="{{ $meta['bar'] }} transition-[width] duration-600 motion-reduce:transition-none"
                        title="{{ $meta['label'] }}: {{ number_format($count) }} ({{ round($pct, 1) }}%)"
                    ></div>
                @endif
            @endforeach
        </div>

        {{-- Aligned legend columns (status, count, %) --}}
        <div class="grid grid-cols-[1fr_4.5rem_3.5rem] items-center gap-x-3 gap-y-2 text-xs">
            <span class="font-medium uppercase tracking-wide text-slate-400 dark:text-slate-500">{{ __('Status') }}</span>
            <span class="text-right font-medium uppercase tracking-wide text-slate-400 dark:text-slate-500">{{ __('Count') }}</span>
            <span class="text-right font-medium uppercase tracking-wide text-slate-400 dark:text-slate-500">{{ __('%') }}</span>

            @foreach ($statusMeta as $key => $meta)
                @php
                    $count = $distribution[$key] ?? 0;
                    $pct = $total > 0 ? round(($count / $total) * 100, 1) : 0;
                @endphp
                <div class="flex items-center gap-2 min-w-0">
                    <span class="size-2 shrink-0 rounded-full {{ $meta['dot'] }}"></span>
                    <span class="truncate text-slate-700 dark:text-slate-400">{{ $meta['label'] }}</span>
                </div>
                <span class="text-right font-medium tabular-nums text-slate-900 dark:text-white">{{ number_format($count) }}</span>
                <span class="text-right tabular-nums text-slate-500 dark:text-slate-400">{{ $pct }}%</span>
            @endforeach
        </div>
    @else
        <div class="flex h-3.5 w-full overflow-hidden rounded-full bg-slate-100 dark:bg-slate-800"></div>
        <p class="py-2 text-center text-xs text-slate-400 dark:text-slate-500">
            {{ __('No applications submitted yet.') }}
        </p>
    @endif
</div>
