<div class="flex h-full flex-col gap-4 p-4 md:gap-6 md:p-6">
    <div class="col-spn-2 h-max bg-white shadow">
        <div class="border-b-2 border-gray-300 p-4">
            <h3 class="text-xl font-semibold">Create Court Case</h3>
        </div>
        <x-layouts.errors />
        <form wire:submit.prevent='create'
              class="grid grid-cols-2 gap-4 p-4">
            <div class="flex flex-col gap-4">
                <div class="flex flex-col gap-2">
                    <label for="magistrate_name"
                           class="font-medium">Name of Magistrate</label>
                    <input type="text"
                           wire:model="magistrate_name"
                           class="rounded border border-gray-300 p-2"
                           required=""
                           placeholder="Enter Magistrate Name"
                           value="" />
                </div>
                <div class="flex flex-col gap-2">
                    <label for="court_name"
                           class="font-medium">Name of Court</label><input type="text"
                           wire:model="court_name"
                           placeholder="Enter Court Name"
                           class="w-full rounded border border-gray-300 p-2"
                           required=""
                           value="" />
                </div>
                <div class="flex flex-col gap-2">
                    <label for="court_number"
                           class="font-medium">Court Number</label><input type="text"
                           wire:model="court_number"
                           placeholder="Enter Court Number"
                           class="w-full rounded border border-gray-300 p-2"
                           required=""
                           value="" />
                </div>
                <div class="flex flex-col gap-2">
                    <label for="magisterial_district"
                           class="font-medium">Magisterial District</label><input type="text"
                           wire:model="magisterial_district"
                           class="rounded border border-gray-300 p-2"
                           required=""
                           placeholder="Enter Magisterial District"
                           value="" />
                </div>
                <div class="flex flex-col gap-2">
                    <x-select required
                              label="Quarter Covered"
                              placeholder="Select Quarter"
                              :options="$this->quarters"
                              option-label="name"
                              option-value="id"
                              wire:model='quarter' />
                </div>
                <div class="flex flex-col gap-2">
                    <label for="case_number"
                           class="font-medium">Charge Number</label><input type="text"
                           wire:model="charge_number"
                           placeholder="Enter Charge number"
                           class="rounded border border-gray-300 p-2"
                           required=""
                           value="" />
                </div>
                <livewire:components.party-linker :parties="$parties" />
            </div>
            <div class="flex flex-col gap-4">
                <div class="flex flex-col gap-2"><label for="alleged_offence">Alleged Offence(s)</label>
                    <div class="z-4 relative">
                        <x-select wire:model='offences'
                                  placeholder="Search or Select offence(s)"
                                  :async-data="route('api.offences')"
                                  option-label="name"
                                  option-value="id"
                                  option-description="section"
                                  multiselect>
                            <x-slot name="afterOptions"
                                    class="flex flex-col justify-center p-2"
                                    x-show="displayOptions.length === 0">
                                <span class="mb-1 text-sm"
                                      x-html="`Create Offence <b>${search}</b>?`"></span>
                                <livewire:app.offences.create x-bind:name="search" />
                            </x-slot>
                        </x-select>
                    </div>
                </div>
                {{-- <div class="flex flex-col gap-2">
                    <x-forms.multi-input name="alleged_offence"
                                         placeholder="Alleged Offence(s)"
                                         label="Alleged Offence(s)" />
                </div> --}}
                <x-forms.multi-input name="section_of_law"
                                     placeholder="Full Name of Sections"
                                     label="Section(s) of The Law" />
                <div class="flex flex-col gap-2">
                    <label for="date_of_filing"
                           class="font-medium">Date of Filing</label><input type="date"
                           max="{{ date('Y-m-d') }}"
                           wire:model="date_of_filling"
                           class="rounded border border-gray-300 p-2"
                           required=""
                           value="" />
                </div>
                <div class="flex flex-col gap-2">
                    <label for="date_assigned"
                           class="font-medium">Date Assigned To Court</label><input type="date"
                           max="{{ date('Y-m-d') }}"
                           wire:model="date_assigned"
                           class="rounded border border-gray-300 p-2"
                           required=""
                           value="" />
                </div>
                <div class="flex flex-col gap-2">
                    <label for="date_of_arraignment"
                           class="font-medium">Date of Arraignment</label><input type="date"
                           {{-- max="{{ date('Y-m-d') }}" --}}
                           wire:model="date_of_arraignment"
                           class="rounded border border-gray-300 p-2"
                           required=""
                           value="" />
                </div>
                <div class="flex flex-col gap-2">
                    <x-select required
                              label="Bail Status"
                              placeholder="Select Bail Status"
                              :options="$this->bailStatuses"
                              option-label="name"
                              option-value="id"
                              wire:model='bail_status' />
                </div>
                <div class="flex flex-col gap-2">
                    <x-select required
                              label="Case Category"
                              placeholder="Select category"
                              :options="$this->categories"
                              option-label="name"
                              option-value="id"
                              wire:model='case_category' />
                </div>
                <div class="relative flex flex-col gap-2">
                    <x-select required
                              label="Place of Detention"
                              placeholder="Select of Detention"
                              :options="$this->detentionCenters"
                              option-label="name"
                              option-value="id"
                              wire:model='place_of_detention' />
                </div>
                <div class="flex flex-col gap-2">
                    <label for="place_of_detention"
                           class="font-medium">Next Adjourn Date</label><input type="date"
                           {{-- max="{{ date('Y-m-d') }}" --}}
                           wire:model="next_adjourn_date"
                           class="rounded border border-gray-300 p-2"
                           required=""
                           value="" />
                </div>
                <div class="flex flex-col gap-2">
                    <x-select required
                              label="Status"
                              placeholder="Select Status"
                              :options="$this->statuses"
                              option-label="name"
                              option-value="id"
                              wire:model='status' />
                </div>
                <div class="flex flex-col gap-2">
                    <label for="place_of_detention"
                           class="font-medium">Date Disposed</label>
                    <input type="date"
                           max="{{ date('Y-m-d') }}"
                           wire:model="date_disposed"
                           class="rounded border border-gray-300 p-2"
                           required=""
                           value="" />
                </div>
            </div>
            <div class="col-span-2">
                <button wire:loading.class='animate-pulse'
                        wire:target='create'
                        type="submit"
                        class="w-full rounded bg-blue-950 p-4 text-white transition-colors hover:bg-blue-900">
                    <span wire:loading.remove
                          wire:target='create'>Create Court Case</span>
                    <span wire:loading
                          wire:target='create'>Creating...</span>
                </button>
            </div>
        </form>
    </div>
</div>
