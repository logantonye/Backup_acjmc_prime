<div class="md:p-6 p-4 flex flex-col gap-4 md:gap-6 h-full">
    <div class="bg-white shadow col-spn-2 h-max">
        <div class="border-b-2 border-gray-300 p-4">
            <h3 class="text-xl font-semibold">Create Court Case</h3>
        </div>
        <x-layouts.errors />
        <form wire:submit.prevent='create' class="p-4 grid grid-cols-2 gap-4">
            <div class="flex flex-col gap-4">
                <div class="flex flex-col gap-2">
                    <label for="magistrate_name" class="font-medium"
                        >Name of Magistrate</label
                    >
                    <input
                        type="text"
                        wire:model="magistrate_name"
                        class="p-2 border border-gray-300 rounded"
                        required=""
                        placeholder="Enter Magistrate Name"
                        value=""
                    />
                </div>
                <div class="flex flex-col gap-2">
                    <label for="court_name" class="font-medium"
                        >Name of Court</label
                    ><input
                        type="text"
                        wire:model="court_name"
                        placeholder="Enter Court Name"
                        class="p-2 border border-gray-300 rounded w-full"
                        required=""
                        value=""
                    />
                </div>
                <div class="flex flex-col gap-2">
                    <label for="court_number" class="font-medium"
                        >Court Number</label
                    ><input
                        type="text"
                        wire:model="court_number"
                        placeholder="Enter Court Number"
                        class="p-2 border border-gray-300 rounded w-full"
                        required=""
                        value=""
                    />
                </div>
                <div class="flex flex-col gap-2">
                    <label for="magisterial_district" class="font-medium"
                        >Magisterial District</label
                    ><input
                        type="text"
                        wire:model="magisterial_district"
                        class="p-2 border border-gray-300 rounded"
                        required=""
                        placeholder="Enter Magisterial District"
                        value=""
                    />
                </div>
                <div class="flex flex-col gap-2">
                    <x-select
                    required
                    label="Quarter Covered"
                    placeholder="Select Quarter"
                    :options="$this->quarters"
                    option-label="name"
                    option-value="id"
                    wire:model='quarter'
                    />
                </div>
                <div class="flex flex-col gap-2">
                    <label for="case_number" class="font-medium"
                        >Charge Number</label
                    ><input
                        type="text"
                        wire:model="charge_number"
                        placeholder="Enter Charge number"
                        class="p-2 border border-gray-300 rounded"
                        required=""
                        value=""
                    />
                </div>
                <div class="flex flex-col gap-2 relative">
                    Link Parties (Optional)
                    <div
                        class="border-dashed border grid grid-cols-4 gap-4 p-4 text-gray-400 relative"
                    >
                        <div class="col-span-4 text-sm text-gray-500 mb-2">
                            Linked Parties: 0
                        </div>
                        <button
                            class="border cursor-pointer h-20 w-80 flex justify-center items-center"
                            id="headlessui-menu-button-:r28:"
                            type="button"
                            aria-haspopup="menu"
                            aria-expanded="false"
                            data-headlessui-state=""
                        >
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                viewBox="0 0 24 24"
                                fill="currentColor"
                                aria-hidden="true"
                                data-slot="icon"
                                class="h-6"
                            >
                                <path
                                    fill-rule="evenodd"
                                    d="M12 3.75a.75.75 0 0 1 .75.75v6.75h6.75a.75.75 0 0 1 0 1.5h-6.75v6.75a.75.75 0 0 1-1.5 0v-6.75H4.5a.75.75 0 0 1 0-1.5h6.75V4.5a.75.75 0 0 1 .75-.75Z"
                                    clip-rule="evenodd"
                                ></path>
                            </svg>
                        </button>
                    </div>
                    <div
                        class="p-4 border-4 text-amber-500 bg-amber-100 border-amber-500 text-sm"
                    >
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke-width="1.5"
                            stroke="currentColor"
                            aria-hidden="true"
                            data-slot="icon"
                            class="h-4 inline"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z"
                            ></path>
                        </svg>
                        You can link Parties from cases instead of trying to
                        create them again. You can also create entirely new
                        Parties
                    </div>
                </div>
            </div>
            <div class="flex flex-col gap-4">
                <div class="flex flex-col gap-2">
                    <x-forms.multi-input
                        name="alleged_offence"
                        placeholder="Alleged Offence(s)"
                        label="Alleged Offence(s)" />
                </div>
                <x-forms.multi-input
                name="section_of_law"
                placeholder="Full Name of Sections"
                label="Section(s) of The Law" />
                <div class="flex flex-col gap-2">
                    <label for="date_of_filing" class="font-medium"
                        >Date of Filing</label
                    ><input
                        type="date"
                        max="{{ date('Y-m-d') }}"
                        wire:model="date_of_filling"
                        class="p-2 border border-gray-300 rounded"
                        required=""
                        value=""
                    />
                </div>
                <div class="flex flex-col gap-2">
                    <label for="date_assigned" class="font-medium"
                        >Date Assigned To Court</label
                    ><input
                        type="date"
                        max="{{ date('Y-m-d') }}"
                        wire:model="date_assigned"
                        class="p-2 border border-gray-300 rounded"
                        required=""
                        value=""
                    />
                </div>
                <div class="flex flex-col gap-2">
                    <label for="date_of_arraignment" class="font-medium"
                        >Date of Arraignment</label
                    ><input
                        type="date"
                        max="{{ date('Y-m-d') }}"
                        wire:model="date_of_arraignment"
                        class="p-2 border border-gray-300 rounded"
                        required=""
                        value=""
                    />
                </div>
                <div class="flex flex-col gap-2">
                    <x-select
                    required
                    label="Bail Status"
                    placeholder="Select Bail Status"
                    :options="$this->bailStatuses"
                    option-label="name"
                    option-value="id"
                    wire:model='bail_status'
                    />
                </div>
                <div class="flex flex-col gap-2">
                     <x-select
                     required
                    label="Case Category"
                    placeholder="Select category"
                    :options="$this->categories"
                    option-label="name"
                    option-value="id"
                    wire:model='case_category'
                    />
                </div>
                <div class="flex flex-col gap-2 relative">
                    <x-select
                    required
                    label="Place of Detention"
                    placeholder="Select of Detention"
                    :options="$this->detentionCenters"
                    option-label="name"
                    option-value="id"
                    wire:model='place_of_detention'
                    />
                </div>
                <div class="flex flex-col gap-2">
                    <label for="place_of_detention" class="font-medium"
                        >Next Adjourn Date</label
                    ><input
                        type="date"
                        max="{{ date('Y-m-d') }}"
                        wire:model="next_adjourn_date"
                        class="p-2 border border-gray-300 rounded"
                        required=""
                        value=""
                    />
                </div>
                <div class="flex flex-col gap-2">
                    <x-select
                    required
                    label="Status"
                    placeholder="Select Status"
                    :options="$this->statuses"
                    option-label="name"
                    option-value="id"
                    wire:model='status'
                    />
                </div>
                <div class="flex flex-col gap-2">
                    <label for="place_of_detention" class="font-medium"
                        >Date Disposed</label
                    >
                    <input
                        type="date"
                        max="{{ date('Y-m-d') }}"
                        wire:model="date_disposed"
                        class="p-2 border border-gray-300 rounded"
                        required=""
                        value=""
                    />
                </div>
            </div>
            <div class="col-span-2">
                <button
                wire:loading.class='animate-pulse' wire:target='create'
                    type="submit"
                    class="w-full p-4 bg-blue-950 text-white rounded hover:bg-blue-900 transition-colors"
                >
                    <span wire:loading.remove wire:target='create'>Create Court Case</span>
                    <span wire:loading wire:target='create'>Creating...</span>
                </button>
            </div>
        </form>
    </div>
</div>
