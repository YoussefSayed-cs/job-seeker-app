<div class="flex flex-col gap-6 lg:flex-row lg:items-start">
    <aside class="w-full shrink-0 lg:w-64">
        <nav
            aria-label="{{ __('Profile sections') }}"
            class="flex flex-nowrap gap-1.5 overflow-x-auto rounded-xl border border-slate-200 bg-white p-2 shadow-sm dark:border-slate-800 dark:bg-slate-900 lg:flex-col lg:overflow-visible"
        >
            <a
                href="{{ route('profile.edit') }}"
                wire:navigate
                class="{{ request()->routeIs('profile.edit') ? 'bg-teal-50 text-teal-700 font-semibold dark:bg-teal-950/60 dark:text-teal-300' : 'text-slate-700 hover:bg-slate-50 font-medium dark:text-slate-300 dark:hover:bg-slate-800' }} inline-flex min-h-11 shrink-0 items-center whitespace-nowrap rounded-lg px-3.5 text-sm transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 focus-visible:ring-offset-2 dark:focus-visible:ring-offset-slate-900 lg:min-h-10"
            >
                {{ __('Profile & Resume') }}
            </a>
            <a
                href="{{ route('security.edit') }}"
                wire:navigate
                class="{{ request()->routeIs('security.edit') ? 'bg-teal-50 text-teal-700 font-semibold dark:bg-teal-950/60 dark:text-teal-300' : 'text-slate-700 hover:bg-slate-50 font-medium dark:text-slate-300 dark:hover:bg-slate-800' }} inline-flex min-h-11 shrink-0 items-center whitespace-nowrap rounded-lg px-3.5 text-sm transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 focus-visible:ring-offset-2 dark:focus-visible:ring-offset-slate-900 lg:min-h-10"
            >
                {{ __('Password & Security') }}
            </a>
            <a
                href="{{ route('appearance.edit') }}"
                wire:navigate
                class="{{ request()->routeIs('appearance.edit') ? 'bg-teal-50 text-teal-700 font-semibold dark:bg-teal-950/60 dark:text-teal-300' : 'text-slate-700 hover:bg-slate-50 font-medium dark:text-slate-300 dark:hover:bg-slate-800' }} inline-flex min-h-11 shrink-0 items-center whitespace-nowrap rounded-lg px-3.5 text-sm transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-teal-600 focus-visible:ring-offset-2 dark:focus-visible:ring-offset-slate-900 lg:min-h-10"
            >
                {{ __('Appearance') }}
            </a>
        </nav>
    </aside>

    <div class="min-w-0 flex-1 space-y-6">
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <div class="border-b border-slate-100 pb-4 dark:border-slate-800">
                <h2 class="text-lg font-bold text-slate-900 dark:text-white">{{ $heading ?? '' }}</h2>
                @if (filled($subheading ?? null))
                    <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">{{ $subheading }}</p>
                @endif
            </div>

            <div class="mt-5">
                {{ $slot }}
            </div>
        </div>
    </div>
</div>
