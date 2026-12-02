@props([
    'histories',
    'compact' => false,
])

@if (collect($histories)->isNotEmpty())
    <ol @class([
        'border-s-2 border-slate-200 ps-4 dark:border-slate-700',
        'space-y-4' => ! $compact,
        'space-y-3' => $compact,
    ])>
        @foreach ($histories as $history)
            <li class="relative">
                <span class="absolute -start-[1.375rem] top-1.5 size-2 rounded-full bg-teal-600 ring-4 ring-white dark:bg-teal-400 dark:ring-slate-900" aria-hidden="true"></span>
                <div class="flex flex-wrap items-center gap-x-2 gap-y-1">
                    @if (data_get($history, 'from_status'))
                        <span class="text-xs text-slate-500 dark:text-slate-400">{{ \Illuminate\Support\Str::headline(data_get($history, 'from_status.value')) }} →</span>
                    @endif
                    <x-application-status-badge :status="data_get($history, 'to_status')" class="px-2 py-0.5 text-[11px]" />
                    <time class="text-xs text-slate-500 dark:text-slate-400" datetime="{{ data_get($history, 'created_at')?->toIso8601String() }}">
                        {{ data_get($history, 'created_at')?->format('M j, Y · g:i A') }}
                    </time>
                    @if (data_get($history, 'changedBy.full_name'))
                        <span class="text-xs text-slate-500 dark:text-slate-400">· {{ data_get($history, 'changedBy.full_name') }}</span>
                    @endif
                </div>
                @if (filled(data_get($history, 'message')))
                    <blockquote class="mt-2 rounded-lg border border-slate-200 bg-slate-50 p-3 text-sm text-slate-700 dark:border-slate-800 dark:bg-slate-950/60 dark:text-slate-300">
                        {{ data_get($history, 'message') }}
                    </blockquote>
                @endif
            </li>
        @endforeach
    </ol>
@else
    <p class="text-sm text-slate-500 dark:text-slate-400">{{ __('No status history is available.') }}</p>
@endif
