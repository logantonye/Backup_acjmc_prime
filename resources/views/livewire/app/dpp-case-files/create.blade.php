<div class="max-h-[95%] w-full max-w-6xl overflow-y-auto bg-white">
    <div class="grid grid-cols-3 border-b-2 border-gray-300 p-4">
        <h3>Create DPP Case File</h3>
        <div class="col-span-2 flex justify-end">
            <button x-on:click="sendDppCaseFile = false"
                    type="button"
                    class=""><svg xmlns="http://www.w3.org/2000/svg"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke-width="1.5"
                     stroke="currentColor"
                     aria-hidden="true"
                     data-slot="icon"
                     class="h-6">
                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M6 18 18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
    </div>
    <x-layouts.errors />
    <form wire:submit.prevent='create'
          class="grid gap-4 p-4 md:grid-cols-2">
        <div class="flex flex-col gap-4 border-r-2 border-gray-300 pr-4">
            <div class="flex flex-col gap-2">
                <label for="ccr_number">CCR Number</label>
                <input type="text"
                       id="ccr_number"
                       wire:model="ccr_number"
                       required=""
                       class="w-full rounded border p-2"
                       value="">
            </div>
            <div class="flex flex-col gap-2">
                <label for="complainant_name">Complainant Name</label>
                <input type="text"
                       id="complainant_name"
                       wire:model="complainant_name"
                       required=""
                       class="w-full rounded border p-2"
                       value="">
            </div>
            <div class="flex flex-col gap-2">
                <label for="ipo_name">IPO Name</label>
                <input type="text"
                       id="ipo_name"
                       wire:model="ipo_name"
                       required=""
                       class="w-full rounded border p-2"
                       value="">
            </div>
        </div>
        <div class="flex flex-col gap-6">
            <div class="flex flex-col gap-2">
                <livewire:components.suspect-linker :suspects="$suspects" />
            </div>
            <button type="submit"
                    wire:loading.class='animate-pulse'
                    wire:target='create'
                    class="btn2 md:w-full">
                <span wire:loading.remove
                      wire:target='create'>Send DPP Case File</span>
                <span wire:loading
                      wire:target='create'>Sending...</span>
            </button>
        </div>
    </form>
</div>
