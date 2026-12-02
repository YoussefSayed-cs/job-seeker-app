@php
    $statusBadge = static fn (string $status): array => match ($status) {
        'pending' => ['label' => 'Pending', 'class' => 'bg-slate-100 text-slate-700 border-slate-200'],
        'under_review' => ['label' => 'Under Review', 'class' => 'bg-sky-50 text-sky-800 border-sky-200'],
        'shortlisted' => ['label' => 'Shortlisted', 'class' => 'bg-teal-50 text-teal-800 border-teal-200'],
        'interview' => ['label' => 'Interview', 'class' => 'bg-indigo-50 text-indigo-800 border-indigo-200'],
        'accepted' => ['label' => 'Accepted', 'class' => 'bg-emerald-50 text-emerald-800 border-emerald-200'],
        'rejected' => ['label' => 'Rejected', 'class' => 'bg-red-50 text-red-700 border-red-200'],
        'withdrawn' => ['label' => 'Withdrawn', 'class' => 'bg-zinc-100 text-zinc-600 border-zinc-200'],
        default => ['label' => $status, 'class' => 'bg-slate-100 text-slate-700 border-slate-200'],
    };
@endphp

<x-layouts::app :title="__('My Applications')">
    <div class="mx-auto w-full max-w-6xl space-y-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-bold tracking-wider text-teal-700 uppercase">{{ __('Applications') }}</p>
                <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">{{ __('My Applications') }}</h1>
                <p class="mt-1 text-sm text-slate-600">{{ __('Track the progress and status history of every role you applied to.') }}</p>
            </div>

            <a
                href="{{ route('jobs.search') }}"
                wire:navigate
                class="inline-flex h-9 items-center justify-center rounded-lg border border-slate-300 bg-white px-4 text-xs font-semibold text-slate-700 transition hover:bg-slate-50"
            >
                {{ __('Browse jobs') }}
            </a>
        </div>

        <div class="grid gap-4">
            @forelse ($applications as $application)
                @php($badge = $statusBadge($application->status->value))
                <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs transition hover:border-teal-600/50">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                        <div class="min-w-0 space-y-1">
                            <p class="text-xs font-semibold text-teal-700">{{ $application->company_name }}</p>
                            <h2 class="text-lg font-bold text-slate-900">
                                <a href="{{ route('applications.show', $application) }}" wire:navigate class="hover:text-teal-700">
                                    {{ $application->job_title }}
                                </a>
                            </h2>
                            <p class="text-xs text-slate-500">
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
                                class="inline-flex h-8 items-center rounded-lg border border-slate-300 bg-white px-3 text-xs font-semibold text-slate-700 transition hover:bg-slate-50"
                            >
                                {{ __('View details') }}
                            </a>
                        </div>
                    </div>

                    @if ($application->statusHistories->isNotEmpty())
                        <ol class="mt-4 space-y-2 border-s-2 border-slate-200 ps-4">
                            @foreach ($application->statusHistories as $history)
                                @php($histBadge = $statusBadge($history->to_status->value))
                                <li class="text-xs text-slate-600">
                                    <div class="flex flex-wrap items-center gap-x-2 gap-y-0.5">
                                        <span class="font-semibold text-slate-900">{{ $histBadge['label'] }}</span>
                                        <span>·</span>
                                        <span>{{ $history->created_at?->format('M j, Y g:i A') }}</span>
                                        @if ($history->changedBy)
                                            <span>·</span>
                                            <span>{{ $history->changedBy->full_name }}</span>
                                        @endif
                                    </div>
                                    @if ($history->message)
                                        <p class="mt-1 text-sm text-slate-700">{{ $history->message }}</p>
                                    @endif
                                </li>
                            @endforeach
                        </ol>
                    @endif
                </article>
            @empty
                <div class="rounded-xl border border-dashed border-slate-300 bg-white p-10 text-center">
                    <p class="text-sm font-semibold text-slate-900">{{ __('You have not submitted any applications yet.') }}</p>
                    <p class="mt-1 text-xs text-slate-500">{{ __('Browse open positions to find your next opportunity.') }}</p>
                    <a
                        href="{{ route('jobs.search') }}"
                        wire:navigate
                        class="mt-4 inline-flex h-9 items-center rounded-lg bg-teal-700 px-4 text-xs font-semibold text-white transition hover:bg-teal-800"
                    >
                        {{ __('Browse Jobs') }}
                    </a>
                </div>
            @endforelse
        </div>

        <div>
            {{ $applications->links() }}
        </div>
    </div>
</x-layouts::app>
