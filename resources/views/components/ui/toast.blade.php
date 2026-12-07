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
        'error', 'danger' => 'border-red-200 bg-red-50 text-red-800 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100',
        'warning' => 'border-amber-200 bg-amber-50 text-amber-800 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100',
        'info' => 'border-sky-200 bg-sky-50 text-sky-800 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100',
        default => 'border-emerald-200 bg-emerald-50 text-emerald-800 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100',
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
        x-transition:enter-start="opacity-0 translate-x-2 -translate-y-2 scale-95"
        x-transition:enter-end="opacity-100 translate-x-0 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-x-0 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 translate-x-2 -translate-y-2 scale-95"
        role="status"
        {{ $attributes->merge(['class' => 'app-motion-fade app-toast fixed right-4 top-20 z-50 mb-5 flex w-[calc(100%-2rem)] max-w-lg items-center justify-between gap-3 rounded-xl border px-4 py-3 text-sm font-medium shadow-sm ' . $toneClasses]) }}
    >
        <div class="flex items-center gap-2.5 min-w-0">
            <flux:icon :name="$iconName" class="size-5 shrink-0" />
            <span class="truncate sm:whitespace-normal">{{ $resolvedMessage }}</span>
        </div>

        <button type="button" x-on:click="show = false" aria-label="{{ __('Dismiss') }}"
            class="inline-flex min-h-11 min-w-11 shrink-0 items-center justify-center rounded-md p-1 opacity-70 transition hover:opacity-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2 dark:focus-visible:ring-offset-slate-800">
            <flux:icon.x-mark class="size-4" />
        </button>
    </div>
@endif
