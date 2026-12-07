@props(['status', 'expired' => false])

@php
    $statusValue = $expired ? 'expired' : $status->value;
    $label = \Illuminate\Support\Str::headline($statusValue);
    $classes = match ($statusValue) {
        'active', 'approved' => 'border-indigo-200/80 bg-indigo-50 text-indigo-700 dark:border-indigo-500/20 dark:bg-indigo-500/10 dark:text-indigo-400 dark:ring-1 dark:ring-inset dark:ring-indigo-500/20',
        'closed', 'expired', 'deactivated', 'withdrawn' => 'border-slate-200 bg-slate-100 text-slate-700 dark:border-slate-500/20 dark:bg-slate-500/10 dark:text-slate-400 dark:ring-1 dark:ring-inset dark:ring-slate-500/20',
        'pending', 'pending_approval', 'archived' => 'border-amber-200/80 bg-amber-50 text-amber-800 dark:border-amber-500/20 dark:bg-amber-500/10 dark:text-amber-400 dark:ring-1 dark:ring-inset dark:ring-amber-500/20',
        'under_review' => 'border-sky-200/80 bg-sky-50 text-sky-800 dark:border-sky-500/20 dark:bg-sky-500/10 dark:text-sky-400 dark:ring-1 dark:ring-inset dark:ring-sky-500/20',
        'shortlisted' => 'border-blue-200/80 bg-blue-50 text-blue-800 dark:border-blue-500/20 dark:bg-blue-500/10 dark:text-blue-400 dark:ring-1 dark:ring-inset dark:ring-blue-500/20',
        'interview' => 'border-purple-200/80 bg-purple-50 text-purple-800 dark:border-purple-500/20 dark:bg-purple-500/10 dark:text-purple-400 dark:ring-1 dark:ring-inset dark:ring-purple-500/20',
        'rejected', 'suspended' => 'border-rose-200/80 bg-rose-50 text-rose-800 dark:border-rose-500/20 dark:bg-rose-500/10 dark:text-rose-400 dark:ring-1 dark:ring-inset dark:ring-rose-500/20',
        default => 'border-slate-200 bg-slate-100 text-slate-700 dark:border-slate-500/20 dark:bg-slate-500/10 dark:text-slate-400 dark:ring-1 dark:ring-inset dark:ring-slate-500/20',
    };
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold capitalize ' . $classes]) }}>
    {{ $label }}
</span>
