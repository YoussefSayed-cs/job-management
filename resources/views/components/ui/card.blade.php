@props([
    'title' => null,
    'description' => null,
    'padding' => true,
])

<section {{ $attributes->merge(['class' => 'app-surface overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm transition-[transform,border-color,background-color] duration-200 hover:-translate-y-0.5 hover:border-indigo-200 motion-reduce:transform-none motion-reduce:transition-none dark:border-slate-800 dark:bg-slate-900 dark:hover:border-indigo-500/40']) }}>
    @if (isset($header))
        <div class="border-b border-slate-200 px-5 py-4 dark:border-slate-800">
            {{ $header }}
        </div>
    @elseif ($title || $description || isset($actions))
        <div class="flex flex-col gap-2 border-b border-slate-200 px-5 py-4 sm:flex-row sm:items-center sm:justify-between dark:border-slate-800">
            <div class="min-w-0">
                @if ($title)
                    <h2 class="text-base font-semibold tracking-tight text-slate-900 dark:text-white">
                        {{ $title }}
                    </h2>
                @endif

                @if ($description)
                    <p class="mt-0.5 text-sm text-slate-500 dark:text-slate-400">
                        {{ $description }}
                    </p>
                @endif
            </div>

            @if (isset($actions))
                <div class="flex shrink-0 items-center gap-2">
                    {{ $actions }}
                </div>
            @endif
        </div>
    @endif

    <div @class(['p-5' => $padding])>
        {{ $slot }}
    </div>

    @if (isset($footer))
        <div class="border-t border-slate-200 bg-slate-50/70 px-5 py-3 text-sm text-slate-600 dark:border-slate-800 dark:bg-slate-950/30 dark:text-slate-400">
            {{ $footer }}
        </div>
    @endif
</section>
