@props(['application'])

@if (! $application->status->isTerminal())
    <div x-data="{ open: false }" class="border-t border-slate-100 pt-5 dark:border-slate-800">
        <button
            type="button"
            x-on:click="open = true"
            class="inline-flex min-h-11 items-center justify-center rounded-lg border border-red-200 bg-white px-4 text-sm font-semibold text-red-700 transition hover:bg-red-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-600 focus-visible:ring-offset-2 dark:border-red-900 dark:bg-slate-900 dark:text-red-300 dark:hover:bg-red-950/40 dark:focus-visible:ring-offset-slate-900"
        >
            {{ __('Withdraw application') }}
        </button>

        <div
            x-cloak
            x-show="open"
            x-on:keydown.escape.window="open = false"
            x-on:click.self="open = false"
            class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/50 p-4"
        >
            <section
                role="dialog"
                aria-modal="true"
                aria-labelledby="withdraw-title-{{ $application->id }}"
                class="w-full max-w-lg rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900 sm:p-6"
            >
                <h2 id="withdraw-title-{{ $application->id }}" class="text-lg font-bold text-slate-900 dark:text-white">{{ __('Withdraw this application?') }}</h2>
                <p class="mt-2 text-sm text-slate-600 dark:text-slate-300">{{ __('This action cannot be undone. You may reapply later if the job is still open.') }}</p>

                <form method="POST" action="{{ route('applications.withdraw', $application) }}" class="mt-5 space-y-4">
                    @csrf
                    <div>
                        <label for="withdraw-reason-{{ $application->id }}" class="mb-1.5 block text-sm font-medium text-slate-700 dark:text-slate-300">{{ __('Reason (optional)') }}</label>
                        <textarea
                            id="withdraw-reason-{{ $application->id }}"
                            name="reason"
                            maxlength="1000"
                            rows="3"
                            class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 focus-visible:ring-offset-2 dark:border-slate-700 dark:bg-slate-950 dark:text-white dark:focus-visible:ring-offset-slate-900"
                        >{{ old('reason') }}</textarea>
                        @error('reason')
                            <p role="alert" class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                    @error('application')
                        <p role="alert" class="text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror

                    <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                        <button
                            type="button"
                            x-on:click="open = false"
                            class="inline-flex min-h-11 items-center justify-center rounded-lg border border-slate-300 bg-white px-4 text-sm font-semibold text-slate-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200"
                        >
                            {{ __('Cancel') }}
                        </button>
                        <button
                            type="submit"
                            class="inline-flex min-h-11 items-center justify-center rounded-lg bg-red-700 px-4 text-sm font-semibold text-white transition hover:bg-red-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-600 focus-visible:ring-offset-2 dark:bg-red-600 dark:hover:bg-red-500 dark:focus-visible:ring-offset-slate-900"
                        >
                            {{ __('Confirm withdrawal') }}
                        </button>
                    </div>
                </form>
            </section>
        </div>
    </div>
@endif
