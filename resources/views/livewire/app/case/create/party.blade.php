<div x-data="partyForm(@js($this->states))" class="max-w-4xl w-full bg-white max-h-[95%] min-h-[40%] overflow-y-auto">
    <div class="grid grid-cols-3 border-b-2 border-gray-300 p-4 sticky top-0 bg-white">
        <h3>Party Info</h3>
        <div class="flex justify-center items-center gap-2">
           <template x-for="i in 3" :key="i">
                <button x-on:click="levelStep = i" class="h-4 w-4 rounded-full"
                    :class="levelStep === i ? 'bg-blue-950' : 'bg-gray-300'" :aria-label="'Page ' + i">
                </button>
            </template>
        </div>
        <div class="flex justify-end">
            <button x-on:click="party = false" type="button" class="">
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
                        d="M5.47 5.47a.75.75 0 0 1 1.06 0L12 10.94l5.47-5.47a.75.75 0 1 1 1.06 1.06L13.06 12l5.47 5.47a.75.75 0 1 1-1.06 1.06L12 13.06l-5.47 5.47a.75.75 0 0 1-1.06-1.06L10.94 12 5.47 6.53a.75.75 0 0 1 0-1.06Z"
                        clip-rule="evenodd"
                    ></path>
                </svg>
            </button>
        </div>
    </div>

    <div x-cloak x-show="levelStep === 1" class="p-4 grid md:grid-cols-2 gap-4" novalidate="">
        <input type="text" placeholder="First Name" required="" value="" />
        <div class="flex flex-col gap-2">
            <input
                type="text"
                placeholder="Other Names"
                required=""
                value=""
            /><span class="text-xs text-red-500"
                >Leave blank if not applicable</span
            >
        </div>
        <input type="text" placeholder="Last Name" value="" />
        <div class="flex flex-col gap-2">
            <input type="text" placeholder="Phone Number" value="" /><span
                class="text-xs text-red-500"
                >Leave blank if not applicable</span
            >
        </div>
        <hr class="col-span-2" />
         <div class="flex flex-col gap-2">
            <label for="">State of Origin</label>
            <select x-model="selectedState" @change="updateLgas()"
                class="px-3 py-2 border rounded bg-gray-200 text-gray-700 hover:bg-gray-300">
                <option value="">Select state</option>
                <template x-for="state in states()" :key="state">
                    <option :value="state" x-text="state"></option>
                </template>
            </select>
        </div>
        <div class="flex flex-col gap-2">
            <label for="">Local Government Area (L.G.A)</label>
            <select wire:model="lga" class="px-3 py-2 border rounded bg-gray-200 text-gray-700 hover:bg-gray-300">
                <option value="">Select Local Government</option>
                <template x-for="lga in lgas" :key="lga">
                    <option :value="lga" x-text="lga"></option>
                </template>
            </select>
        </div>
        <div class="flex flex-col gap-2">
            <label for="nationality">Nationality</label
            ><select name="nationality" required="">
                <option value="Nigerian">Nigerian</option>
                <option value="Other">Other</option>
            </select>
        </div>
        <div class="flex flex-col gap-2">
            <label for="">Gender</label
            ><select required="">
                <option value="">Select</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
            </select>
        </div>
        <div class="flex flex-col gap-2">
            <label>Date of Birth</label
            ><input type="date" required="" max="2025-09-08" value="" />
        </div>
        <div class="flex flex-col gap-2">
            <label>Date of Party Creation</label
            ><input type="date" required="" max="2025-09-08" value="" />
        </div>
        <div class="flex flex-col gap-2">
            <label>Occupation</label><input type="text" value="" />
        </div>
        <div class="flex flex-col items-center">
            <div
                class="file border-dashed flex flex-col justify-center items-center gap-4 text-gray-400 relative"
            >
                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 24 24"
                    fill="currentColor"
                    aria-hidden="true"
                    data-slot="icon"
                    class="h-10"
                >
                    <path
                        fill-rule="evenodd"
                        d="M12 2.25a.75.75 0 0 1 .75.75v11.69l3.22-3.22a.75.75 0 1 1 1.06 1.06l-4.5 4.5a.75.75 0 0 1-1.06 0l-4.5-4.5a.75.75 0 1 1 1.06-1.06l3.22 3.22V3a.75.75 0 0 1 .75-.75Zm-9 13.5a.75.75 0 0 1 .75.75v2.25a1.5 1.5 0 0 0 1.5 1.5h13.5a1.5 1.5 0 0 0 1.5-1.5V16.5a.75.75 0 0 1 1.5 0v2.25a3 3 0 0 1-3 3H5.25a3 3 0 0 1-3-3V16.5a.75.75 0 0 1 .75-.75Z"
                        clip-rule="evenodd"
                    ></path>
                </svg>
                <p class="text-center text-sm">Passport of Party</p>
                <input
                    type="file"
                    class="h-full w-full opacity-0 absolute"
                    multiple=""
                    accept="image/*"
                />
            </div>
            <span class="text-xs text-red-500"
                >Leave blank if not applicable</span
            >
        </div>
        <button
            type="button"
            class="bg-blue-950 text-white font-semibold text-lg py-2 w-full h-max mt-auto col-start-2 opacity-50"
        >
            Complete all fields to continue
        </button>
    </div>

    <div x-cloak x-show="levelStep === 2" class="p-4 grid md:grid-cols-2 gap-4" novalidate="">
    <div class="flex flex-col col-span-2 gap-2">
        <label for="reasonForArrest">Alleged Offence</label>
        <div class="relative">
            <input
                type="text"
                placeholder="Search or select an offence"
                class="p-2 border rounded w-full mb-2 z-10 relative"
                autocomplete="off"
                required=""
                value=""
            />
        </div>
        <div class="flex flex-wrap gap-2 mt-2"></div>
    </div>
    <input type="text" placeholder="Religion" class="mt-auto" value="" /><input
        type="text"
        placeholder="Tribe"
        class="mt-auto"
        value=""
    /><button
        type="button"
        class="bg-blue-950 text-white font-semibold text-lg py-2 w-full h-max mt-auto col-start-2"
    >
        Next
    </button>
</div>

<div x-cloak x-show="levelStep === 3" class="p-4 grid md:grid-cols-2 gap-4" novalidate="">
    <div class="inline-block">
        <div class="flex flex-col gap-2">
            <label for="status">Status of Party</label
            ><select class="disabled:bg-gray-300">
                <option value="">Select Status of Party</option>
                <option value="Free">Free</option>
                <option value="In Detention">In Detention</option>
                <option value="Release on Bail">Release on Bail</option>
            </select>
        </div>
    </div>
    <button
        type="button"
        class="bg-blue-950 text-white font-semibold text-lg py-2 w-full h-max mt-auto col-start-2 opacity-50"
    >
        Complete all fields to continue
    </button>
</div>


</div>
