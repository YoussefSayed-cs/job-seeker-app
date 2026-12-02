@props([
    'histories',
    'compact' => false,
])

@if ($compact)
    <details class="group rounded-lg border border-slate-200 dark:border-slate-800">
        <summary class="flex min-h-11 cursor-pointer list-none items-center justify-between gap-3 px-4 py-2.5 text-sm font-semibold text-slate-800 marker:hidden focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 dark:text-slate-200">
            {{ __('Status history') }}
            <svg class="size-4 shrink-0 text-slate-500 transition-transform group-open:rotate-180 dark:text-slate-400" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.22 7.47a.75.75 0 0 1 1.06 0L10 11.19l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 8.53a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" /></svg>
        </summary>
        <div class="border-t border-slate-200 px-4 py-4 dark:border-slate-800">
            @include('components.application-status-history-timeline', ['histories' => $histories, 'compact' => true])
        </div>
    </details>
@else
    @include('components.application-status-history-timeline', ['histories' => $histories, 'compact' => false])
@endif
