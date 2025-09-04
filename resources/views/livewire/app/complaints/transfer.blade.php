<div x-data="{
    modalIsOpen: false,
    complaint: null,
    setComplaint(value){
    this.complaint = value;
    },
    getComplaint(){
    return this.complaint;
    }
    }">
    <div x-on:transfer_initiated.window="modalIsOpen = true, setComplaint($event.detail.id)"
        x-on:complaint_transferred.window="modalIsOpen = false" x-cloak x-show="modalIsOpen"
        x-transition.opacity.duration.200ms x-trap.inert.noscroll="modalIsOpen"
        x-on:keydown.esc.window="modalIsOpen = false" x-on:click.self="modalIsOpen = false"
        class="fixed inset-0 z-50 flex items-end justify-center bg-black/20 p-4 pb-8 backdrop-blur-md sm:items-center lg:p-8"
        role="dialog" aria-modal="true" aria-labelledby="defaultModalTitle">
        <!-- Modal Dialog -->
        <x-card class="min-w-sm sm:min-w-lg">
            <x-slot name="title" class="!font-bold">
                <h3>Transfer Complaint</h3>
            </x-slot>
            <x-select wire:model='recipient' label="Select the division to assign the case to"
                placeholder="Select Division" :options="$this->users" option-label="name" option-value="id"
                option-description="description" />
            <x-slot name="footer" class="flex items-center justify-between">
                <x-button x-on:click="modalIsOpen = false" label="Delete" flat />

                <x-button wire:click='transfer(getComplaint())' label="Transfer" primary spinner />
            </x-slot>
        </x-card>
        {{-- <div x-show="modalIsOpen"
            x-transition:enter="transition ease-out duration-200 delay-100 motion-reduce:transition-opacity"
            x-transition:enter-start="opacity-0 scale-50" x-transition:enter-end="opacity-100 scale-100"
            class="flex max-w-xl flex-col gap-4 overflow-hidden rounded-lg border border-slate-300 bg-white text-slate-700 dark:border-slate-700 dark:bg-slate-800 dark:text-slate-300">
            <!-- Dialog Header -->
            <div
                class="flex items-center justify-between border-b border-slate-300 bg-slate-100/60 p-4 dark:border-slate-700 dark:bg-slate-900/20">
                <h3 id="defaultModalTitle" class="font-semibold tracking-wide text-black dark:text-white">Transfer
                    Complaint
                </h3>
                <button x-on:click="modalIsOpen = false" aria-label="close modal">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" stroke="currentColor"
                        fill="none" stroke-width="1.4" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <!-- Dialog Body -->
            <div class="px-4 py-8 w-full min-w-lg sm:w-lg">

            </div>
            <!-- Dialog Footer -->
            <div
                class="flex flex-col-reverse justify-between gap-2 border-t border-slate-300 bg-slate-100/60 p-4 dark:border-slate-700 dark:bg-slate-900/20 sm:flex-row sm:items-center md:justify-end">
                <button x-on:click="modalIsOpen = false" type="button"
                    class="whitespace-nowrap rounded-lg px-4 py-2 text-center text-sm font-medium tracking-wide text-slate-700 transition hover:opacity-75 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700 active:opacity-100 active:outline-offset-0 dark:text-slate-300 dark:focus-visible:outline-blue-400">Cancel</button>
                <button x-on:click="modalIsOpen = false, $wire.transfer(getComplaint())" type="button"
                    class="whitespace-nowrap flex items-center space-x-2 rounded-lg bg-blue-700 border border-blue-700 dark:border-blue-400 px-4 py-2 text-center text-sm font-medium tracking-wide text-slate-100 transition hover:opacity-75 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-700 active:opacity-100 active:outline-offset-0 dark:bg-blue-400 dark:text-black dark:focus-visible:outline-blue-400">
                    <span wire:loading>Transferring...</span>
                    <span wire:loading.remove>Transfer</span>
                    <svg wire:loading xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true"
                        class="size-5 fill-slate-50 motion-safe:animate-spin dark:fill-slate-300">
                        <path d="M12,1A11,11,0,1,0,23,12,11,11,0,0,0,12,1Zm0,19a8,8,0,1,1,8-8A8,8,0,0,1,12,20Z"
                            opacity=".25" />
                        <path
                            d="M10.14,1.16a11,11,0,0,0-9,8.92A1.59,1.59,0,0,0,2.46,12,1.52,1.52,0,0,0,4.11,10.7a8,8,0,0,1,6.66-6.61A1.42,1.42,0,0,0,12,2.69h0A1.57,1.57,0,0,0,10.14,1.16Z" />
                    </svg>
                </button>
            </div>
        </div> --}}
    </div>
</div>