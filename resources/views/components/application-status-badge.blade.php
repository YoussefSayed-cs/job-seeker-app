@props(['status'])

@php
    $statusValue = data_get($status, 'value', $status);
    $badge = match ($statusValue) {
        'pending' => ['label' => __('Pending'), 'class' => 'bg-slate-100 text-slate-700 border-slate-200 dark:bg-slate-800 dark:text-slate-300 dark:border-slate-700'],
        'under_review' => ['label' => __('Under Review'), 'class' => 'bg-blue-50 text-blue-700 border-blue-200 dark:bg-blue-950/60 dark:text-blue-300 dark:border-blue-800'],
        'shortlisted' => ['label' => __('Shortlisted'), 'class' => 'bg-indigo-50 text-indigo-700 border-indigo-200 dark:bg-indigo-950/60 dark:text-indigo-300 dark:border-indigo-800'],
        'interview' => ['label' => __('Interview'), 'class' => 'bg-amber-50 text-amber-800 border-amber-200 dark:bg-amber-950/60 dark:text-amber-300 dark:border-amber-800'],
        'accepted' => ['label' => __('Accepted'), 'class' => 'bg-green-50 text-green-700 border-green-200 dark:bg-green-950/60 dark:text-green-300 dark:border-green-800'],
        'rejected' => ['label' => __('Rejected'), 'class' => 'bg-red-50 text-red-700 border-red-200 dark:bg-red-950/60 dark:text-red-300 dark:border-red-800'],
        'withdrawn' => ['label' => __('Withdrawn'), 'class' => 'bg-gray-100 text-gray-600 border-gray-200 dark:bg-gray-800 dark:text-gray-300 dark:border-gray-700'],
        default => ['label' => \Illuminate\Support\Str::headline((string) $statusValue), 'class' => 'bg-slate-100 text-slate-700 border-slate-200 dark:bg-slate-800 dark:text-slate-300 dark:border-slate-700'],
    };
@endphp

<span {{ $attributes->class(['inline-flex shrink-0 items-center rounded-md border px-2.5 py-1 text-xs font-semibold', $badge['class']]) }}>
    {{ $badge['label'] }}
</span>
