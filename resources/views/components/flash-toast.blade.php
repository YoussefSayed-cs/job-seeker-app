@props([
    'success' => null,
    'error' => null,
])

@if (filled($success) || filled($error))
    <div
        x-data="{ visible: true }"
        x-init="setTimeout(() => visible = false, 4000)"
        x-show="visible"
        x-transition.opacity
        role="{{ filled($error) ? 'alert' : 'status' }}"
        class="{{ filled($error) ? 'border-red-200 bg-red-50 text-red-900 dark:border-red-800 dark:bg-red-950/50 dark:text-red-200' : 'border-teal-200 bg-teal-50 text-teal-900 dark:border-teal-800 dark:bg-teal-950/60 dark:text-teal-200' }} flex items-start justify-between gap-4 rounded-xl border px-4 py-3 text-sm font-medium"
    >
        <p>{{ $error ?: $success }}</p>
        <button type="button" aria-label="{{ __('Dismiss notification') }}" x-on:click="visible = false" class="inline-flex min-h-11 min-w-11 shrink-0 items-center justify-center rounded-lg focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600">
            <svg class="size-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M4.22 4.22a.75.75 0 0 1 1.06 0L10 8.94l4.72-4.72a.75.75 0 1 1 1.06 1.06L11.06 10l4.72 4.72a.75.75 0 1 1-1.06 1.06L10 11.06l-4.72 4.72a.75.75 0 1 1-1.06-1.06L8.94 10 4.22 5.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd" /></svg>
        </button>
    </div>
@endif
