<x-layouts::app :title="__('My Resume')">
    <div class="mx-auto w-full max-w-4xl space-y-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-bold tracking-wider text-sky-700 uppercase dark:text-sky-400">{{ __('My Profile') }}</p>
                <h1 class="mt-1 text-2xl font-bold tracking-tight text-slate-900 dark:text-white">{{ __('My Resume') }}</h1>
                <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">{{ __('Keep your resume up to date for job applications.') }}</p>
            </div>

            <a
                href="{{ route('profile.edit') }}"
                wire:navigate
                class="inline-flex min-h-11 items-center justify-center rounded-lg border border-slate-300 bg-white px-4 text-xs font-semibold text-slate-700 transition hover:bg-slate-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200 dark:hover:bg-slate-800 sm:min-h-9"
            >
                {{ __('Back to My Profile') }}
            </a>
        </div>

        <x-flash-toast :success="session('status')" :error="$errors->any() ? $errors->first() : null" />

        <div class="grid gap-5 md:grid-cols-2">
            @if ($resume)
                <section class="flex flex-col justify-between space-y-4 rounded-xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                    <div class="space-y-3">
                        <h2 class="text-base font-bold text-slate-900 dark:text-white">{{ __('Current resume') }}</h2>
                        <p class="truncate text-sm font-medium text-slate-800 dark:text-slate-200">{{ $resume->original_name }}</p>

                        <dl class="grid grid-cols-2 gap-3 border-t border-slate-100 pt-3 text-sm dark:border-slate-800">
                            <div>
                                <dt class="text-xs text-slate-500 dark:text-slate-400">{{ __('File size') }}</dt>
                                <dd class="mt-1 font-medium text-slate-900 dark:text-slate-100">{{ number_format($resume->file_size / 1024, 1) }} KB</dd>
                            </div>
                            <div>
                                <dt class="text-xs text-slate-500 dark:text-slate-400">{{ __('Uploaded') }}</dt>
                                <dd class="mt-1 font-medium text-slate-900 dark:text-slate-100">{{ $resume->updated_at?->format('M j, Y') }}</dd>
                            </div>
                        </dl>
                    </div>

                    <div class="flex flex-wrap items-center gap-3 pt-2">
                        <flux:button
                            :href="route('resume.view')"
                            target="_blank"
                            rel="noopener noreferrer"
                            variant="outline"
                        >
                            {{ $resume->file_type->value === 'pdf' ? __('View resume') : __('Open resume') }}
                        </flux:button>
                        <flux:button :href="route('resume.download')" variant="outline">
                            {{ __('Download resume') }}
                        </flux:button>
                    </div>
                    @if ($resume->file_type->value !== 'pdf')
                        <p class="text-xs text-slate-500 dark:text-slate-400">
                            {{ __('DOCX files download because browsers cannot display them directly.') }}
                        </p>
                    @endif
                </section>
            @else
                <div class="rounded-xl border border-dashed border-slate-300 bg-white p-6 text-sm text-slate-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300">
                    {{ __('You have not uploaded a resume yet.') }}
                </div>
            @endif

            <section class="space-y-4 rounded-xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <div>
                    <h2 class="text-base font-bold text-slate-900 dark:text-white">{{ $resume ? __('Replace resume') : __('Upload resume') }}</h2>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">{{ __('PDF or DOCX, up to 5 MB.') }}</p>
                </div>

                <form method="POST" action="{{ route('resume.store') }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf

                    <div>
                        <label for="resume-file" class="mb-2 block text-xs font-semibold text-slate-700 dark:text-slate-300">
                            {{ __('Resume file') }}
                        </label>
                        <input
                            id="resume-file"
                            name="file"
                            type="file"
                            accept=".pdf,.docx,application/pdf,application/vnd.openxmlformats-officedocument.wordprocessingml.document"
                            required
                            class="block w-full rounded-lg border border-slate-300 bg-slate-50 p-1.5 text-sm text-slate-700 file:me-3 file:rounded-md file:border-0 file:bg-slate-900 file:px-3 file:py-2 file:text-xs file:font-semibold file:text-white hover:file:bg-slate-800 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:file:bg-sky-700 dark:hover:file:bg-sky-600"
                        >
                        @error('file')
                            <p role="alert" class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <flux:button type="submit" variant="primary">
                        {{ $resume ? __('Replace resume') : __('Upload resume') }}
                    </flux:button>
                </form>
            </section>
        </div>
    </div>
</x-layouts::app>
