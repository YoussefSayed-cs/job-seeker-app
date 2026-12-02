<section class="w-full">
    @include('partials.settings-heading')

    <flux:heading level="2" class="sr-only">{{ __('Profile settings') }}</flux:heading>

    <x-settings.layout :heading="__('Personal Information')" :subheading="__('Keep your contact details and profile photo up to date for employers.')">
        @php
            $user = auth()->user();
            $isJobSeeker = $user?->role === \Shagalni\Shared\Enums\UserRole::JobSeeker;
            $resume = $isJobSeeker ? $user->resume()->first() : null;
        @endphp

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
        <form wire:submit="updateProfileInformation" class="mt-6 max-w-xl space-y-5">
            <flux:input wire:model="full_name" :label="__('Full name')" type="text" required autofocus autocomplete="name" />

            <div>
                <flux:input wire:model="email" :label="__('Email')" type="email" required autocomplete="email" />
            </div>

            <flux:input wire:model="phone" :label="__('Phone number')" type="tel" required autocomplete="tel" />

            <div class="flex items-center gap-4 pt-1">
                <flux:button variant="primary" type="submit">{{ __('Save changes') }}</flux:button>
            </div>
        </form>

        @if ($this->hasUnverifiedEmail)
            <div class="mt-6 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900 dark:border-amber-800/80 dark:bg-amber-950/50 dark:text-amber-200">
                <p class="font-medium">{{ __('Your email address is unverified.') }}</p>

                <form method="POST" action="{{ route('verification.send') }}" class="mt-2">
                    @csrf
                    <button type="submit" class="inline-flex min-h-11 items-center font-semibold text-teal-800 underline underline-offset-2 hover:text-teal-950 dark:text-teal-300 dark:hover:text-teal-200 sm:min-h-0">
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

                @if (session('status'))
                    <div role="status" class="mt-4 rounded-xl border border-teal-200 bg-teal-50 px-4 py-3 text-sm font-medium text-teal-900 dark:border-teal-800 dark:bg-teal-950/60 dark:text-teal-200">
                        {{ session('status') }}
                    </div>
                @endif

                <div class="mt-5 grid gap-5 lg:grid-cols-2">
                    <!-- Current Resume Summary -->
                    <div class="flex flex-col justify-between rounded-xl border border-slate-200 bg-slate-50 p-5 shadow-sm dark:border-slate-800 dark:bg-slate-800/50">
                        @if ($resume)
                            <div class="space-y-3">
                                <div class="flex items-start justify-between gap-2">
                                    <span class="text-xs font-bold tracking-wide text-teal-700 uppercase dark:text-teal-400">{{ __('Current Resume') }}</span>
                                    <span class="rounded-md border border-slate-200 bg-white px-2 py-0.5 text-[11px] font-semibold text-slate-700 uppercase dark:border-slate-700 dark:bg-slate-900 dark:text-slate-200">
                                        {{ $resume->file_type->value }}
                                    </span>
                                </div>
                                <p class="truncate text-sm font-semibold text-slate-900 dark:text-white" title="{{ $resume->original_name }}">
                                    {{ $resume->original_name }}
                                </p>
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

                            <div class="mt-4 border-t border-slate-200 pt-3 dark:border-slate-700">
                                <a
                                    href="{{ route('resume.download') }}"
                                    class="inline-flex min-h-11 items-center justify-center rounded-lg border border-slate-300 bg-white px-4 text-xs font-semibold text-slate-800 transition hover:border-teal-600 hover:text-teal-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100 dark:hover:border-teal-400 dark:hover:text-teal-300 sm:min-h-9"
                                >
                                    {{ __('Download current resume') }}
                                </a>
                            </div>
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
                        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">{{ __('Accepted formats: PDF, DOCX (up to 5 MB).') }}</p>

                        <form method="POST" action="{{ route('resume.store') }}" enctype="multipart/form-data" class="mt-4 space-y-4">
                            @csrf

                            <div>
                                <label for="profile-resume-file" class="mb-1.5 block text-xs font-semibold text-slate-700 dark:text-slate-300">
                                    {{ __('Choose file') }}
                                </label>
                                <input
                                    id="profile-resume-file"
                                    name="file"
                                    type="file"
                                    accept=".pdf,.docx,application/pdf,application/vnd.openxmlformats-officedocument.wordprocessingml.document"
                                    required
                                    class="block w-full rounded-lg border border-slate-300 bg-slate-50 p-1.5 text-xs text-slate-700 file:me-3 file:rounded-md file:border-0 file:bg-slate-900 file:px-3 file:py-2 file:text-xs file:font-semibold file:text-white hover:file:bg-slate-800 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-200 dark:file:bg-teal-700 dark:hover:file:bg-teal-600"
                                >
                                @error('file')
                                    <p role="alert" class="mt-2 text-xs font-medium text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <button
                                type="submit"
                                class="inline-flex min-h-11 items-center justify-center rounded-lg bg-teal-700 px-4 text-xs font-semibold text-white transition hover:bg-teal-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 focus-visible:ring-offset-2 dark:bg-teal-600 dark:hover:bg-teal-500 dark:focus-visible:ring-offset-slate-900 sm:min-h-9"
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
            <section class="mt-10 space-y-6 border-t border-slate-200 pt-8 dark:border-slate-800">
                <div>
                    <h3 class="text-base font-bold text-slate-900 dark:text-white">{{ __('Account Management') }}</h3>
                    <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">{{ __('Deactivate or request permanent deletion of your account.') }}</p>
                </div>
                <livewire:settings.deactivate-account-form />
                <livewire:settings.delete-user-form />
            </section>
        @endif
    </x-settings.layout>
</section>
