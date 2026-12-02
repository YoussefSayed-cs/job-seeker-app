<div class="mx-auto flex w-full max-w-6xl flex-col gap-6 lg:flex-row lg:items-start">
    <aside class="w-full shrink-0 lg:w-60">
        <nav aria-label="{{ __('Profile sections') }}" class="flex flex-wrap gap-1.5 rounded-xl border border-slate-200 bg-white p-2 shadow-xs lg:flex-col">
            <a
                href="{{ route('profile.edit') }}"
                wire:navigate
                class="{{ request()->routeIs('profile.edit') ? 'bg-teal-50 text-teal-800 font-semibold' : 'text-slate-700 hover:bg-slate-50 font-medium' }} rounded-lg px-3 py-2 text-sm transition"
            >
                {{ __('Profile & Resume') }}
            </a>
            <a
                href="{{ route('security.edit') }}"
                wire:navigate
                class="{{ request()->routeIs('security.edit') ? 'bg-teal-50 text-teal-800 font-semibold' : 'text-slate-700 hover:bg-slate-50 font-medium' }} rounded-lg px-3 py-2 text-sm transition"
            >
                {{ __('Password & Security') }}
            </a>
            <a
                href="{{ route('appearance.edit') }}"
                wire:navigate
                class="{{ request()->routeIs('appearance.edit') ? 'bg-teal-50 text-teal-800 font-semibold' : 'text-slate-700 hover:bg-slate-50 font-medium' }} rounded-lg px-3 py-2 text-sm transition"
            >
                {{ __('Appearance') }}
            </a>
        </nav>
    </aside>

    <div class="min-w-0 flex-1 space-y-6">
        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-xs">
            <div class="border-b border-slate-100 pb-4">
                <h2 class="text-lg font-bold text-slate-900">{{ $heading ?? '' }}</h2>
                @if (filled($subheading ?? null))
                    <p class="mt-1 text-sm text-slate-600">{{ $subheading }}</p>
                @endif
            </div>

            <div class="mt-5">
                {{ $slot }}
            </div>
        </div>
    </div>
</div>
