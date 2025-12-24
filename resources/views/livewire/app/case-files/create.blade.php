<div class="max-h-[95%] w-full max-w-6xl overflow-y-auto bg-white">
    <div class="grid grid-cols-3 border-b-2 border-gray-300 p-4">
        <h3>Create Case File</h3>
        <div class="col-span-2 flex justify-end">
            <button x-on:click="sendCaseFile = false"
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
    <div class="grid gap-4 p-4 md:grid-cols-2">
        <div class="flex flex-col gap-4 border-r-2 border-gray-300 pr-4">
            <div class="flex flex-col gap-2">
                <label for="category">Category</label>
                <select id="category"
                        wire:model="category"
                        required
                        class="w-full rounded border p-2">
                    <option value="">Select Category</option>
                    @foreach ($this->categories as $cat)
                        <option value="{{ $cat->value }}">{{ $cat->label() }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex flex-col gap-2">
                <label for="remand_application_number">Charge/Remand Application
                    Number</label>
                <input type="text"
                       id="remand_application_number"
                       wire:model="remand_application_number"
                       required=""
                       class="w-full rounded border p-2"
                       value="">
            </div>
            <div class="flex flex-col gap-2">
                <label for="ccr_number">CCR Number</label>
                <input type="text"
                       id="ccr_number"
                       wire:model="ccr_number"
                       required=""
                       class="w-full rounded border p-2"
                       value="">
            </div>
            @include('livewire.components.party-manager')
            <div class="flex flex-col gap-2">
                <x-forms.multi-text-area name="offences"
                                         label="Alleged Offences"
                                         placeholder="Type and click Add Offence or Enter Key"
                                         button="Add Offence" />
            </div>
        </div>
        <div class="flex flex-col gap-6">
            <div class="flex flex-col gap-2">
                <x-forms.multi-input name="section_of_law"
                                     label="Section(s) Of Law" />
            </div>
            <div class="flex flex-col gap-2">
                <label for="magistrate_name">Magistrate Name</label>
                <input type="text"
                       id="magistrate_name"
                       wire:model="magistrate_name"
                       required=""
                       class="w-full rounded border p-2"
                       value="">
            </div>
            <div class="flex flex-col gap-2">
                <label for="court_name">Court Name</label>
                <input type="text"
                       id="court_name"
                       wire:model="court_name"
                       required=""
                       class="w-full rounded border p-2"
                       value="">
            </div>
            <div class="flex flex-col gap-2">
                <label for="court_number">Court Number</label>
                <input type="text"
                       id="court_number"
                       wire:model="court_number"
                       required=""
                       class="w-full rounded border p-2"
                       value="">
            </div>
            <div class="flex flex-col gap-2">
                <label for="magisterial_district">Magisterial District</label>
                <input type="text"
                       id="magisterial_district"
                       wire:model="magisterial_district"
                       required=""
                       class="w-full rounded border p-2"
                       value="">
            </div>
            <div class="flex flex-col gap-2">
                <label for="date_forwarded_to_dpp">Date Sent to Chief
                    Registrar</label>
                <input type="date"
                       id="date_received"
                       wire:model="date_sent"
                       required=""
                       class="w-full rounded border p-2"
                       max="{{ now()->toDateString() }}"
                       value="">
            </div>
            <button type="button"
                    wire:click='create'
                    wire:loading.class='animate-pulse'
                    wire:target='create'
                    class="btn2 md:w-full">
                <span wire:loading.remove
                      wire:target='create'>Send Case File</span>
                <span wire:loading
                      wire:target='create'>Sending...</span>
            </button>
        </div>
    </div>
</div>
