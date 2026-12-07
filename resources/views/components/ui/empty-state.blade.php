@props([
    'icon' => 'inbox',
    'title',
    'text' => null,
])

<div {{ $attributes->merge(['class' => 'flex flex-col items-center justify-center rounded-xl border border-dashed border-slate-200 bg-slate-50/70 px-6 py-10 text-center dark:border-slate-800 dark:bg-slate-900/40']) }}>
    <div class="flex size-11 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-400 shadow-xs dark:border-slate-700 dark:bg-slate-800 dark:text-slate-500">
        <flux:icon :name="$icon" class="size-5" />
    </div>

    <h3 class="mt-3 text-base font-semibold text-slate-900 dark:text-white">
        {{ $title }}
    </h3>

    @if ($text)
        <p class="mt-1 max-w-sm text-sm text-slate-500 dark:text-slate-400">
            {{ $text }}
        </p>
    @endif

    @if (isset($action))
        <div class="mt-4">
            {{ $action }}
        </div>
    @endif
</div>
