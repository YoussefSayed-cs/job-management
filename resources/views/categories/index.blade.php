<x-jobs.layout title="Category Management">
    <div class="space-y-6">
        <x-ui.page-header
            :title="__('Category Management')"
            :description="__('Manage the job categories available across the platform.')"
        >
            <x-slot:meta>
                <span class="inline-flex items-center gap-1.5">
                    <flux:icon.squares-2x2 class="size-3.5" aria-hidden="true" />
                    {{ trans_choice(':count category|:count categories', $categories->total(), ['count' => number_format($categories->total())]) }}
                </span>
            </x-slot:meta>
            <x-slot:actions>
                <a href="{{ route('categories.create') }}"
                    class="inline-flex min-h-11 items-center justify-center gap-2 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-xs transition hover:bg-indigo-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2 dark:bg-indigo-500 dark:hover:bg-indigo-600 dark:focus-visible:ring-offset-slate-900">
                    <flux:icon.plus class="size-4" aria-hidden="true" />
                    {{ __('Add category') }}
                </a>
            </x-slot:actions>
        </x-ui.page-header>

        @if ($categories->isEmpty())
            <x-ui.card>
                <x-ui.empty-state
                    icon="squares-2x2"
                    :title="__('No categories yet')"
                    :text="__('Create a category to organize jobs across the platform.')"
                >
                    <x-slot:action>
                        <a href="{{ route('categories.create') }}"
                            class="inline-flex min-h-11 items-center justify-center gap-2 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-xs transition hover:bg-indigo-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2 dark:bg-indigo-500 dark:hover:bg-indigo-600 dark:focus-visible:ring-offset-slate-900">
                            <flux:icon.plus class="size-4" aria-hidden="true" />
                            {{ __('Add category') }}
                        </a>
                    </x-slot:action>
                </x-ui.empty-state>
            </x-ui.card>
        @else
            <x-ui.table :headers="[
                __('Category name'),
                __('Associated jobs'),
                __('Created at'),
                ['label' => __('Actions'), 'align' => 'right'],
            ]">
                @foreach ($categories as $category)
                    <tr>
                        <td class="px-5 py-3.5 font-semibold text-slate-900 dark:text-slate-100">
                            {{ $category->name }}
                        </td>
                        <td class="px-5 py-3.5">
                            <span class="inline-flex min-w-8 justify-center rounded-full bg-slate-100 px-2.5 py-1 text-xs font-semibold tabular-nums text-slate-700 dark:bg-slate-800 dark:text-slate-300">
                                {{ number_format($category->job_vacancies_count) }}
                            </span>
                        </td>
                        <td class="whitespace-nowrap px-5 py-3.5 text-slate-500 dark:text-slate-400">
                            {{ $category->created_at->format('M j, Y') }}
                        </td>
                        <td class="px-5 py-3.5">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('categories.edit', $category) }}"
                                    class="inline-flex min-h-10 items-center justify-center rounded-lg border border-slate-200 bg-white px-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700">
                                    {{ __('Edit') }}
                                </a>

                                @if ($category->job_vacancies_count === 0)
                                    <form method="POST" action="{{ route('categories.destroy', $category) }}"
                                        onsubmit="return confirm('Are you sure you want to delete this category?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="inline-flex min-h-10 items-center justify-center rounded-lg border border-red-200 bg-red-50 px-3 text-sm font-semibold text-red-700 transition hover:bg-red-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-500 dark:border-red-500/20 dark:bg-red-500/10 dark:text-red-400 dark:hover:bg-red-500/15">
                                            {{ __('Delete') }}
                                        </button>
                                    </form>
                                @else
                                    <span class="px-3 text-xs font-medium text-slate-400 dark:text-slate-500"
                                        title="{{ __('This category is currently used by jobs.') }}">
                                        {{ __('In use') }}
                                    </span>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach

                <x-slot:footer>
                    {{ $categories->links() }}
                </x-slot:footer>
            </x-ui.table>
        @endif
    </div>
</x-jobs.layout>
