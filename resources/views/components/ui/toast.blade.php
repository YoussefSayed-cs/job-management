@props([
    'type' => null,
    'message' => null,
])

@php
    $resolvedType = $type;
    $resolvedMessage = $message;

    if ($resolvedMessage === null) {
        if (session('success')) {
            $resolvedType = 'success';
            $resolvedMessage = session('success');
        } elseif (session('status')) {
            $resolvedType = 'success';
            $resolvedMessage = session('status');
        } elseif (session('error')) {
            $resolvedType = 'error';
            $resolvedMessage = session('error');
        } elseif (session('warning')) {
            $resolvedType = 'warning';
            $resolvedMessage = session('warning');
        } elseif (session('info')) {
            $resolvedType = 'info';
            $resolvedMessage = session('info');
        }
    }

    $resolvedType ??= 'success';

    $toneClasses = match ($resolvedType) {
        'error', 'danger' => 'border-red-200 bg-red-50 text-red-800 dark:border-red-800/50 dark:bg-red-950/90 dark:text-red-200',
        'warning' => 'border-amber-200 bg-amber-50 text-amber-800 dark:border-amber-800/50 dark:bg-amber-950/90 dark:text-amber-200',
        'info' => 'border-sky-200 bg-sky-50 text-sky-800 dark:border-sky-800/50 dark:bg-sky-950/90 dark:text-sky-200',
        default => 'border-emerald-200 bg-emerald-50 text-emerald-800 dark:border-emerald-800/50 dark:bg-emerald-950/90 dark:text-emerald-200',
    };

    $iconName = match ($resolvedType) {
        'error', 'danger' => 'x-circle',
        'warning' => 'exclamation-triangle',
        'info' => 'information-circle',
        default => 'check-circle',
    };
@endphp

@if ($resolvedMessage)
    <div
        x-data="{ show: true }"
        x-init="setTimeout(() => show = false, 4000)"
        x-show="show"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 translate-y-1"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 translate-y-1"
        role="status"
        {{ $attributes->merge(['class' => 'mb-5 flex items-center justify-between gap-3 rounded-xl border px-4 py-3 text-sm font-medium shadow-sm ' . $toneClasses]) }}
    >
        <div class="flex items-center gap-2.5 min-w-0">
            <flux:icon :name="$iconName" class="size-5 shrink-0" />
            <span class="truncate sm:whitespace-normal">{{ $resolvedMessage }}</span>
        </div>

        <button type="button" x-on:click="show = false" aria-label="{{ __('Dismiss') }}"
            class="shrink-0 rounded-md p-1 opacity-70 transition hover:opacity-100">
            <flux:icon.x-mark class="size-4" />
        </button>
    </div>
@endif
