<x-jobs.layout title="Company Change Requests">
    <div class="space-y-6">
        <x-ui.page-header
            :title="__('Company Change Requests')"
            :description="__('Request changes to your approved company name or industry. Changes take effect only after Admin approval.')"
        >
            <x-slot:actions>
                <a href="{{ route('my-company.show') }}" wire:navigate
                    class="inline-flex min-h-11 items-center justify-center rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700">
                    {{ __('Back to Company Profile') }}
                </a>
            </x-slot:actions>
        </x-ui.page-header>

        <x-ui.toast />

        @if ($errors->any())
            <x-ui.card role="alert" class="border-red-200 dark:border-red-500/20">
                <p class="font-semibold text-red-800 dark:text-red-400">{{ __('Please correct the following errors.') }}</p>
                <ul class="mt-2 list-inside list-disc space-y-1 text-sm text-slate-700 dark:text-slate-400">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </x-ui.card>
        @endif

        <x-ui.card :title="__('Current Approved Information')">
            <dl class="grid gap-4 sm:grid-cols-2">
                <div>
                    <dt class="text-sm text-slate-500 dark:text-slate-400">{{ __('Company Name') }}</dt>
                    <dd class="mt-1 font-medium text-slate-900 dark:text-slate-100">{{ $company->name }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-slate-500 dark:text-slate-400">{{ __('Industry') }}</dt>
                    <dd class="mt-1 font-medium text-slate-900 dark:text-slate-100">{{ $company->industry }}</dd>
                </div>
            </dl>
        </x-ui.card>

        <x-ui.card :title="__('Submit a Change Request')" :description="__('Fill in only the fields you want to change. Leave the other field empty.')">
            <form method="POST" action="{{ route('my-company.change-requests.store') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="new_name" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-400">
                        {{ __('New Company Name') }}
                    </label>
                    <input
                        type="text"
                        id="new_name"
                        name="new_name"
                        value="{{ old('new_name') }}"
                        maxlength="255"
                        placeholder="{{ __('Leave empty if you do not want to change the name') }}"
                        class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 dark:placeholder:text-slate-500"
                    >
                    @error('new_name')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="new_industry" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-400">
                        {{ __('New Industry') }}
                    </label>
                    <input
                        type="text"
                        id="new_industry"
                        name="new_industry"
                        value="{{ old('new_industry') }}"
                        maxlength="255"
                        placeholder="{{ __('Leave empty if you do not want to change the industry') }}"
                        class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 dark:placeholder:text-slate-500"
                    >
                    @error('new_industry')
                        <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end border-t border-slate-200 pt-5 dark:border-slate-800">
                    <button type="submit" class="inline-flex min-h-11 items-center justify-center rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2 dark:bg-indigo-500 dark:hover:bg-indigo-600 dark:focus-visible:ring-offset-slate-900">
                        {{ __('Submit for Review') }}
                    </button>
                </div>
            </form>
        </x-ui.card>

        <x-ui.card :title="__('Request History')" :padding="false">
            @if ($changeRequests->isEmpty())
                <div class="p-5">
                    <x-ui.empty-state icon="document-text" :title="__('No change requests yet')" :text="__('Your submitted company change requests will appear here.')" />
                </div>
            @else
                <x-ui.table :headers="[__('Requested Name'), __('Requested Industry'), __('Status'), __('Submitted'), __('Reviewed By') ]">
                    @foreach ($changeRequests as $changeRequest)
                        <tr>
                            <td class="px-5 py-3 font-medium text-slate-900 dark:text-slate-100">{{ $changeRequest->new_name ?: '—' }}</td>
                            <td class="px-5 py-3 text-slate-700 dark:text-slate-400">{{ $changeRequest->new_industry ?: '—' }}</td>
                            <td class="px-5 py-3">
                                <x-ui.badge type="company" :status="$changeRequest->status" />
                            </td>
                            <td class="px-5 py-3 whitespace-nowrap text-slate-600 dark:text-slate-400">{{ $changeRequest->created_at?->format('M d, Y') }}</td>
                            <td class="px-5 py-3 text-slate-600 dark:text-slate-400">{{ $changeRequest->reviewer?->full_name ?? '—' }}</td>
                        </tr>
                    @endforeach
                </x-ui.table>

                @if ($changeRequests->hasPages())
                    <div class="border-t border-slate-200 px-5 py-3.5 dark:border-slate-800">
                        {{ $changeRequests->links() }}
                    </div>
                @endif
            @endif
        </x-ui.card>
    </div>
</x-jobs.layout>
