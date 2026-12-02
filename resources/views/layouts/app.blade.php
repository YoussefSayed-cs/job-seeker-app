<x-layouts::app.header :title="$title ?? null">
    <main class="w-full flex-1 bg-slate-50 dark:bg-slate-950">
        <div class="ui-page-enter mx-auto w-full max-w-7xl px-4 py-6 sm:px-6 lg:px-8 lg:py-8">
            {{ $slot }}
        </div>
    </main>
</x-layouts::app.header>
