<div x-data="{isOpen: false}">
    <div x-on:show-notification.window="isOpen = true, console.log('event')" x-cloak x-show="isOpen"
        x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-300"
        x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
        class="fixed z-50 top-0 left-0 h-full w-full bg-black/50 grid lg:grid-cols-4" id="headlessui-dialog-:r7s:"
        role="dialog" tabindex="-1" aria-modal="true" data-headlessui-state="open" data-open="">
        <div class="col-span-3 hidden lg:block " aria-hidden="true" data-headlessui-state="open" data-open=""></div>
        <div x-on:click.away="isOpen = false" class="bg-white flex flex-col duration-300 ease-out"
            id="headlessui-dialog-panel-:r83:" data-headlessui-state="open" data-open="" style="">
            <div class="p-4 flex justify-between items-center w-full bg-blue-950 relative">
                <h3 class="text-xl text-white">Notifications</h3>
                <button x-on:click="isOpen = false" class="p-2 aspect-square rounded bg-white"><svg
                        xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" aria-hidden="true" data-slot="icon" class="h-5 cursor-pointer">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="m5.25 4.5 7.5 7.5-7.5 7.5m6-15 7.5 7.5-7.5 7.5"></path>
                    </svg></button>
            </div>
            <div class="flex border-b"><button
                    class="flex-1 p-4 text-center font-medium text-gray-500">Outgoing</button>
            </div>
            <ul class="bg-white rounded shadow w-full flex flex-col cursor-pointer h-full overflow-y-auto relative">
                <li class="p-4 text-center text-gray-500">No incoming notification found</li>
            </ul>
        </div>
    </div>
</div>