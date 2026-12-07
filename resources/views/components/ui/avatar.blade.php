@props([
    'src' => null,
    'name' => '',
    'size' => 'md',
])

@php
    $initials = collect(preg_split('/\s+/', trim((string) $name)))
        ->filter()
        ->take(2)
        ->map(fn (string $part) => mb_strtoupper(mb_substr($part, 0, 1)))
        ->implode('');

    $sizeClasses = match ($size) {
        'sm' => 'size-7 text-xs',
        'lg' => 'size-11 text-sm',
        default => 'size-9 text-xs',
    };
@endphp

@if ($src)
    <img src="{{ $src }}" alt="{{ $name }}"
        {{ $attributes->merge(['class' => "shrink-0 rounded-full bg-white p-0.5 object-cover ring-1 ring-slate-200 dark:bg-slate-100 dark:ring-slate-700 {$sizeClasses}"]) }} />
@else
    <span aria-label="{{ $name }}"
        {{ $attributes->merge(['class' => "inline-flex shrink-0 items-center justify-center rounded-full bg-indigo-50 font-semibold text-indigo-700 ring-1 ring-indigo-200/80 dark:bg-indigo-500/10 dark:text-indigo-400 dark:ring-indigo-500/20 {$sizeClasses}"]) }}>
        {{ $initials ?: '?' }}
    </span>
@endif
