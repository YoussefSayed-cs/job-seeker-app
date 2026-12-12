<section class="w-full">
    @include('partials.settings-heading')

    <flux:heading level="2" class="sr-only">{{ __('Profile settings') }}</flux:heading>

    <x-settings.layout :heading="__('Personal Information')" :subheading="__('Keep your contact details and profile photo up to date for employers.')">
        @php
            $user = auth()->user();
            $isJobSeeker = $user?->role === \Shagalni\Shared\Enums\UserRole::JobSeeker;
            $resume = $isJobSeeker ? $user->resume()->first() : null;
        @endphp

        <x-flash-toast :success="session('status')" :error="$errors->any() ? $errors->first() : null" />

        <!-- Profile Picture -->
        <div class="flex flex-col gap-4 border-b border-slate-100 pb-6 dark:border-slate-800 sm:flex-row sm:items-center" x-data>
            <input
                x-ref="profilePicture"
                type="file"
                wire:model="profilePicture"
                accept="image/png,image/jpeg,image/webp"
                class="hidden"
            >

            <div class="flex size-16 shrink-0 items-center justify-center overflow-hidden rounded-full border border-slate-200 bg-slate-100 text-sm font-bold text-slate-700 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200">
                @if ($profilePicture?->isPreviewable())
                    <img src="{{ $profilePicture->temporaryUrl() }}" alt="{{ __('Profile picture preview') }}" class="size-full object-cover">
                @elseif ($user->profile_picture_url)
                    <img src="{{ $user->profile_picture_url }}" alt="{{ __('Profile picture') }}" class="size-full object-cover">
                @else
                    {{ collect(explode(' ', $user->full_name))->filter()->take(2)->map(fn ($part) => mb_substr($part, 0, 1))->implode('') }}
                @endif
            </div>

            <div class="min-w-0 flex-1">
                <div class="flex flex-wrap items-center gap-2">
                    @if ($profilePicture)
                        <flux:button
                            type="button"
                            variant="primary"
                            wire:click="updateProfilePicture"
                            wire:loading.attr="disabled"
                            wire:target="updateProfilePicture"
                        >
                            {{ __('Save photo') }}
                        </flux:button>
                        <flux:button type="button" variant="ghost" x-on:click="$wire.profilePicture = null; $refs.profilePicture.value = ''">
                            {{ __('Cancel') }}
                        </flux:button>
                    @else
                        <flux:button type="button" variant="outline" x-on:click="$refs.profilePicture.click()">
                            {{ __('Change photo') }}
                        </flux:button>

                        @if ($user->profile_picture)
                            <flux:button
                                type="button"
                                variant="ghost"
                                wire:click="removeProfilePicture"
                                wire:confirm="{{ __('Are you sure you want to remove your profile picture?') }}"
                                wire:loading.attr="disabled"
                                wire:target="removeProfilePicture"
                            >
                                {{ __('Remove') }}
                            </flux:button>
                        @endif
                    @endif
                </div>

                <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">{{ __('JPG, PNG or WebP, max 2 MB') }}</p>
                @error('profilePicture')
                    <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
                <p wire:loading wire:target="profilePicture" class="mt-2 text-sm text-slate-500 dark:text-slate-400">
                    {{ __('Preparing preview...') }}
                </p>
            </div>
        </div>

        <!-- Personal Details Form -->
        <form wire:submit="updateProfileInformation" class="mt-6 grid gap-5 md:grid-cols-2">
            <flux:input wire:model="full_name" :label="__('Full name')" type="text" required autofocus autocomplete="name" />

            <div>
                <flux:input wire:model="email" :label="__('Email')" type="email" required autocomplete="email" />
            </div>

            <flux:input wire:model="phone" :label="__('Phone number')" type="tel" required autocomplete="tel" />

            <div class="flex items-center gap-4 pt-1 md:col-span-2">
                <flux:button variant="primary" type="submit">{{ __('Save changes') }}</flux:button>
            </div>
        </form>

        @if ($this->hasUnverifiedEmail)
            <div class="mt-6 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900 dark:border-amber-800/80 dark:bg-amber-950/50 dark:text-amber-200">
                <p class="font-medium">{{ __('Your email address is unverified.') }}</p>

                <form method="POST" action="{{ route('verification.send') }}" class="mt-2">
                    @csrf
                    <button type="submit" class="inline-flex min-h-11 items-center font-semibold text-sky-800 underline underline-offset-2 hover:text-sky-950 dark:text-sky-300 dark:hover:text-sky-200 sm:min-h-0">
                        {{ __('Click here to re-send the verification email.') }}
                    </button>
                </form>
            </div>
        @endif

        <!-- Resume / CV Management (Job Seekers) -->
        @if ($isJobSeeker)
            <section id="resume-section" class="mt-10 border-t border-slate-200 pt-8 dark:border-slate-800">
                <div class="space-y-1">
                    <h3 class="text-base font-bold text-slate-900 dark:text-white">{{ __('Resume / CV Management') }}</h3>
                    <p class="text-sm text-slate-600 dark:text-slate-400">{{ __('Upload your resume once (PDF or DOCX, max 5 MB). Each application keeps a snapshot of the resume you applied with.') }}</p>
                </div>

                <div class="mt-5 grid gap-5 lg:grid-cols-2">
                    <!-- Current Resume Summary -->
                    <div class="flex flex-col justify-between rounded-xl border border-slate-200 bg-slate-50 p-5 shadow-sm dark:border-slate-800 dark:bg-slate-800/50">
                        @if ($resume)
                            <div class="space-y-3">
                                <div class="flex items-start gap-3">
                                    <span class="flex size-11 shrink-0 items-center justify-center rounded-lg border border-slate-200 bg-white text-sky-700 dark:border-slate-700 dark:bg-slate-900 dark:text-sky-400" aria-hidden="true">
                                        @if ($resume->file_type->value === 'pdf')
                                            <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M7 3.75h7.5L19 8.25v12A1.75 1.75 0 0 1 17.25 22h-10.5A1.75 1.75 0 0 1 5 20.25V5.5A1.75 1.75 0 0 1 6.75 3.75Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M14 4v5h5M8 15h2a1.5 1.5 0 0 0 0-3H8v6m6-6h1a3 3 0 0 1 0 6h-1v-6Zm-1 0v6" /></svg>
                                        @else
                                            <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M7 3.75h7.5L19 8.25v12A1.75 1.75 0 0 1 17.25 22h-10.5A1.75 1.75 0 0 1 5 20.25V5.5A1.75 1.75 0 0 1 6.75 3.75Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M14 4v5h5M8 13h8M8 16h8" /></svg>
                                        @endif
                                    </span>
                                    <div class="min-w-0 flex-1">
                                        <div class="flex flex-wrap items-center justify-between gap-2">
                                            <span class="text-xs font-bold tracking-wide text-sky-700 uppercase dark:text-sky-400">{{ __('Current Resume') }}</span>
                                            <span class="rounded-md border border-slate-200 bg-white px-2 py-0.5 text-[11px] font-semibold text-slate-700 uppercase dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">{{ $resume->file_type->value }}</span>
                                        </div>
                                        <p class="mt-1 truncate text-sm font-semibold text-slate-900 dark:text-white" title="{{ $resume->original_name }}">{{ $resume->original_name }}</p>
                                    </div>
                                </div>
                                <dl class="grid grid-cols-2 gap-3 border-t border-slate-200 pt-3 text-xs dark:border-slate-700">
                                    <div>
                                        <dt class="text-slate-500 dark:text-slate-400">{{ __('File size') }}</dt>
                                        <dd class="mt-0.5 font-medium text-slate-900 dark:text-slate-100">{{ number_format($resume->file_size / 1024, 1) }} KB</dd>
                                    </div>
                                    <div>
                                        <dt class="text-slate-500 dark:text-slate-400">{{ __('Last updated') }}</dt>
                                        <dd class="mt-0.5 font-medium text-slate-900 dark:text-slate-100">{{ $resume->updated_at?->format('M j, Y') }}</dd>
                                    </div>
                                </dl>
                            </div>

                            <div class="mt-4 flex flex-wrap gap-3 border-t border-slate-200 pt-3 dark:border-slate-700">
                                <a
                                    href="{{ route('resume.view') }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex min-h-11 items-center justify-center rounded-lg border border-slate-300 bg-white px-4 text-sm font-semibold text-slate-800 transition hover:border-sky-600 hover:text-sky-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-600 focus-visible:ring-offset-2 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100 dark:hover:border-sky-400 dark:hover:text-sky-300 dark:focus-visible:ring-offset-slate-900"
                                >
                                    {{ $resume->file_type->value === 'pdf' ? __('View resume') : __('Open resume') }}
                                </a>
                                <a
                                    href="{{ route('resume.download') }}"
                                    class="inline-flex min-h-11 items-center justify-center rounded-lg border border-slate-300 bg-white px-4 text-sm font-semibold text-slate-800 transition hover:border-sky-600 hover:text-sky-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-600 focus-visible:ring-offset-2 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100 dark:hover:border-sky-400 dark:hover:text-sky-300 dark:focus-visible:ring-offset-slate-900"
                                >
                                    {{ __('Download') }}
                                </a>
                            </div>
                            @if ($resume->file_type->value !== 'pdf')
                                <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">
                                    {{ __('DOCX files download because browsers cannot display them directly.') }}
                                </p>
                            @endif
                        @else
                            <div class="space-y-2">
                                <p class="text-sm font-semibold text-slate-900 dark:text-white">{{ __('No resume uploaded yet') }}</p>
                                <p class="text-xs leading-relaxed text-slate-600 dark:text-slate-400">
                                    {{ __('You need a current resume on file before applying for jobs.') }}
                                </p>
                            </div>
                        @endif
                    </div>

                    <!-- Upload / Replace Resume Form -->
                    <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                        <h4 class="text-sm font-bold text-slate-900 dark:text-white">
                            {{ $resume ? __('Replace current resume') : __('Upload your resume') }}
                        </h4>
                        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">{{ __('PDF or DOCX, max 5 MB') }}</p>

                        <form method="POST" action="{{ route('resume.store') }}" enctype="multipart/form-data" class="mt-4 space-y-4" x-data x-on:dragover.prevent x-on:drop.prevent="$refs.profileResume.files = $event.dataTransfer.files; $dispatch('resume-file-selected', $event.dataTransfer.files[0]?.name)">
                            @csrf

                            <div>
                                <label for="profile-resume-file" class="flex min-h-36 cursor-pointer flex-col items-center justify-center rounded-xl border-2 border-dashed border-slate-300 bg-slate-50 px-5 py-6 text-center transition hover:border-sky-500 hover:bg-sky-50/50 focus-within:ring-2 focus-within:ring-sky-600 dark:border-slate-700 dark:bg-slate-950 dark:hover:border-sky-500 dark:hover:bg-sky-950/20">
                                    <svg class="size-8 text-sky-700 dark:text-sky-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 16V4m0 0L7.5 8.5M12 4l4.5 4.5M4.75 15.5v3.75A1.75 1.75 0 0 0 6.5 21h11a1.75 1.75 0 0 0 1.75-1.75V15.5" /></svg>
                                    <span class="mt-3 text-sm font-semibold text-slate-800 dark:text-slate-200">{{ __('Drag and drop your resume, or browse files') }}</span>
                                    <span class="mt-1 text-xs text-slate-500 dark:text-slate-400">{{ __('PDF or DOCX, max 5 MB') }}</span>
                                </label>
                                <input
                                    id="profile-resume-file"
                                    x-ref="profileResume"
                                    name="file"
                                    type="file"
                                    accept=".pdf,.docx,application/pdf,application/vnd.openxmlformats-officedocument.wordprocessingml.document"
                                    required
                                    class="sr-only"
                                    x-on:change="$dispatch('resume-file-selected', $event.target.files[0]?.name)"
                                >
                                <p class="mt-2 text-center text-xs text-slate-600 dark:text-slate-400" x-on:resume-file-selected.window="$el.textContent = $event.detail || ''"></p>
                                @error('file')
                                    <p role="alert" class="mt-2 text-xs font-medium text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <button
                                type="submit"
                                class="inline-flex min-h-11 items-center justify-center rounded-lg bg-sky-700 px-4 text-sm font-semibold text-white transition hover:bg-sky-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-600 focus-visible:ring-offset-2 dark:bg-sky-600 dark:hover:bg-sky-500 dark:focus-visible:ring-offset-slate-900"
                            >
                                {{ $resume ? __('Replace resume') : __('Upload resume') }}
                            </button>
                        </form>
                    </div>
                </div>
            </section>
        @endif

        <!-- Account Lifecycle -->
        @if ($this->showDeleteUser)
            <section class="mt-10 space-y-5 rounded-xl border border-red-200 bg-white p-5 shadow-sm dark:border-red-900 dark:bg-slate-900 sm:p-6">
                <div class="border-b border-red-100 pb-4 dark:border-red-950">
                    <h3 class="text-base font-bold text-red-800 dark:text-red-300">{{ __('Danger zone') }}</h3>
                    <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">{{ __('Deactivate or request permanent deletion of your account.') }}</p>
                </div>
                <div class="space-y-5 divide-y divide-red-100 dark:divide-red-950 [&>*+*]:pt-5">
                    <livewire:settings.deactivate-account-form />
                    <livewire:settings.delete-user-form />
                </div>
            </section>
        @endif
    </x-settings.layout>
</section>
