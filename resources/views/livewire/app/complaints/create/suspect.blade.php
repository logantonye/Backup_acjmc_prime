<div x-data="{levelStep: 1}" class="max-w-4xl w-full bg-white max-h-[95%] min-h-[40%] overflow-y-auto">
    <div class="grid grid-cols-3 border-b-2 p-4 sticky top-0 bg-white">
        <h3>Suspect Info</h3>
        <div class="flex justify-center items-center gap-2">
            <template x-for="i in 4" :key="i">
                <button x-on:click="levelStep = i" class="h-4 w-4 rounded-full"
                    :class="levelStep === i ? 'bg-blue-950' : 'bg-gray-300'" :aria-label="'Page ' + i">
                </button>
            </template>
        </div>
        <div class="flex justify-end">
            <button x-on:click="suspect = false" type="button" class=""><svg xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" data-slot="icon" class="h-6">
                    <path fill-rule="evenodd"
                        d="M5.47 5.47a.75.75 0 0 1 1.06 0L12 10.94l5.47-5.47a.75.75 0 1 1 1.06 1.06L13.06 12l5.47 5.47a.75.75 0 1 1-1.06 1.06L12 13.06l-5.47 5.47a.75.75 0 0 1-1.06-1.06L10.94 12 5.47 6.53a.75.75 0 0 1 0-1.06Z"
                        clip-rule="evenodd"></path>
                </svg></button>
        </div>
    </div>
    <x-layouts.errors />
    {{-- Level 1 --}}
    <div x-cloak x-show="levelStep ==1" class="p-4 grid md:grid-cols-2 gap-4">
        <input wire:model='first_name' type="text" placeholder="First Name" required="" value="">
        <div class="flex flex-col gap-2">
            <input wire:model='middle_name' type="text" placeholder="Other Names" required="" value=""><span
                class="text-xs text-red-500">Leave blank if not applicable</span>
        </div>
        <input wire:model='last_name' type="text" placeholder="Last Name" value="">
        <div><label>Arrest Made With Warrant?</label>
            <div style="display: flex; gap: 10px; align-items: center;">
                <x-radio label="Yes" wire:model="arrest_warrant" value="true" />

                <x-radio label="No" wire:model="arrest_warrant" value="false" />
            </div>
        </div>
        <div><label>Search Warrant?</label>
            <div style="display: flex; gap: 10px; align-items: center;">
                <x-radio label="Yes" wire:model="search_warrant" value="true" />

                <x-radio label="No" wire:model="search_warrant" value="false" />
            </div>
        </div>
        <div class="flex flex-col gap-2">
            <input wire:model='phone_number' type="text" placeholder="Phone Number" value=""><span
                class="text-xs text-red-500">Leave blank if not applicable</span>
        </div>
        <hr class="col-span-2">
        <div class="flex flex-col gap-2"><label for="">State of Origin</label>
            <x-select wire:model.live='state' placeholder='Select state' :options="$this->states" />
        </div>
        <div class="flex flex-col gap-2"><label for="">Local Government Area (L.G.A)</label>
            <x-select wire:model='lga' placeholder='Select Local Government' :options="$local_governments" />
        </div>
        <div class="flex flex-col gap-2"><label for="nationality">Nationality</label>
            <x-select wire:model='nationality' name="nationality" placeholder="Select nationality">
                <x-select.option value="Nigerian">Nigerian</x-select.option>
                <x-select.option value="Other">Other</x-select.option>
            </x-select>
        </div>
        <div class="flex flex-col gap-2"><label for="">Gender</label>
            <x-select wire:model='gender' name="gender" required="" placeholder="Select gender">
                <x-select.option value="Male">Male</x-select.option>
                <x-select.option value="Female">Female</x-select.option>
                <x-select.option value="Other">Other</x-select.option>
            </x-select>
        </div>
        <div class="flex flex-col gap-2"><label>Date of Birth</label>
            <input type="date" required="" max="{{ now()->toDateString() }}" value="">
        </div>
        <div class="flex flex-col gap-2"><label>Date of Suspect Creation</label>
            <input type="date" required="" max="{{ now()->toDateString() }}" value="">
        </div>
        <div class="flex flex-col gap-2"><label>Occupation</label>
            <input type="text" value="">
        </div>
        <div class="flex flex-col gap-2"><label>Date of Arrest</label>
            <input type="date" value="">
        </div>
        <div class="flex flex-col gap-2"><label>Location of Arrest</label>
            <input type="text" placeholder="Input Location Of Arrest" value="">
        </div>
        <div class="flex flex-col items-center">
            <div class="file border-dashed flex flex-col justify-center items-center gap-4 text-gray-400 relative">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"
                    data-slot="icon" class="h-10">
                    <path fill-rule="evenodd"
                        d="M12 2.25a.75.75 0 0 1 .75.75v11.69l3.22-3.22a.75.75 0 1 1 1.06 1.06l-4.5 4.5a.75.75 0 0 1-1.06 0l-4.5-4.5a.75.75 0 1 1 1.06-1.06l3.22 3.22V3a.75.75 0 0 1 .75-.75Zm-9 13.5a.75.75 0 0 1 .75.75v2.25a1.5 1.5 0 0 0 1.5 1.5h13.5a1.5 1.5 0 0 0 1.5-1.5V16.5a.75.75 0 0 1 1.5 0v2.25a3 3 0 0 1-3 3H5.25a3 3 0 0 1-3-3V16.5a.75.75 0 0 1 .75-.75Z"
                        clip-rule="evenodd"></path>
                </svg>
                <p class="text-center text-sm">Passport of Suspect</p><input wire:model='passport' type="file"
                    class="h-full w-full opacity-0 absolute" multiple="" accept="image/*">
            </div><span class="text-xs text-red-500">Leave blank if not applicable</span>
        </div>
        <button type="button" x-on:click="levelStep = 2"
            class="bg-blue-950 text-white font-semibold text-lg py-2 w-full h-max mt-auto col-start-2">
            Next
        </button>
    </div>
    {{-- End Level 1 --}}

    {{-- Level 2 --}}
    <div x-cloak x-show="levelStep == 2">
        <form class="p-4 grid md:grid-cols-2 gap-4" novalidate="">
            <div class="flex flex-col gap-2"><label>Date of Detention</label><input type="date"
                    placeholder="Date of Detention" max="2025-09-02" value=""></div>
            <div class="flex flex-col gap-2"><label>Date of Release</label><input type="date"
                    placeholder="Date of Release" max="2025-09-02" value=""></div>
            <div class="flex flex-col gap-2"><label>Duration Of Detention</label><input type="text" readonly=""
                    class="bg-gray-100" value=""></div><input type="text" placeholder="Religion" class="mt-auto"
                value=""><input type="text" placeholder="Tribe" class="mt-auto" value="">
            <div class="inline-block mr-4">
                <div class="flex flex-col gap-2"><label for="category" class="font-semibold text-gray-700">Select
                        Offence
                        Categories</label>
                    <div class="space-y-2 mt-2"><select
                            class="px-3 py-1 border rounded bg-gray-200 text-gray-700 hover:bg-gray-300">
                            <option value="">Select Category</option>
                            <option value="Simple Offence">Simple Offence</option>
                            <option value="Misdemeanour">Misdemeanour</option>
                            <option value="Felony">Felony</option>
                        </select></div>
                    <div class="mt-4 flex flex-wrap gap-2"></div>
                </div>
            </div><button x-on:click="levelStep = 3" type="button" class="bg-blue-950 text-white font-semibold text-lg py-2 w-full h-max mt-auto col-start-2

                                            ">Next</button>
        </form>
    </div>
    {{-- End Level 2 --}}

    {{-- Level 3 --}}
    <div x-cloak x-show="levelStep == 3" class="p-4 grid md:grid-cols-2 gap-4" novalidate="">
        <div style="margin-bottom: 15px;">
            <div style="display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 10px;"></div>
            <div class="flex flex-col gap-2">
                <div class="relative"><input placeholder="List items, weapons, or instruments recovered" value=""
                        style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid rgb(206, 212, 218); font-size: 14px; box-shadow: rgba(0, 0, 0, 0.1) 0px 1px 3px;"><button
                        type="button" class="text-blue-900 font-semibold absolute bottom-2 right-2">Add</button></div>
                <span class="text-xs text-red-500">Leave blank if not applicable</span>
            </div>
        </div>
        <div style="margin-bottom: 15px;">
            <div style="display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 10px;"></div>
            <div class="relative"><input placeholder="List exhibits recovered" value=""
                    style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid rgb(206, 212, 218); font-size: 14px; box-shadow: rgba(0, 0, 0, 0.1) 0px 1px 3px;"><button
                    type="button" class="text-blue-900 font-semibold absolute bottom-2 right-2">Add</button></div><span
                class="text-xs text-red-500">Leave blank if not applicable</span>
        </div>
        <div class="inline-block">
            <div class="flex flex-col gap-2"><label for="status">Status of Suspect</label><select
                    class="disabled:bg-gray-300">
                    <option value="">Select Status of Suspect</option>
                    <option value="In Detention">In Detention</option>
                    <option value="Free">Free</option>
                    <option value="Released On Bail">Released On Bail</option>
                    <option value="Transferred to Other Division">Transferred to Other Division</option>
                    <option value="Charged To Court">Charged To Court</option>
                    <option value="Arrest Has Been Made">Arrest Has Been Made</option>
                </select></div>
        </div><input type="text" placeholder="Name Of Officer Arresting Suspect" class="mt-auto" value="">
        <button x-on:click="levelStep = 4" type="button" class="bg-blue-950 text-white font-semibold text-lg py-2 w-full h-max mt-auto col-start-2
                                        ">Next</button>
    </div>
    {{-- End Level 3 --}}



    {{-- Level 4 --}}
    <div x-cloak x-show="levelStep == 4">
        <form class="p-4 grid md:grid-cols-2 gap-4" novalidate="">
            <h3 class="text-center text-lg font-semibold mb-4">Bail (Surety Information)</h3>
            <div class="flex flex-col gap-2">
                <input wire:model="surety_name" type="text" placeholder="Surety Name" class="mt-auto" value="">
                <span class="text-xs text-red-500">Leave blank if not applicable</span>
            </div>
            <div class="flex flex-col gap-2">
                <x-select wire:model='surety_gender' required="" placeholder="Select surety gender">
                    <x-select.option value="Male">Male</x-select.option>
                    <x-select.option value="Female">Female</x-select.option>
                    <x-select.option value="Other">Other</x-select.option>
                </x-select>
                <span class="text-xs text-red-500">Leave blank if not applicable</span>
            </div>
            <div class="flex flex-col gap-2"><label for="nationality">Surety Nationality</label>
                <x-select wire:model='surety_nationality' placeholder="Select surety nationality">
                    <x-select.option value="Nigerian">Nigerian</x-select.option>
                    <x-select.option value="Other">Other</x-select.option>
                </x-select>
            </div>
            <div class="flex flex-col gap-2">
                <x-select wire:model.live='surety_state' placeholder='Select Surety state' :options="$this->states" />
                <span class="text-xs text-red-500">Leave blank if not applicable</span>
            </div>
            <div class="flex flex-col gap-2">
                <x-select wire:model='surety_lga' placeholder='Select Local Government' :options="$s_local_gs" />
                <span class="text-xs text-red-500">Leave blank if not applicable</span>
            </div>
            <div class="flex flex-col gap-2"><label for="">Surety Date Of Birth</label>
                <input wire:model='surety_date_of_birth' type="date" class="mt-auto" value=""><span
                    class="text-xs text-red-500">Leave blank if not applicable</span>
            </div>
            <div class="flex flex-col gap-2">
                <input wire:model='surety_occupation' type="text" placeholder="Surety Occupation" class="mt-auto"
                    value=""><span class="text-xs text-red-500">Leave blank if not applicable</span>
            </div>
            <div class="flex flex-col gap-2"><label for="">Date Of Bail</label>
                <input wire:model='date_of_bail' type="date" class="mt-auto" value=""><span
                    class="text-xs text-red-500">Leave blank if not applicable</span>
            </div>
            <div class="flex flex-col gap-2">
                <div class="mt-4"><label for="file-upload" class="block text-sm font-medium text-gray-700">Upload Surety
                        Passport Photo</label>
                    <input wire:model='surety_passport' id="file-upload" type="file" class="mt-2">
                </div> <span class="text-xs text-red-500">Leave blank if not applicable</span>
            </div>
            <div class="flex flex-col gap-2"><input wire:model='surety_address' type="text" placeholder="Surety Address"
                    class="mt-auto" value=""><span class="text-xs text-red-500">Leave blank if not applicable</span>
            </div><button type="button" class="bg-blue-950 text-white font-semibold text-lg py-2 w-full h-max mt-auto col-start-2

                                        ">Submit</button>
        </form>
    </div>
    {{-- End level 4 --}}
</div>