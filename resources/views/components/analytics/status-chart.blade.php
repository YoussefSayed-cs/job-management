@props(['distribution'])

@php
    $statuses = array_keys($distribution);
    $labels = array_map(fn ($status) => \Illuminate\Support\Str::headline($status), $statuses);
    $values = array_values($distribution);
    $colors = array_map(fn ($status) => 'tone:'.match ($status) {
        'pending' => 'amber',
        'under_review' => 'sky',
        'shortlisted' => 'indigo',
        'interview' => 'violet',
        'accepted' => 'emerald',
        'rejected' => 'red',
        default => 'slate',
    }, $statuses);
@endphp

<x-analytics.chart
    type="doughnut"
    label="Applications by status"
    :labels="$labels"
    :values="$values"
    :colors="$colors"
/>
