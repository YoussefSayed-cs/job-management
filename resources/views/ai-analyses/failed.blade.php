<x-jobs.layout title="Failed AI analyses">
    <div class="space-y-6">
        <x-ui.page-header
            :title="__('Failed AI analyses')"
            :description="__('Retry analyses that failed. Scores and feedback are not shown to admins.')"
        />

        <x-ui.toast />

        @if ($analyses->isEmpty())
            <x-ui.card>
                <x-ui.empty-state
                    icon="sparkles"
                    :title="__('No failed analyses')"
                    :text="__('There are no AI analyses waiting for a retry.')"
                />
            </x-ui.card>
        @else
            <x-ui.table :headers="[
                __('Job'),
                __('Company'),
                __('Reason'),
                __('Attempts'),
                ['label' => __('Action'), 'align' => 'right'],
            ]">
                @foreach ($analyses as $analysis)
                    <tr>
                        <td class="max-w-56 px-5 py-3.5 font-medium text-slate-900 dark:text-slate-100">
                            <span class="line-clamp-2">{{ $analysis->application?->job_title ?? __('Unavailable') }}</span>
                        </td>
                        <td class="max-w-48 px-5 py-3.5 text-slate-700 dark:text-slate-300">
                            <span class="line-clamp-2">{{ $analysis->application?->company_name ?? __('Unavailable') }}</span>
                        </td>
                        <td class="max-w-md whitespace-normal px-5 py-3.5 text-slate-600 dark:text-slate-400">
                            {{ $analysis->failure_reason }}
                        </td>
                        <td class="px-5 py-3.5 tabular-nums text-slate-700 dark:text-slate-300">
                            {{ number_format($analysis->attempts) }}
                        </td>
                        <td class="px-5 py-3.5 text-right">
                            <form method="POST" action="{{ route('ai-analyses.retry', $analysis) }}">
                                @csrf
                                <button type="submit"
                                    class="inline-flex min-h-11 items-center justify-center gap-2 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-xs transition hover:bg-indigo-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2 dark:bg-indigo-500 dark:hover:bg-indigo-600 dark:focus-visible:ring-offset-slate-900">
                                    <flux:icon.arrow-path class="size-4" aria-hidden="true" />
                                    {{ __('Retry') }}
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach

                <x-slot:footer>
                    {{ $analyses->links() }}
                </x-slot:footer>
            </x-ui.table>
        @endif
    </div>
</x-jobs.layout>
