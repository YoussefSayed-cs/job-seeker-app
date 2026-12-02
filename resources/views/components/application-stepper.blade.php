@props(['application'])

@php
    $steps = [
        'pending' => __('Pending'),
        'under_review' => __('Under Review'),
        'shortlisted' => __('Shortlisted'),
        'interview' => __('Interview'),
        'accepted' => __('Accepted'),
    ];
    $status = data_get($application, 'status.value', data_get($application, 'status'));
    $histories = collect(data_get($application, 'statusHistories', []));
    $activeIndex = array_search($status, array_keys($steps), true);

    if ($status === 'rejected') {
        $reachedIndexes = $histories
            ->map(fn ($history) => array_search(data_get($history, 'to_status.value'), array_keys($steps), true))
            ->filter(fn ($index) => $index !== false)
            ->all();
        $activeIndex = $reachedIndexes === [] ? 0 : max($reachedIndexes);
    }

    if ($activeIndex === false) {
        $activeIndex = 0;
    }

    $isWithdrawn = $status === 'withdrawn';
    $isAccepted = $status === 'accepted';
    $isRejected = $status === 'rejected';
@endphp

<section aria-label="{{ __('Application progress') }}" class="rounded-lg border border-slate-100 bg-slate-50 p-4 dark:border-slate-800 dark:bg-slate-950/50">
    <ol class="hidden items-start sm:flex">
        @foreach ($steps as $value => $label)
            @php
                $complete = ! $isWithdrawn && ($isAccepted || ($isRejected ? $loop->index <= $activeIndex : $loop->index < $activeIndex));
                $current = ! $isWithdrawn && ! $isAccepted && ! $isRejected && $loop->index === $activeIndex;
            @endphp
            <li class="relative flex flex-1 flex-col items-center text-center">
                @if (! $loop->last)
                    <span @class([
                        'absolute start-1/2 top-4 h-0.5 w-full',
                        'bg-teal-600 dark:bg-teal-500' => $complete && $loop->index < $activeIndex,
                        'bg-slate-200 dark:bg-slate-700' => ! ($complete && $loop->index < $activeIndex),
                    ]) aria-hidden="true"></span>
                @endif
                <span @class([
                    'relative z-10 flex size-8 items-center justify-center rounded-full border-2 text-xs font-bold',
                    'border-teal-600 bg-teal-600 text-white dark:border-teal-500 dark:bg-teal-500' => $complete,
                    'border-teal-600 bg-white text-teal-700 dark:border-teal-400 dark:bg-slate-900 dark:text-teal-300' => $current,
                    'border-slate-300 bg-white text-slate-400 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-500' => ! $complete && ! $current,
                ])>
                    @if ($complete)
                        <svg class="size-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M16.704 5.29a1 1 0 0 1 .006 1.414l-7.25 7.312a1 1 0 0 1-1.42.003L3.29 9.27a1 1 0 0 1 1.42-1.407l4.038 4.073 6.542-6.64a1 1 0 0 1 1.414-.006Z" clip-rule="evenodd" /></svg>
                    @else
                        {{ $loop->iteration }}
                    @endif
                </span>
                <span @class([
                    'mt-2 text-xs font-medium',
                    'text-teal-800 dark:text-teal-300' => $complete || $current,
                    'text-slate-500 dark:text-slate-400' => ! $complete && ! $current,
                ])>{{ $label }}</span>
            </li>
        @endforeach
        @if ($isRejected)
            <li class="flex flex-col items-center ps-2 text-center">
                <span class="z-10 flex size-8 items-center justify-center rounded-full border-2 border-red-500 bg-red-50 text-red-700 dark:border-red-400 dark:bg-red-950/60 dark:text-red-300" aria-label="{{ __('Rejected') }}">
                    <svg class="size-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M4.22 4.22a.75.75 0 0 1 1.06 0L10 8.94l4.72-4.72a.75.75 0 1 1 1.06 1.06L11.06 10l4.72 4.72a.75.75 0 1 1-1.06 1.06L10 11.06l-4.72 4.72a.75.75 0 1 1-1.06-1.06L8.94 10 4.22 5.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" /></svg>
                </span>
                <span class="mt-2 text-xs font-semibold text-red-700 dark:text-red-300">{{ __('Rejected') }}</span>
            </li>
        @endif
    </ol>

    <ol class="space-y-0 sm:hidden">
        @foreach ($steps as $value => $label)
            @php
                $complete = ! $isWithdrawn && ($isAccepted || ($isRejected ? $loop->index <= $activeIndex : $loop->index < $activeIndex));
                $current = ! $isWithdrawn && ! $isAccepted && ! $isRejected && $loop->index === $activeIndex;
            @endphp
            <li class="relative flex min-h-11 items-start gap-3 pb-3 last:pb-0">
                @if (! $loop->last)
                    <span class="absolute start-3.5 top-7 h-full w-px bg-slate-200 dark:bg-slate-700" aria-hidden="true"></span>
                @endif
                <span @class([
                    'relative z-10 flex size-7 shrink-0 items-center justify-center rounded-full border-2 text-[11px] font-bold',
                    'border-teal-600 bg-teal-600 text-white dark:border-teal-500 dark:bg-teal-500' => $complete,
                    'border-teal-600 bg-white text-teal-700 dark:border-teal-400 dark:bg-slate-900 dark:text-teal-300' => $current,
                    'border-slate-300 bg-white text-slate-400 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-500' => ! $complete && ! $current,
                ])>
                    @if ($complete)
                        <svg class="size-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M16.704 5.29a1 1 0 0 1 .006 1.414l-7.25 7.312a1 1 0 0 1-1.42.003L3.29 9.27a1 1 0 0 1 1.42-1.407l4.038 4.073 6.542-6.64a1 1 0 0 1 1.414-.006Z" clip-rule="evenodd" /></svg>
                    @else
                        {{ $loop->iteration }}
                    @endif
                </span>
                <span @class([
                    'pt-1 text-xs font-medium',
                    'text-teal-800 dark:text-teal-300' => $complete || $current,
                    'text-slate-500 dark:text-slate-400' => ! $complete && ! $current,
                ])>{{ $label }}</span>
            </li>
        @endforeach
        @if ($isRejected)
            <li class="flex min-h-11 items-center gap-3">
                <span class="flex size-7 items-center justify-center rounded-full border-2 border-red-500 bg-red-50 text-red-700 dark:border-red-400 dark:bg-red-950/60 dark:text-red-300" aria-hidden="true">!</span>
                <span class="text-xs font-semibold text-red-700 dark:text-red-300">{{ __('Rejected') }}</span>
            </li>
        @endif
    </ol>

    @if ($isWithdrawn)
        <p class="mt-3 inline-flex rounded-md border border-gray-200 bg-gray-100 px-2.5 py-1 text-xs font-semibold text-gray-600 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300">{{ __('Withdrawn') }}</p>
    @elseif ($isRejected)
        <p class="mt-3 inline-flex rounded-md border border-red-200 bg-red-50 px-2.5 py-1 text-xs font-semibold text-red-700 dark:border-red-800 dark:bg-red-950/60 dark:text-red-300">{{ __('Application rejected') }}</p>
    @endif
</section>
