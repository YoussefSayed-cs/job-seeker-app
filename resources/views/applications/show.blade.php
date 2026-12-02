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
    $currentBadge = $statusBadge($application->status->value);
@endphp

<x-layouts::app :title="$application->job_title">
    <div class="mx-auto w-full max-w-4xl space-y-6">
        <div>
            <a
                href="{{ route('applications.index') }}"
                wire:navigate
                class="inline-flex min-h-11 items-center gap-1.5 text-sm font-medium text-slate-600 transition hover:text-teal-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 dark:text-slate-400 dark:hover:text-teal-400 sm:min-h-0"
            >
                <span aria-hidden="true">←</span>
                <span>{{ __('Back to My Applications') }}</span>
            </a>
        </div>

        @if (session('status'))
            <div role="status" class="rounded-xl border border-teal-200 bg-teal-50 px-4 py-3 text-sm font-medium text-teal-900 dark:border-teal-800 dark:bg-teal-950/60 dark:text-teal-200">
                {{ session('status') }}
            </div>
        @endif

        <article class="space-y-6 rounded-xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900 sm:p-8">
            <header class="flex flex-col gap-3 border-b border-slate-100 pb-6 dark:border-slate-800 sm:flex-row sm:items-start sm:justify-between">
                <div class="space-y-1">
                    <p class="text-sm font-semibold text-teal-700 dark:text-teal-400">{{ $application->company_name }}</p>
                    <h1 class="text-2xl font-bold tracking-tight text-slate-900 dark:text-white">{{ $application->job_title }}</h1>
                    <p class="text-xs text-slate-500 dark:text-slate-400">
                        {{ __('Submitted') }} {{ $application->submitted_at?->format('M j, Y · g:i A') }}
                    </p>
                </div>

                <span class="inline-flex shrink-0 items-center rounded-md border px-3 py-1 text-xs font-semibold {{ $currentBadge['class'] }}">
                    {{ $currentBadge['label'] }}
                </span>
            </header>

            <section class="space-y-4">
                <h2 class="text-base font-bold text-slate-900 dark:text-white">{{ __('Status History') }}</h2>

                @if ($application->statusHistories->isNotEmpty())
                    <ol class="space-y-4 border-s-2 border-slate-200 ps-4 dark:border-slate-700">
                        @foreach ($application->statusHistories as $history)
                            @php($toBadge = $statusBadge($history->to_status->value))
                            <li class="space-y-1">
                                <div class="flex flex-wrap items-center gap-x-2 gap-y-0.5 text-sm">
                                    @if ($history->from_status)
                                        <span class="text-slate-500 dark:text-slate-400">{{ $statusBadge($history->from_status->value)['label'] }} →</span>
                                    @endif
                                    <span class="font-semibold text-slate-900 dark:text-white">{{ $toBadge['label'] }}</span>
                                    <span class="text-xs text-slate-400 dark:text-slate-600">·</span>
                                    <span class="text-xs text-slate-500 dark:text-slate-400">{{ $history->created_at?->format('M j, Y g:i A') }}</span>
                                </div>

                                @if ($history->changedBy)
                                    <p class="text-xs text-slate-500 dark:text-slate-400">{{ $history->changedBy->full_name }}</p>
                                @endif

                                @if ($history->message)
                                    <p class="mt-1 rounded-lg border border-slate-100 bg-slate-50 p-3 text-sm text-slate-700 dark:border-slate-800 dark:bg-slate-800/60 dark:text-slate-300">
                                        {{ $history->message }}
                                    </p>
                                @endif
                            </li>
                        @endforeach
                    </ol>
                @else
                    <p class="text-sm text-slate-500 dark:text-slate-400">{{ __('No status history is available.') }}</p>
                @endif
            </section>

            @if (! $application->status->isTerminal())
                <section class="border-t border-slate-100 pt-6 dark:border-slate-800">
                    <h2 class="text-base font-bold text-slate-900 dark:text-white">{{ __('Withdraw Application') }}</h2>
                    <p class="mt-1 text-xs text-slate-600 dark:text-slate-400">{{ __('You can withdraw before a final decision is made. You may reapply later if the job remains open.') }}</p>

                    <form
                        method="POST"
                        action="{{ route('applications.withdraw', $application) }}"
                        class="mt-4 space-y-3"
                    >
                        @csrf
                        <flux:textarea
                            name="reason"
                            :label="__('Reason (optional)')"
                            maxlength="1000"
                            :value="old('reason')"
                        />
                        @error('reason')
                            <p class="text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                        @error('application')
                            <p class="text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                        <flux:button type="submit" variant="danger">
                            {{ __('Withdraw application') }}
                        </flux:button>
                    </form>
                </section>
            @endif
        </article>
    </div>
</x-layouts::app>
