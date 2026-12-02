@php
    $statusBadge = static fn (string $status): array => match ($status) {
        'pending' => ['label' => 'Pending', 'class' => 'bg-slate-100 text-slate-700 border-slate-200 dark:bg-slate-800 dark:text-slate-300 dark:border-slate-700'],
        'under_review' => ['label' => 'Under Review', 'class' => 'bg-blue-50 text-blue-700 border-blue-200 dark:bg-blue-950/60 dark:text-blue-300 dark:border-blue-800'],
        'shortlisted' => ['label' => 'Shortlisted', 'class' => 'bg-indigo-50 text-indigo-700 border-indigo-200 dark:bg-indigo-950/60 dark:text-indigo-300 dark:border-indigo-800'],
        'interview' => ['label' => 'Interview', 'class' => 'bg-amber-50 text-amber-800 border-amber-200 dark:bg-amber-950/60 dark:text-amber-300 dark:border-amber-800'],
        'accepted' => ['label' => 'Accepted', 'class' => 'bg-green-50 text-green-700 border-green-200 dark:bg-green-950/60 dark:text-green-300 dark:border-green-800'],
        'rejected' => ['label' => 'Rejected', 'class' => 'bg-red-50 text-red-700 border-red-200 dark:bg-red-950/60 dark:text-red-300 dark:border-red-800'],
        'withdrawn' => ['label' => 'Withdrawn', 'class' => 'bg-gray-100 text-gray-600 border-gray-200 dark:bg-gray-800 dark:text-gray-300 dark:border-gray-700'],
        default => ['label' => $status, 'class' => 'bg-slate-100 text-slate-700 border-slate-200 dark:bg-slate-800 dark:text-slate-300 dark:border-slate-700'],
    };
@endphp

<x-layouts::app :title="__('My Applications')">
    <div class="space-y-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-bold tracking-wider text-teal-700 uppercase dark:text-teal-400">{{ __('Applications') }}</p>
                <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900 dark:text-white sm:text-3xl">{{ __('My Applications') }}</h1>
                <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">{{ __('Track the progress and status history of every role you applied to.') }}</p>
            </div>

            <a
                href="{{ route('jobs.search') }}"
                wire:navigate
                class="inline-flex min-h-11 items-center justify-center rounded-lg border border-slate-300 bg-white px-4 text-xs font-semibold text-slate-700 transition hover:bg-slate-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800 sm:min-h-9"
            >
                {{ __('Browse jobs') }}
            </a>
        </div>

        <div class="grid gap-4">
            @forelse ($applications as $application)
                @php($badge = $statusBadge($application->status->value))
                <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition hover:border-teal-600/50 dark:border-slate-800 dark:bg-slate-900 dark:hover:border-teal-500/50">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                        <div class="min-w-0 space-y-1">
                            <p class="text-xs font-semibold text-teal-700 dark:text-teal-400">{{ $application->company_name }}</p>
                            <h2 class="text-lg font-bold text-slate-900 dark:text-white">
                                <a href="{{ route('applications.show', $application) }}" wire:navigate class="hover:text-teal-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 dark:hover:text-teal-400">
                                    {{ $application->job_title }}
                                </a>
                            </h2>
                            <p class="text-xs text-slate-500 dark:text-slate-400">
                                {{ __('Submitted') }} {{ $application->submitted_at?->format('M j, Y · g:i A') }}
                            </p>
                        </div>

                        <div class="flex shrink-0 items-center gap-2.5">
                            <span class="inline-flex items-center rounded-md border px-2.5 py-1 text-xs font-semibold {{ $badge['class'] }}">
                                {{ $badge['label'] }}
                            </span>
                            <a
                                href="{{ route('applications.show', $application) }}"
                                wire:navigate
                                class="inline-flex min-h-11 items-center rounded-lg border border-slate-300 bg-white px-3 text-xs font-semibold text-slate-700 transition hover:bg-slate-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800 sm:min-h-8"
                            >
                                {{ __('View details') }}
                            </a>
                        </div>
                    </div>

                    @if ($application->statusHistories->isNotEmpty())
                        <ol class="mt-4 space-y-2 border-s-2 border-slate-200 ps-4 dark:border-slate-700">
                            @foreach ($application->statusHistories as $history)
                                @php($histBadge = $statusBadge($history->to_status->value))
                                <li class="text-xs text-slate-600 dark:text-slate-400">
                                    <div class="flex flex-wrap items-center gap-x-2 gap-y-0.5">
                                        <span class="font-semibold text-slate-900 dark:text-slate-100">{{ $histBadge['label'] }}</span>
                                        <span>·</span>
                                        <span>{{ $history->created_at?->format('M j, Y g:i A') }}</span>
                                        @if ($history->changedBy)
                                            <span>·</span>
                                            <span>{{ $history->changedBy->full_name }}</span>
                                        @endif
                                    </div>
                                    @if ($history->message)
                                        <p class="mt-1 text-sm text-slate-700 dark:text-slate-300">{{ $history->message }}</p>
                                    @endif
                                </li>
                            @endforeach
                        </ol>
                    @endif
                </article>
            @empty
                <div class="flex flex-col items-center rounded-xl border border-dashed border-slate-300 bg-white px-6 py-12 text-center shadow-sm dark:border-slate-700 dark:bg-slate-900">
                    <span class="flex size-12 items-center justify-center rounded-full bg-slate-100 text-slate-500 dark:bg-slate-800 dark:text-slate-400" aria-hidden="true">
                        <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 0 0 .75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 0 0-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0 1 12 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 0 1-.673-.38m0 0A2.18 2.18 0 0 1 3 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 0 1 3.413-.387m7.5 0V5.25A2.25 2.25 0 0 0 13.5 3h-3a2.25 2.25 0 0 0-2.25 2.25v.894m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                        </svg>
                    </span>
                    <h3 class="mt-3 text-base font-bold text-slate-900 dark:text-white">{{ __('You have not submitted any applications yet.') }}</h3>
                    <p class="mt-1 max-w-sm text-sm text-slate-500 dark:text-slate-400">{{ __('Browse open positions to find your next opportunity.') }}</p>
                    <a
                        href="{{ route('jobs.search') }}"
                        wire:navigate
                        class="mt-5 inline-flex min-h-11 items-center rounded-lg bg-teal-700 px-4 text-xs font-semibold text-white transition hover:bg-teal-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 dark:bg-teal-600 dark:hover:bg-teal-500 sm:min-h-9"
                    >
                        {{ __('Browse Jobs') }}
                    </a>
                </div>
            @endforelse
        </div>

        <div class="pt-2">
            {{ $applications->links() }}
        </div>
    </div>
</x-layouts::app>
