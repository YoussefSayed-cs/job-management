@csrf

<div>
    <label for="name" class="mb-2 block text-sm font-medium text-slate-700 dark:text-slate-300">
        {{ __('Category name') }} <span class="text-red-600 dark:text-red-400">*</span>
    </label>

    <input id="name" name="name" type="text" value="{{ old('name', $category?->name) }}" required maxlength="255"
        placeholder="{{ __('e.g. Software Engineering') }}"
        aria-invalid="@error('name') true @else false @enderror"
        @error('name') aria-describedby="name-error" @enderror
        class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-100 dark:placeholder:text-slate-500">

    @error('name')
        <p id="name-error" class="mt-1.5 text-sm text-red-700 dark:text-red-400">{{ $message }}</p>
    @enderror
</div>

<div class="flex items-center gap-3">
    <button type="submit"
        class="inline-flex min-h-11 items-center justify-center gap-2 rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-indigo-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2 dark:bg-indigo-500 dark:hover:bg-indigo-600 dark:focus-visible:ring-offset-slate-900">
        {{ $submitLabel }}
    </button>

    <a href="{{ route('categories.index') }}"
        class="inline-flex min-h-11 items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-slate-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700 dark:focus-visible:ring-offset-slate-900">
        {{ __('Cancel') }}
    </a>
</div>
