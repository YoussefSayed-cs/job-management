<x-jobs.layout title="Company Profile">
    <div class="space-y-6">
        <x-ui.page-header :title="__('Company Profile')" :description="__('Manage your public company information.')">
            <x-slot:badge><x-ui.badge type="company" :status="$company->registration_status" /></x-slot:badge>
            <x-slot:actions><a href="{{ route('my-company.change-requests.index') }}" class="inline-flex items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700">{{ __('Change request history') }}</a></x-slot:actions>
        </x-ui.page-header>

        <x-ui.toast />
        @if ($pendingChangeRequest)
            <div class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900 dark:border-amber-500/20 dark:bg-amber-500/10 dark:text-amber-200" role="status">
                <p class="font-semibold">{{ __('A company change request is awaiting admin approval.') }}</p>
                <dl class="mt-2 grid gap-2 sm:grid-cols-2">
                    @if ($pendingChangeRequest->new_name)<div><dt class="text-xs font-medium uppercase tracking-wide text-amber-700 dark:text-amber-400">{{ __('Requested name') }}</dt><dd>{{ $pendingChangeRequest->new_name }}</dd></div>@endif
                    @if ($pendingChangeRequest->new_industry)<div><dt class="text-xs font-medium uppercase tracking-wide text-amber-700 dark:text-amber-400">{{ __('Requested industry') }}</dt><dd>{{ $pendingChangeRequest->new_industry }}</dd></div>@endif
                </dl>
            </div>
        @endif

        <x-ui.card :title="__('Company details')" :description="__('Name and industry changes require admin approval.')">
            <div class="grid gap-4 sm:grid-cols-2">
                <div><p class="text-xs font-medium uppercase tracking-wide text-slate-500 dark:text-slate-400">{{ __('Company name') }}</p><p class="mt-1 flex items-center gap-2 text-sm font-medium text-slate-900 dark:text-white">{{ $company->name }} <flux:icon.lock-closed class="size-3.5 text-slate-400" /></p><p class="mt-1 text-xs text-slate-500 dark:text-slate-400">{{ __('Changes need admin approval') }}</p></div>
                <div><p class="text-xs font-medium uppercase tracking-wide text-slate-500 dark:text-slate-400">{{ __('Industry') }}</p><p class="mt-1 flex items-center gap-2 text-sm font-medium text-slate-900 dark:text-white">{{ $company->industry ?: __('Not provided') }} <flux:icon.lock-closed class="size-3.5 text-slate-400" /></p><p class="mt-1 text-xs text-slate-500 dark:text-slate-400">{{ __('Changes need admin approval') }}</p></div>
            </div>
        </x-ui.card>

        <x-ui.card :title="__('Editable profile')" :description="__('These updates are saved directly to your company profile.')">
            <form method="POST" action="{{ route('my-company.update') }}" enctype="multipart/form-data" class="space-y-5" x-data="{ preview: @js($company->logo ? asset('storage/'.$company->logo) : null), setPreview(event) { const file = event.target.files?.[0]; if (file) this.preview = URL.createObjectURL(file); } }">
                @csrf @method('PATCH')
                <div><label for="description" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-400">{{ __('Description') }}</label><textarea id="description" name="description" rows="5" maxlength="5000" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 dark:border-slate-700 dark:bg-slate-800 dark:text-white">{{ old('description', $company->description) }}</textarea>@error('description')<p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>@enderror</div>
                <div class="grid gap-5 sm:grid-cols-2">
                    <div><label for="location" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-400">{{ __('Location') }}</label><input id="location" name="location" required maxlength="255" value="{{ old('location', $company->location) }}" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 dark:border-slate-700 dark:bg-slate-800 dark:text-white">@error('location')<p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>@enderror</div>
                    <div><label for="website" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-400">{{ __('Website') }}</label><input id="website" name="website" type="url" maxlength="255" value="{{ old('website', $company->website) }}" placeholder="https://example.com" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 dark:border-slate-700 dark:bg-slate-800 dark:text-white">@error('website')<p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>@enderror</div>
                </div>
                <div><label for="logo" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-400">{{ __('Logo') }}</label><div class="flex flex-wrap items-center gap-4"><template x-if="preview"><img :src="preview" alt="{{ __('Company logo preview') }}" class="size-20 rounded-xl border border-slate-200 bg-white p-1 object-contain dark:border-slate-700 dark:bg-slate-100"></template><template x-if="!preview"><div class="flex size-20 items-center justify-center rounded-xl border border-dashed border-slate-300 text-slate-400 dark:border-slate-700"><flux:icon.photo class="size-6" /></div></template><div class="min-w-0 flex-1"><input id="logo" name="logo" type="file" accept=".jpg,.jpeg,.png,.webp" @change="setPreview" class="block w-full text-sm text-slate-700 file:mr-3 file:rounded-lg file:border-0 file:bg-slate-100 file:px-3 file:py-2 file:text-sm file:font-medium file:text-slate-700 dark:text-slate-400 dark:file:bg-slate-800 dark:file:text-slate-200"><p class="mt-1 text-xs text-slate-500 dark:text-slate-400">{{ __('JPG, JPEG, PNG or WEBP. Maximum size: 2 MB.') }}</p></div></div>@error('logo')<p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>@enderror</div>
                <div class="flex justify-end border-t border-slate-200 pt-4 dark:border-slate-800"><button type="submit" class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-3.5 py-2 text-sm font-semibold text-white hover:bg-indigo-700 dark:bg-indigo-500 dark:hover:bg-indigo-600">{{ __('Save changes') }}</button></div>
            </form>
        </x-ui.card>
    </div>
</x-jobs.layout>
