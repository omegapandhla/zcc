<x-layouts::app :title="__('Dashboard')">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
        <div class="grid auto-rows-min gap-4 md:grid-cols-2">
            <div
                class="relative aspect-video overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700">
                <img src="{{ asset('images/bishop.jpeg') }}" alt="Dashboard Placeholder"
                    class="absolute inset-0 w-full h-full object-cover opacity-50" />

            </div>
            <div
                class="relative aspect-video overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700">
                <img src="{{ asset('images/mbungano.jpeg') }}" alt="Dashboard Placeholder"
                    class="absolute inset-0 w-full h-full object-cover opacity-50" />
            </div>

        </div>
        <div
            class="relative h-full flex-1 overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700">
            <livewire:mbungano-analysis />
        </div>
    </div>
</x-layouts::app>
