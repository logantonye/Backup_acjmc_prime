<div x-data="suspectForm(@js($this->states))"
     x-init="detentionDate = @entangle('date_of_detention');
     releaseDate = @entangle('date_of_release');
     detentionDuration = @entangle('duration_of_detention');"
     class="max-h-[95%] min-h-[40%] w-full max-w-4xl overflow-y-auto bg-white">
    <div class="z-4 sticky top-0 grid grid-cols-3 border-b-2 border-gray-300 bg-white p-4">
        <h3>Suspect Info</h3>
        <div class="flex items-center justify-center gap-2">
            <template x-for="i in 4"
                      :key="i">
                <button x-on:click="levelStep = i"
                        class="h-4 w-4 rounded-full"
                        :class="levelStep === i ? 'bg-blue-950' : 'bg-gray-300'"
                        :aria-label="'Page ' + i">
                </button>
            </template>
        </div>
        <div class="flex justify-end">
            <button x-on:click="suspect = false"
                    type="button"
                    class=""><svg xmlns="http://www.w3.org/2000/svg"
                     viewBox="0 0 24 24"
                     fill="currentColor"
                     aria-hidden="true"
                     data-slot="icon"
                     class="h-6">
                    <path fill-rule="evenodd"
                          d="M5.47 5.47a.75.75 0 0 1 1.06 0L12 10.94l5.47-5.47a.75.75 0 1 1 1.06 1.06L13.06 12l5.47 5.47a.75.75 0 1 1-1.06 1.06L12 13.06l-5.47 5.47a.75.75 0 0 1-1.06-1.06L10.94 12 5.47 6.53a.75.75 0 0 1 0-1.06Z"
                          clip-rule="evenodd"></path>
                </svg></button>
        </div>
    </div>
    <x-layouts.errors />
    {{-- Level 1 --}}
    <div x-cloak
         x-show="levelStep ==1"
         class="grid gap-4 p-4 md:grid-cols-2">
        <input wire:model='first_name'
               type="text"
               placeholder="First Name"
               required=""
               value="">
        <div class="flex flex-col gap-2">
            <input wire:model='middle_name'
                   type="text"
                   placeholder="Other Names"
                   required=""
                   value=""><span class="text-xs text-red-500">Leave blank if not applicable</span>
        </div>
        <input wire:model='last_name'
               type="text"
               placeholder="Last Name"
               value="">
        <div><label>Arrest Made With Warrant?</label>
            <div style="display: flex; gap: 10px; align-items: center;">
                <x-radio label="Yes"
                         wire:model="arrest_warrant"
                         value="true" />

                <x-radio label="No"
                         wire:model="arrest_warrant"
                         value="false" />
            </div>
        </div>
        <div><label>Search Warrant?</label>
            <div style="display: flex; gap: 10px; align-items: center;">
                <x-radio label="Yes"
                         wire:model="search_warrant"
                         value="true" />

                <x-radio label="No"
                         wire:model="search_warrant"
                         value="false" />
            </div>
        </div>
        <div class="flex flex-col gap-2">
            <input wire:model='phone_number'
                   type="text"
                   placeholder="Phone Number"
                   value=""><span class="text-xs text-red-500">Leave blank if not applicable</span>
        </div>
        <hr class="col-span-2">
        @if ($nationality === 'Nigerian')
            <div class="flex flex-col gap-2">
                <label for="">State of Origin</label>
                <select x-model="selectedState"
                        @change="updateLgas()"
                        class="rounded border bg-gray-200 px-3 py-2 text-gray-700 hover:bg-gray-300">
                    <option value="">Select state</option>
                    <template x-for="state in states()"
                              :key="state">
                        <option :value="state"
                                x-text="state"></option>
                    </template>
                </select>
            </div>
            <div class="flex flex-col gap-2">
                <label for="">Local Government Area (L.G.A)</label>
                <select wire:model="lga"
                        class="rounded border bg-gray-200 px-3 py-2 text-gray-700 hover:bg-gray-300">
                    <option value="">Select Local Government</option>
                    <template x-for="lga in lgas"
                              :key="lga">
                        <option :value="lga"
                                x-text="lga"></option>
                    </template>
                </select>
            </div>
        @elseif ($nationality && $nationality !== '')
            <div class="flex flex-col gap-2">
                <label for="">State/Province</label>
                <input wire:model='state'
                       type="text"
                       placeholder="Enter state or province"
                       class="rounded border bg-gray-200 px-3 py-2 text-gray-700 hover:bg-gray-300">
            </div>
            <div class="flex flex-col gap-2">
                <label for="">City/District</label>
                <input wire:model='lga'
                       type="text"
                       placeholder="Enter city or district"
                       class="rounded border bg-gray-200 px-3 py-2 text-gray-700 hover:bg-gray-300">
            </div>
        @endif
        <div class="flex flex-col gap-2"><label for="nationality">Nationality</label>
            <x-forms.nationality-input wire:model.live="nationality" name="nationality" />
        </div>
        <div class="flex flex-col gap-2"><label for="">Gender</label>
            <select wire:model='gender'
                    name="gender"
                    required
                    class="rounded border bg-gray-200 px-3 py-2 text-gray-700 hover:bg-gray-300">
                <option value="">Select gender</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
                <option value="Other">Other</option>
            </select>
        </div>
        <div class="flex flex-col gap-2"><label>Date of Birth</label>
            <input wire:model='date_of_birth'
                   type="date"
                   required=""
                   max="{{ now()->toDateString() }}"
                   value="">
        </div>
        {{-- <div class="flex flex-col gap-2"><label>Date of Suspect Creation</label>
            <input wire:model='date_of_creation' type="date" required="" max="{{ now()->toDateString() }}" value="">
        </div> --}}
        <div class="flex flex-col gap-2"><label>Occupation</label>
            <input wire:model='occupation'
                   type="text"
                   value="">
        </div>
        <div class="flex flex-col gap-2"><label>Date of Arrest</label>
            <input wire:model='date_of_arrest'
                   type="date"
                   value=""
                   max="{{ now()->toDateString() }}">
        </div>
        <div class="flex flex-col gap-2"><label>Location of Arrest</label>
            <input wire:model='location_of_arrest'
                   type="text"
                   placeholder="Input Location Of Arrest"
                   value="">
        </div>
        <x-forms.image-multi-input name="passports"
                                   label="Passports of Suspect"
                                   multiple>
            <span class="mt-2 text-xs text-red-500">Leave blank if not applicable</span>
        </x-forms.image-multi-input>
        <button type="button"
                x-on:click="levelStep = 2"
                class="col-start-2 mt-auto h-max w-full bg-blue-950 py-2 text-lg font-semibold text-white">
            Next
        </button>
    </div>
    {{-- End Level 1 --}}

    {{-- Level 2 --}}
    <div x-cloak
         x-show="levelStep == 2">
        <form class="grid gap-4 p-4 md:grid-cols-2"
              novalidate="">
            <div class="flex flex-col gap-2"><label>Date of Detention</label>
                <input wire:model='date_of_detention'
                       x-model="detentionDate"
                       type="date"
                       placeholder="Date of Detention"
                       max="{{ now()->toDateString() }}">
            </div>
            <div class="flex flex-col gap-2"><label>Date of Release</label>
                <input wire:model='date_of_release'
                       x-model="releaseDate"
                       type="date"
                       placeholder="Date of Release"
                       max="{{ now()->toDateString() }}"
                       min="detentionDate">
                <span class="text-xs text-gray-500"
                      x-show="detentionDate">Must be on or after detention date</span>
            </div>
            <div class="flex flex-col gap-2"><label>Duration Of Detention</label>
                <input x-model="detentionDuration"
                       type="text"
                       readonly
                       :class="(detentionDuration && detentionDuration.includes && detentionDuration.includes('Error')) ?
                       'bg-red-50 border-red-300 text-red-700' : 'bg-gray-100 cursor-not-allowed'"
                       class="cursor-not-allowed"
                       placeholder="Calculated automatically">
                <span class="text-xs"
                      :class="(detentionDuration && detentionDuration.includes && detentionDuration.includes('Error')) ?
                      'text-red-500' : 'text-gray-500'">
                    <span
                          x-show="!(detentionDuration && detentionDuration.includes && detentionDuration.includes('Error'))">Calculated
                        from detention and release
                        dates</span>
                    <span
                          x-show="detentionDuration && detentionDuration.includes && detentionDuration.includes('Error')">Please
                        ensure release date is on or after
                        detention date</span>
                </span>
            </div>
            <input wire:model='religion'
                   type="text"
                   placeholder="Religion"
                   class="mt-auto"
                   value="">
            <input wire:model='tribe'
                   type="text"
                   placeholder="Tribe"
                   class="mt-auto"
                   value="">
            <div class="mr-4 inline-block">
                <div class="flex flex-col gap-2"><label for="category"
                           class="font-semibold text-gray-700">Select
                        Offence
                        Categories</label>
                    <div class="mt-2 space-y-2">
                        <x-select multiselect
                                  wire:model='offence_category'
                                  placeholder="Select Category"
                                  class="bg-gray-200 text-gray-700 hover:bg-gray-300">
                            @foreach ($this->offence_categories as $category)
                                <x-select.option value="{{ $category->id }}"
                                                 label="{{ $category->name }}">
                                </x-select.option>
                            @endforeach
                        </x-select>
                    </div>
                    <div class="mt-4 flex flex-wrap gap-2"></div>
                </div>
            </div><button x-on:click="levelStep = 3"
                    type="button"
                    class="col-start-2 mt-auto h-max w-full bg-blue-950 py-2 text-lg font-semibold text-white">Next</button>
        </form>
    </div>
    {{-- End Level 2 --}}

    {{-- Level 3 --}}
    <div x-cloak
         x-show="levelStep == 3"
         class="grid gap-4 p-4 md:grid-cols-2"
         novalidate="">
        <x-forms.multi-input :name="'items'"
                             placeholder="List items, weapons, or instruments recovered"
                             under="Leave blank if not applicable" />
        <x-forms.multi-input :name="'exhibits'"
                             placeholder="List exhibits recovered"
                             under="Leave blank if not applicable" />
        <div class="inline-block">
            <div class="flex flex-col gap-2"><label for="status">Status of Suspect</label>
                <select wire:model='status'
                        class="disabled:bg-gray-300">
                    <option value="">Select Status of Suspect</option>
                    @foreach ($this->statuses as $st)
                        <option value="{{ $st->id }}">{{ $st->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <input wire:model='arresting_officer'
               type="text"
               placeholder="Name Of Officer Arresting Suspect"
               class="mt-auto"
               value="">
        <button x-on:click="levelStep = 4"
                type="button"
                class="col-start-2 mt-auto h-max w-full bg-blue-950 py-2 text-lg font-semibold text-white">Next</button>
    </div>
    {{-- End Level 3 --}}

    {{-- Level 4 --}}
    <div x-cloak
         x-show="levelStep == 4">
        <div class="grid gap-4 p-4 md:grid-cols-2"
             novalidate="">
            <h3 class="mb-4 text-center text-lg font-semibold">Bail (Surety Information)</h3>
            <div class="flex flex-col gap-2">
                <input wire:model="surety_name"
                       type="text"
                       placeholder="Surety Name"
                       class="mt-auto"
                       value="">
                <span class="text-xs text-red-500">Leave blank if not applicable</span>
            </div>
            <div class="flex flex-col gap-2">
                <x-select wire:model='surety_gender'
                          required=""
                          placeholder="Select surety gender">
                    <x-select.option value="Male">Male</x-select.option>
                    <x-select.option value="Female">Female</x-select.option>
                    <x-select.option value="Other">Other</x-select.option>
                </x-select>
                <span class="text-xs text-red-500">Leave blank if not applicable</span>
            </div>
            <div class="flex flex-col gap-2"><label for="nationality">Surety Nationality</label>
                <x-forms.nationality-input wire:model.live='surety_nationality' name='surety_nationality' />
            </div>
            <div class="flex flex-col gap-2">
                <select x-model="selectedSuretyState"
                        @change="updateSuretyLgas()"
                        class="rounded border bg-gray-200 px-3 py-1 text-gray-700 hover:bg-gray-300">
                    <option value="">Select Surety state</option>
                    <template x-for="state in states()"
                              :key="state">
                        <option :value="state"
                                x-text="state"></option>
                    </template>
                </select>
                <span class="text-xs text-red-500">Leave blank if not applicable</span>
            </div>
            <div class="flex flex-col gap-2">
                <select wire:model="surety_lga"
                        class="rounded border bg-gray-200 px-3 py-2 text-gray-700 hover:bg-gray-300">
                    <option value="">Select Local Government</option>
                    <template x-for="lga in suretyLgas"
                              :key="lga">
                        <option :value="lga"
                                x-text="lga"></option>
                    </template>
                </select>
                <span class="text-xs text-red-500">Leave blank if not applicable</span>
            </div>
            <div class="flex flex-col gap-2"><label for="">Surety Date Of Birth</label>
                <input wire:model='surety_date_of_birth'
                       type="date"
                       class="mt-auto"
                       value=""><span class="text-xs text-red-500">Leave blank if not applicable</span>
            </div>
            <div class="flex flex-col gap-2">
                <input wire:model='surety_occupation'
                       type="text"
                       placeholder="Surety Occupation"
                       class="mt-auto"
                       value=""><span class="text-xs text-red-500">Leave blank if not applicable</span>
            </div>
            <div class="flex flex-col gap-2"><label for="">Date Of Bail</label>
                <input wire:model='date_of_bail'
                       type="date"
                       class="mt-auto"
                       value=""><span class="text-xs text-red-500">Leave blank if not applicable</span>
            </div>
            <div class="flex flex-col gap-2">
                <x-forms.image-multi-input label="Upload Surety Passport Photo"
                                           name="surety_passport"
                                           label="Passports of Suspect" />
                <span class="text-xs text-red-500">Leave blank if not applicable</span>
            </div>
            <div class="flex flex-col gap-2"><input wire:model='surety_address'
                       type="text"
                       placeholder="Surety Address"
                       class="mt-auto"
                       value=""><span class="text-xs text-red-500">Leave blank if not applicable</span>
            </div>
            <button wire:click='submit'
                    type="button"
                    wire:loading.class='animate-pulse'
                    class="col-start-2 mt-auto h-max w-full bg-blue-950 py-2 text-lg font-semibold text-white">
                <span wire:loading.remove
                      wire:target='submit'>Submit</span>
                <span wire:loading
                      wire:target='submit'>Processing...</span>
            </button>
        </div>
    </div>
    {{-- End level 4 --}}
</div>
