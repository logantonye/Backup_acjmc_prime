<div x-data="{isOpen: false}">
    <div x-on:show-notification.window="isOpen = true" x-cloak x-show="isOpen"
        x-transition:enter="transition ease-out duration-300" x-transition:enter-start="transform translate-x-full"
        x-transition:enter-end="transform translate-x-0" x-transition:leave="transition ease-in duration-300"
        x-transition:leave-start="transform translate-x-0" x-transition:leave-end="transform translate-x-full"
        class="fixed z-50 top-0 left-0 h-full w-full bg-black/50 grid lg:grid-cols-4 transition" role="dialog"
        tabindex="-1" aria-modal="true">
        <div class="col-span-3 hidden lg:block " aria-hidden="true"></div>
        <div x-on:click.away="isOpen = false" class="bg-white flex flex-col duration-300 ease-out">
            <div class="p-4 flex justify-between items-center w-full bg-blue-950 relative">
                <h3 class="text-xl text-white">Notifications</h3>
                <button x-on:click="isOpen = false" class="p-2 aspect-square rounded bg-white">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" aria-hidden="true" data-slot="icon" class="h-5 cursor-pointer">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="m5.25 4.5 7.5 7.5-7.5 7.5m6-15 7.5 7.5-7.5 7.5"></path>
                    </svg>
                </button>
            </div>
            <ul class="bg-white rounded shadow w-full flex flex-col cursor-pointer h-full overflow-y-auto relative">
                @forelse ($notifications as $notification)
                <x-notification-card :notification="$notification" />
                @empty
                <li class="p-4 text-center text-gray-500">No notification found</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>