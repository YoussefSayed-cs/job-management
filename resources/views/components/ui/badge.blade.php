@props([
    'type' => 'neutral',
    'status',
    'label' => null,
])

@php
    $rawStatus = $status instanceof \BackedEnum ? $status->value : (string) $status;
    $normalized = strtolower(str_replace([' ', '-'], '_', trim($rawStatus)));

    $map = [
        'account' => [
            'active' => ['emerald', __('Active')],
            'suspended' => ['red', __('Suspended')],
            'deactivated' => ['slate', __('Deactivated')],
            'pending_deletion' => ['amber', __('Deletion pending')],
            'deletion_pending' => ['amber', __('Deletion pending')],
        ],
        'company' => [
            'pending_approval' => ['amber', __('Pending Approval')],
            'pending' => ['amber', __('Pending')],
            'approved' => ['emerald', __('Approved')],
            'rejected' => ['red', __('Rejected')],
        ],
        'job' => [
            'active' => ['emerald', __('Active')],
            'closed' => ['slate', __('Closed')],
            'archived' => ['amber', __('Archived')],
        ],
        'application' => [
            'pending' => ['slate', __('Pending')],
            'under_review' => ['sky', __('Under Review')],
            'shortlisted' => ['indigo', __('Shortlisted')],
            'interview' => ['amber', __('Interview')],
            'accepted' => ['emerald', __('Accepted')],
            'rejected' => ['red', __('Rejected')],
            'withdrawn' => ['gray', __('Withdrawn')],
        ],
        'ai' => [
            'pending' => ['slate', __('Pending')],
            'processing' => ['sky', __('Processing')],
            'completed' => ['emerald', __('Completed')],
            'failed' => ['red', __('Failed')],
        ],
        'chip' => [
            'expired' => ['amber', __('Expired')],
        ],
    ];

    [$tone, $defaultLabel] = $map[$type][$normalized] ?? ['slate', \Illuminate\Support\Str::headline($rawStatus)];
    $displayLabel = $label ?? $defaultLabel;
    $isProcessing = $type === 'ai' && $normalized === 'processing';

    $badgeClasses = match ($tone) {
        'emerald' => 'border-emerald-200 bg-emerald-50 text-emerald-700 dark:border-emerald-500/20 dark:bg-emerald-500/10 dark:text-emerald-400 dark:ring-1 dark:ring-inset dark:ring-emerald-500/20',
        'red' => 'border-red-200 bg-red-50 text-red-700 dark:border-red-500/20 dark:bg-red-500/10 dark:text-red-400 dark:ring-1 dark:ring-inset dark:ring-red-500/20',
        'amber' => 'border-amber-200 bg-amber-50 text-amber-800 dark:border-amber-500/20 dark:bg-amber-500/10 dark:text-amber-400 dark:ring-1 dark:ring-inset dark:ring-amber-500/20',
        'sky' => 'border-sky-200 bg-sky-50 text-sky-700 dark:border-sky-500/20 dark:bg-sky-500/10 dark:text-sky-400 dark:ring-1 dark:ring-inset dark:ring-sky-500/20',
        'indigo' => 'border-indigo-200 bg-indigo-50 text-indigo-700 dark:border-indigo-500/20 dark:bg-indigo-500/10 dark:text-indigo-400 dark:ring-1 dark:ring-inset dark:ring-indigo-500/20',
        'gray' => 'border-slate-200 bg-slate-100 text-slate-700 dark:border-slate-500/20 dark:bg-slate-500/10 dark:text-slate-400 dark:ring-1 dark:ring-inset dark:ring-slate-500/20',
        default => 'border-slate-200 bg-slate-100 text-slate-700 dark:border-slate-500/20 dark:bg-slate-500/10 dark:text-slate-400 dark:ring-1 dark:ring-inset dark:ring-slate-500/20',
    };

    $dotClasses = match ($tone) {
        'emerald' => 'bg-emerald-500',
        'red' => 'bg-red-500',
        'amber' => 'bg-amber-500',
        'sky' => 'bg-sky-500',
        'indigo' => 'bg-indigo-500',
        'gray' => 'bg-slate-500',
        default => 'bg-slate-500',
    };
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 rounded-full border px-2.5 py-0.5 text-xs font-medium whitespace-nowrap ' . $badgeClasses]) }}>
    @if ($isProcessing)
        <svg class="size-3 animate-spin text-sky-600 dark:text-sky-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" aria-hidden="true">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
        </svg>
    @else
        <span aria-hidden="true" class="size-1.5 shrink-0 rounded-full {{ $dotClasses }}"></span>
    @endif
    <span>{{ $displayLabel }}</span>
</span>
