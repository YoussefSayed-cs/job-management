<x-jobs.layout title="Jobs">
    @php
        $owner = auth()->user()->role === \Shagalni\Shared\Enums\UserRole::CompanyOwner;
        $jobHeaders = $owner
            ? [__('Title'), __('Category'), __('Employment'), __('Applicants'), __('Status'), __('Deadline'), ['label' => __('Actions'), 'align' => 'right']]
            : [__('Title'), __('Company'), __('Category'), __('Employment'), __('Applicants'), __('Status'), __('Deadline')];
    @endphp
    <div class="space-y-6">
        <x-ui.page-header :title="$owner ? __('My jobs') : __('Jobs')" :description="$owner ? __('Manage your company’s open roles and hiring lifecycle.') : __('Browse and manage job vacancies.')">
            <x-slot:actions>@can('create', \Shagalni\Shared\Models\JobVacancy::class)<a href="{{ route('jobs.create') }}" class="inline-flex items-center gap-1.5 rounded-lg bg-indigo-600 px-3.5 py-2 text-sm font-semibold text-white hover:bg-indigo-700 dark:bg-indigo-500 dark:hover:bg-indigo-600"><flux:icon.plus class="size-4" />{{ __('Post a job') }}</a>@endcan</x-slot:actions>
        </x-ui.page-header>
        <x-ui.toast />

        @if ($owner)
            <nav class="flex gap-2 overflow-x-auto pb-1" aria-label="{{ __('Job status filters') }}">
                @foreach (['active' => __('Active'), 'closed' => __('Closed'), 'archived' => __('Archived')] as $status => $label)
                    <a href="{{ route('jobs.index', array_merge(request()->except('page'), ['status' => $status])) }}" @class(['inline-flex shrink-0 items-center gap-2 rounded-lg border px-3.5 py-2 text-sm font-medium', 'border-indigo-200 bg-indigo-50 text-indigo-700 dark:border-indigo-800 dark:bg-indigo-950/40 dark:text-indigo-300' => ($filters['status'] ?? 'active') === $status, 'border-slate-200 bg-white text-slate-600 hover:bg-slate-50 dark:border-slate-800 dark:bg-slate-900 dark:text-slate-300 dark:hover:bg-slate-800' => ($filters['status'] ?? 'active') !== $status])>{{ $label }}<span class="rounded-full bg-white/70 px-2 py-0.5 text-xs dark:bg-slate-950/40">{{ $statusCounts[$status] ?? 0 }}</span></a>
                @endforeach
            </nav>
        @endif

        <x-ui.filter-bar :action="route('jobs.index')" :reset-url="route('jobs.index')">
            <div class="w-full sm:max-w-xs"><label for="search" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500 dark:text-slate-400">{{ __('Search') }}</label><input id="search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="{{ __('Title or location') }}" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 dark:border-slate-700 dark:bg-slate-800 dark:text-white"></div>
            <input type="hidden" name="status" value="{{ $filters['status'] ?? '' }}">
            @if (!$owner)<div><label for="job_category_id" class="mb-1.5 block text-xs font-medium uppercase tracking-wide text-slate-500 dark:text-slate-400">{{ __('Category') }}</label><select id="job_category_id" name="job_category_id" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm dark:border-slate-700 dark:bg-slate-800"> <option value="">{{ __('All categories') }}</option>@foreach ($categories as $category)<option value="{{ $category->id }}" @selected(($filters['job_category_id'] ?? '') === $category->id)>{{ $category->name }}</option>@endforeach</select></div>@endif
        </x-ui.filter-bar>

        @if ($jobs->isEmpty())
            <x-ui.empty-state icon="briefcase" :title="__('No jobs found')" :text="__('Try another status or search, or post a job to get started.')"><x-slot:action>@can('create', \Shagalni\Shared\Models\JobVacancy::class)<a href="{{ route('jobs.create') }}" class="inline-flex rounded-lg bg-indigo-600 px-3.5 py-2 text-sm font-semibold text-white dark:bg-indigo-500">{{ __('Post a job') }}</a>@endcan</x-slot:action></x-ui.empty-state>
        @else
            <x-ui.table :headers="$jobHeaders">
                @foreach ($jobs as $job)
                    <tr>
                        <td class="px-5 py-3"><a href="{{ route('jobs.show', $job) }}" class="font-medium text-slate-900 hover:text-indigo-600 dark:text-white dark:hover:text-indigo-400">{{ $job->title }}</a><p class="text-xs text-slate-500 dark:text-slate-400">{{ $job->location }}</p>@if ($job->status->value === 'archived' && $job->archived_at)<p class="mt-1 text-xs text-slate-500 dark:text-slate-400">{{ __('Restorable for :days more days', ['days' => max(0, 30 - $job->archived_at->diffInDays(now()))]) }}</p>@endif</td>
                        @if (!$owner)<td class="px-5 py-3">{{ $job->company?->name ?? '—' }}</td>@endif
                        <td class="px-5 py-3">{{ $job->category?->name ?? '—' }}</td>
                        <td class="px-5 py-3">{{ \Illuminate\Support\Str::headline($job->employment_type->value) }}</td>
                        <td class="px-5 py-3 tabular-nums">{{ $job->applications_count }}</td>
                        <td class="px-5 py-3"><x-ui.badge type="job" :status="$job->status" /></td>
                        <td class="px-5 py-3"><span class="inline-flex flex-wrap items-center gap-1.5">{{ $job->application_deadline?->format('M j, Y') ?? __('No deadline') }} @if ($job->isExpired())<x-ui.badge type="chip" status="expired" />@endif</span></td>
                        @if ($owner)<td class="px-5 py-3 text-right"><x-ui.dropdown>
                            <a role="menuitem" href="{{ route('jobs.edit', $job) }}" class="block rounded-md px-3 py-2 text-sm text-slate-700 hover:bg-slate-50 dark:text-slate-200 dark:hover:bg-slate-800">{{ __('Edit') }}</a>
                            @if ($job->status->value === 'active')<form method="POST" action="{{ route('jobs.close', $job) }}">@csrf<button class="block w-full rounded-md px-3 py-2 text-left text-sm text-slate-700 hover:bg-slate-50 dark:text-slate-200 dark:hover:bg-slate-800">{{ __('Close') }}</button></form>@elseif ($job->status->value === 'closed')<form method="POST" action="{{ route('jobs.reopen', $job) }}">@csrf<button class="block w-full rounded-md px-3 py-2 text-left text-sm text-slate-700 hover:bg-slate-50 dark:text-slate-200 dark:hover:bg-slate-800">{{ __('Reopen') }}</button></form>@endif
                            @if ($job->status->value === 'archived')@if ($job->archived_at?->gt(now()->subDays(30)))<form method="POST" action="{{ route('jobs.restore', $job) }}">@csrf<button class="block w-full rounded-md px-3 py-2 text-left text-sm text-slate-700 hover:bg-slate-50 dark:text-slate-200 dark:hover:bg-slate-800">{{ __('Restore') }}</button></form>@endif @else<form method="POST" action="{{ route('jobs.archive', $job) }}">@csrf<button class="block w-full rounded-md px-3 py-2 text-left text-sm text-amber-700 hover:bg-amber-50 dark:text-amber-300 dark:hover:bg-amber-950/40">{{ __('Archive') }}</button></form>@endif
                            @if ($job->status->value === 'archived')<button type="button" x-on:click="$dispatch('open-confirm-modal', 'delete-job-{{ $job->id }}')" class="block w-full rounded-md px-3 py-2 text-left text-sm text-red-700 hover:bg-red-50 dark:text-red-300 dark:hover:bg-red-950/40">{{ __('Delete permanently') }}</button>@endif
                        </x-ui.dropdown></td>@endif
                    </tr>
                    @if ($owner && $job->status->value === 'archived')<x-ui.confirm-modal name="delete-job-{{ $job->id }}" :title="__('Delete job permanently?')" :message="__('This cannot be undone.')" confirm-label="{{ __('Delete permanently') }}" :form-action="route('jobs.destroy', $job)" form-method="DELETE" danger require-text="DELETE"><input type="hidden" name="confirmation" value="yes"></x-ui.confirm-modal>@endif
                @endforeach
            </x-ui.table>
            <div>{{ $jobs->links() }}</div>
        @endif
    </div>
</x-jobs.layout>
