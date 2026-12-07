<x-jobs.layout :title="__('Company Change Requests')">
    @php
        $tabs = [
            \Shagalni\Shared\Enums\ChangeRequestStatus::Pending->value => __('Pending'),
            \Shagalni\Shared\Enums\ChangeRequestStatus::Approved->value => __('Approved'),
            \Shagalni\Shared\Enums\ChangeRequestStatus::Rejected->value => __('Rejected'),
        ];
    @endphp

    <div class="flex flex-col gap-6">
        <x-ui.page-header
            :title="__('Company Change Requests')"
            :description="__('Review requested updates to approved company names and industries.')"
        />

        @if ($errors->any())
            <div role="alert"
                class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-800 dark:border-red-500/20 dark:bg-red-500/10 dark:text-red-200">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        {{-- Status Tabs with counts --}}
        <nav aria-label="{{ __('Change request status') }}" class="flex flex-wrap items-center gap-1 border-b border-slate-200 dark:border-slate-800">
            @foreach ($tabs as $statusValue => $tabLabel)
                @php
                    $isActive = $selectedStatus === $statusValue;
                    $count = (int) ($statusCounts[$statusValue] ?? 0);
                @endphp
                <a href="{{ route('company-change-requests.index', ['status' => $statusValue]) }}" wire:navigate
                    @class([
                        'relative inline-flex items-center gap-2 px-4 py-2.5 text-sm font-medium transition-colors',
                        'text-indigo-600 dark:text-indigo-400' => $isActive,
                        'text-slate-600 hover:text-slate-900 dark:text-slate-400 dark:hover:text-slate-200' => !$isActive,
                    ])>
                    <span>{{ $tabLabel }}</span>
                    <span @class([
                        'rounded-full px-2 py-0.5 text-xs font-semibold tabular-nums',
                        'bg-indigo-50 text-indigo-700 dark:bg-indigo-500/10 dark:text-indigo-400' => $isActive,
                        'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-400' => !$isActive,
                    ])>
                        {{ number_format($count) }}
                    </span>
                    @if ($isActive)
                        <span aria-hidden="true" class="absolute inset-x-0 bottom-0 h-0.5 bg-indigo-600 dark:bg-indigo-400"></span>
                    @endif
                </a>
            @endforeach
        </nav>

        {{-- Requests list --}}
        @if ($changeRequests->isEmpty())
            <x-ui.card>
                <x-ui.empty-state
                    icon="clipboard-document-check"
                    :title="__('No change requests found')"
                    :text="__('There are no :status company change requests to display.', ['status' => $selectedStatus === 'all' ? '' : $selectedStatus])"
                />
            </x-ui.card>
        @else
            <div class="space-y-4">
                @foreach ($changeRequests as $changeRequest)
                    @php
                        $company = $changeRequest->company;
                        $logoUrl = $company->logo ? asset('storage/' . $company->logo) : null;
                        $nameChanged = filled($changeRequest->new_name) && $changeRequest->new_name !== $company->name;
                        $industryChanged = filled($changeRequest->new_industry) && $changeRequest->new_industry !== $company->industry;
                        $isPending = $changeRequest->status === \Shagalni\Shared\Enums\ChangeRequestStatus::Pending;
                    @endphp

                    <x-ui.card>
                        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                            <div class="min-w-0 flex-1 space-y-3">
                                {{-- Company + Owner + Status --}}
                                <div class="flex flex-wrap items-center gap-3">
                                    <x-ui.avatar :src="$logoUrl" :name="$company->name" size="sm" />
                                    <div class="min-w-0">
                                        <a href="{{ route('companies.show', $company) }}" wire:navigate
                                            class="font-semibold text-slate-900 transition hover:text-indigo-600 dark:text-white dark:hover:text-indigo-400">
                                            {{ $company->name }}
                                        </a>
                                        <p class="text-xs text-slate-500 dark:text-slate-400">
                                            {{ __('Owner: :name', ['name' => $company->owner->full_name ?? 'N/A']) }}
                                            · {{ __('Submitted :date', ['date' => $changeRequest->created_at->format('M j, Y H:i')]) }}
                                        </p>
                                    </div>
                                    <x-ui.badge type="company" :status="$changeRequest->status" />
                                </div>

                                {{-- Field Diffs (only changed fields) --}}
                                <div class="grid gap-2 rounded-lg border border-slate-100 bg-slate-50/70 p-3 text-sm dark:border-slate-800 dark:bg-slate-950/30">
                                    @if ($nameChanged)
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="w-20 shrink-0 text-xs font-medium uppercase tracking-wide text-slate-500 dark:text-slate-400">
                                                {{ __('Name') }}
                                            </span>
                                            <span class="text-slate-400 line-through dark:text-slate-500">
                                                {{ $company->name }}
                                            </span>
                                            <flux:icon.arrow-right class="size-3.5 shrink-0 text-slate-400" />
                                            <span class="font-semibold text-slate-900 dark:text-white">
                                                {{ $changeRequest->new_name }}
                                            </span>
                                        </div>
                                    @endif

                                    @if ($industryChanged)
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="w-20 shrink-0 text-xs font-medium uppercase tracking-wide text-slate-500 dark:text-slate-400">
                                                {{ __('Industry') }}
                                            </span>
                                            <span class="text-slate-400 line-through dark:text-slate-500">
                                                {{ $company->industry ?: '—' }}
                                            </span>
                                            <flux:icon.arrow-right class="size-3.5 shrink-0 text-slate-400" />
                                            <span class="font-semibold text-slate-900 dark:text-white">
                                                {{ $changeRequest->new_industry }}
                                            </span>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            {{-- Actions or Review Metadata --}}
                            <div class="flex w-full shrink-0 flex-col gap-2 sm:w-auto sm:flex-row sm:items-center sm:gap-2.5">
                                @if ($isPending)
                                    <button type="button"
                                        x-data
                                        x-on:click="$dispatch('open-confirm-modal', 'approve-change-request-{{ $changeRequest->id }}')"
                                        class="inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-lg border border-indigo-200 bg-indigo-50 px-4 py-2 text-sm font-semibold text-indigo-700 transition hover:bg-indigo-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2 dark:border-indigo-500/20 dark:bg-indigo-500/10 dark:text-indigo-300 dark:hover:bg-indigo-500/15 dark:focus-visible:ring-offset-slate-900 sm:w-auto">
                                        <flux:icon.check class="size-4" aria-hidden="true" />
                                        {{ __('Approve') }}
                                    </button>

                                    <button type="button"
                                        x-data
                                        x-on:click="$dispatch('open-confirm-modal', 'reject-change-request-{{ $changeRequest->id }}')"
                                        class="inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-lg border border-red-200 bg-red-50 px-4 py-2 text-sm font-semibold text-red-700 transition hover:bg-red-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-500 focus-visible:ring-offset-2 dark:border-red-500/20 dark:bg-red-500/10 dark:text-red-400 dark:hover:bg-red-500/15 dark:focus-visible:ring-offset-slate-900 sm:w-auto">
                                        <flux:icon.x-mark class="size-4" aria-hidden="true" />
                                        {{ __('Reject') }}
                                    </button>
                                @else
                                    <div class="text-right text-xs text-slate-500 dark:text-slate-400">
                                        <p>{{ __('Reviewed by :name', ['name' => $changeRequest->reviewer->full_name ?? 'N/A']) }}</p>
                                        <p>{{ $changeRequest->reviewed_at?->format('M j, Y H:i') ?? '—' }}</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </x-ui.card>
                @endforeach
            </div>

            @if ($changeRequests->hasPages())
                <div class="pt-2">
                    {{ $changeRequests->links() }}
                </div>
            @endif
        @endif
    </div>

    {{-- Confirm Modals for Approve & Reject --}}
    @foreach ($changeRequests as $changeRequest)
        @if ($changeRequest->status === \Shagalni\Shared\Enums\ChangeRequestStatus::Pending)
            <x-ui.confirm-modal
                name="approve-change-request-{{ $changeRequest->id }}"
                :title="__('Approve change request')"
                :message="__('Apply these profile changes to :company immediately?', ['company' => $changeRequest->company->name])"
                :confirm-label="__('Approve changes')"
                :form-action="route('company-change-requests.approve', $changeRequest)"
            />

            <x-ui.confirm-modal
                name="reject-change-request-{{ $changeRequest->id }}"
                :title="__('Reject change request')"
                :message="__('Reject the proposed changes for :company?', ['company' => $changeRequest->company->name])"
                :confirm-label="__('Reject changes')"
                :danger="true"
                :form-action="route('company-change-requests.reject', $changeRequest)"
            />
        @endif
    @endforeach
</x-jobs.layout>
