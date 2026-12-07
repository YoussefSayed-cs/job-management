@props([
    'title',
    'description' => null,
    'breadcrumbs' => [],
])

<header {{ $attributes->merge(['class' => 'flex flex-col gap-3 border-b border-slate-200 pb-5 dark:border-slate-800']) }}>
    @if (!empty($breadcrumbs))
        <nav aria-label="{{ __('Breadcrumb') }}" class="flex flex-wrap items-center gap-1.5 text-xs font-medium text-slate-500 dark:text-slate-400">
            @foreach ($breadcrumbs as $crumb)
                @if (!$loop->first)
                    <flux:icon.chevron-right class="size-3.5 shrink-0 text-slate-400 dark:text-slate-600" />
                @endif

                @if (!empty($crumb['url']) && !$loop->last)
                    <a href="{{ $crumb['url'] }}" wire:navigate
                        class="transition-colors hover:text-indigo-600 dark:hover:text-indigo-400">
                        {{ $crumb['label'] }}
                    </a>
                @else
                    <span @if ($loop->last) aria-current="page" @endif class="text-slate-700 dark:text-slate-200">
                        {{ $crumb['label'] }}
                    </span>
                @endif
            @endforeach
        </nav>
    @endif

    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div class="min-w-0 flex-1">
            <div class="flex flex-wrap items-center gap-2.5">
                <h1 class="text-2xl font-semibold tracking-tight text-slate-900 dark:text-white">
                    {{ $title }}
                </h1>

                @if (isset($badge))
                    {{ $badge }}
                @endif
            </div>

            @if ($description)
                <p class="mt-1 max-w-3xl text-sm text-slate-500 dark:text-slate-400">
                    {{ $description }}
                </p>
            @endif

            @if (isset($meta))
                <div class="mt-1.5 flex flex-wrap items-center gap-x-2.5 gap-y-1 text-xs uppercase tracking-wide text-slate-500 dark:text-slate-400">
                    {{ $meta }}
                </div>
            @endif
        </div>

        @if (isset($actions))
            <div class="flex shrink-0 flex-wrap items-center gap-2.5">
                {{ $actions }}
            </div>
        @endif
    </div>
</header>
