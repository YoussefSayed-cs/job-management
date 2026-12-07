@php
    $input = 'w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 dark:placeholder:text-slate-500';

    $ownerFields = [
        ['full_name', 'Full name', 'text'],
        ['email', 'Email', 'email'],
        ['phone', 'Phone', 'text'],
    ];

    $companyFields = [
        ['company_name', 'Company name', 'text'],
        ['industry', 'Industry', 'text'],
        ['location', 'Location', 'text'],
        ['website', 'Website (optional)', 'url'],
    ];
@endphp

<x-jobs.layout title="Invite Company Owner">
    <div class="space-y-6">
        <x-ui.page-header
            :title="__('Invite company owner')"
            :description="__('Creates the owner and an approved company. The owner receives an email link (valid for 48 hours) to set a password.')"
            :breadcrumbs="[['label' => __('Users'), 'url' => route('users.index')], ['label' => __('Invite owner')]]"
        >
            <x-slot:actions>
                <a href="{{ route('users.index') }}"
                    class="inline-flex min-h-11 items-center justify-center gap-2 rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 shadow-xs transition hover:bg-slate-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700 dark:focus-visible:ring-offset-slate-900">
                    <flux:icon.arrow-left class="size-4" aria-hidden="true" />
                    {{ __('Back to users') }}
                </a>
            </x-slot:actions>
        </x-ui.page-header>

        @if ($errors->any())
            <div role="alert" class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800 dark:border-red-500/20 dark:bg-red-500/10 dark:text-red-200">
                <p class="font-semibold">{{ __('Please correct the highlighted fields.') }}</p>
            </div>
        @endif

        <form method="POST" action="{{ route('company-owners.store') }}" class="space-y-6">
            @csrf

            <x-ui.card :title="__('Owner account')" :description="__('Add the contact details the owner will use to sign in.')">
                <div class="grid gap-4 md:grid-cols-2">
                    @foreach ($ownerFields as [$name, $label, $type])
                        <div>
                            <label for="{{ $name }}" class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">{{ __($label) }} <span class="text-red-600 dark:text-red-400">*</span></label>
                            <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}"
                                value="{{ old($name) }}" required aria-invalid="@error($name) true @else false @enderror"
                                @error($name) aria-describedby="{{ $name }}-error" @enderror class="{{ $input }}">
                            @error($name)
                                <p id="{{ $name }}-error" class="mt-1.5 text-sm text-red-700 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                    @endforeach
                </div>
            </x-ui.card>

            <x-ui.card :title="__('Company')" :description="__('Set up the company profile associated with this owner.')">
                <div class="grid gap-4 md:grid-cols-2">
                    @foreach ($companyFields as [$name, $label, $type])
                        <div>
                            <label for="{{ $name }}" class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">{{ __($label) }} @if ($name !== 'website')<span class="text-red-600 dark:text-red-400">*</span>@endif</label>
                            <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}"
                                value="{{ old($name) }}" @required($name !== 'website')
                                aria-invalid="@error($name) true @else false @enderror"
                                @error($name) aria-describedby="{{ $name }}-error" @enderror class="{{ $input }}">
                            @error($name)
                                <p id="{{ $name }}-error" class="mt-1.5 text-sm text-red-700 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                    @endforeach

                    <div class="md:col-span-2">
                        <label for="description" class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">{{ __('Description (optional)') }}</label>
                        <textarea id="description" name="description" rows="4" aria-invalid="@error('description') true @else false @enderror"
                            @error('description') aria-describedby="description-error" @enderror class="{{ $input }}">{{ old('description') }}</textarea>
                        @error('description')
                            <p id="description-error" class="mt-1.5 text-sm text-red-700 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </x-ui.card>

            <button type="submit"
                class="inline-flex min-h-11 items-center justify-center gap-2 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-xs transition hover:bg-indigo-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2 dark:bg-indigo-500 dark:hover:bg-indigo-600 dark:focus-visible:ring-offset-slate-900">
                <flux:icon.paper-airplane class="size-4" aria-hidden="true" />
                {{ __('Create and send invitation') }}
            </button>
        </form>
    </div>
</x-jobs.layout>
