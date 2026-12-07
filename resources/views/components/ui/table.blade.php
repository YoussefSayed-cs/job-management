@props([
    'headers' => [],
    'sticky' => true,
])

<div {{ $attributes->merge(['class' => 'app-surface overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900']) }}>
    <div class="overflow-x-auto">
        <table class="w-full border-collapse text-left text-sm">
            @if (!empty($headers))
                <thead @class([
                    'border-b border-slate-200 bg-slate-50/95 text-xs font-medium uppercase tracking-wide text-slate-500 dark:border-slate-800 dark:bg-slate-800/50 dark:text-slate-400',
                    'sticky top-0 z-10 backdrop-blur-xs' => $sticky,
                ])>
                    <tr>
                        @foreach ($headers as $header)
                            @php
                                $label = is_array($header) ? ($header['label'] ?? '') : $header;
                                $align = is_array($header) ? ($header['align'] ?? 'left') : 'left';
                            @endphp
                            <th scope="col" @class([
                                'px-5 py-3.5 whitespace-nowrap',
                                'text-right' => $align === 'right',
                            ])>
                                {{ $label }}
                            </th>
                        @endforeach
                    </tr>
                </thead>
            @endif

            <tbody class="divide-y divide-slate-100 text-slate-700 [&_tr]:h-14 [&_tr]:transition-colors [&_tr:hover]:bg-slate-50/80 dark:divide-slate-800 dark:text-slate-400 dark:[&_tr:hover]:bg-slate-800/50">
                {{ $slot }}
            </tbody>
        </table>
    </div>

    @if (isset($footer))
        <div class="border-t border-slate-200 px-5 py-3.5 dark:border-slate-800">
            {{ $footer }}
        </div>
    @endif
</div>
