<div x-data="partyForm(@js($this->states))"
     class="max-h-[95%] min-h-[40%] w-full max-w-4xl overflow-y-auto bg-white">
    <div class="sticky top-0 grid grid-cols-3 border-b-2 border-gray-300 bg-white p-4">
        <h3>Convict Info</h3>
        <div class="flex items-center justify-center gap-2">
            <template x-for="i in 3"
                      :key="i">
                <button x-on:click="levelStep = i"
                        class="h-4 w-4 rounded-full"
                        :class="levelStep === i ? 'bg-blue-950' : 'bg-gray-300'"
                        :aria-label="'Page ' + i">
                </button>
            </template>
        </div>
        <div class="flex justify-end">
            <button x-on:click="convict = false"
                    type="button"
                    class="">
                <svg xmlns="http://www.w3.org/2000/svg"
                     viewBox="0 0 24 24"
                     fill="currentColor"
                     aria-hidden="true"
                     data-slot="icon"
                     class="h-6">
                    <path fill-rule="evenodd"
                          d="M5.47 5.47a.75.75 0 0 1 1.06 0L12 10.94l5.47-5.47a.75.75 0 1 1 1.06 1.06L13.06 12l5.47 5.47a.75.75 0 1 1-1.06 1.06L12 13.06l-5.47 5.47a.75.75 0 0 1-1.06-1.06L10.94 12 5.47 6.53a.75.75 0 0 1 0-1.06Z"
                          clip-rule="evenodd"></path>
                </svg>
            </button>
        </div>
    </div>

    <x-layouts.errors />

    <div x-cloak
         x-show="levelStep === 1"
         class="flex flex-col gap-4 p-4"
         novalidate="">
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <input wire:model='first_name'
                   type="text"
                   placeholder="First Name"
                   required=""
                   value="" />
            <div class="flex flex-col gap-2">
                <input wire:model='middle_name'
                       type="text"
                       placeholder="Other Names"
                       required=""
                       value="" />
                <span class="text-xs text-red-500">Leave blank if not applicable</span>
            </div>
            <input wire:model='last_name'
                   type="text"
                   placeholder="Last Name"
                   value="" />
            <div class="flex flex-col gap-2">
                <input wire:model='phone_number'
                       type="text"
                       placeholder="Phone Number"
                       value="" />
                <span class="text-xs text-red-500">Leave blank if not applicable</span>
            </div>
        </div>
        <hr />
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <x-forms.nationality-input name="nationality"
                                       label="Nationality" />
            @if ($nationality === 'Nigerian')
                <div class="flex flex-col gap-2">
                    <label for="">State of Origin</label>
                    <select wire:model='state'
                            x-model="selectedState"
                            @change="updateLgas()"
                            class="rounded border bg-gray-200 px-3 py-2 text-gray-700 hover:bg-gray-300">
                        <option value="">Select state</option>
                        <template x-for="(state, index) in states()"
                                  :key="index">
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
                        <template x-for="(lga, index) in lgas"
                                  :key="index">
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
            <div class="flex flex-col gap-2">
                <label for="">Gender</label>
                <select wire:model='gender'
                        required="">
                    <option value="">Select</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                </select>
            </div>
            <div class="flex flex-col gap-2">
                <label>Date of Birth</label>
                <input wire:model='date_of_birth'
                       type="date"
                       required=""
                       max="{{ now()->toDateString() }}"
                       value="" />
            </div>
            <div class="flex flex-col gap-2">
                <label>Date of Convict Creation</label>
                <input type="date"
                       required=""
                       max="{{ now()->toDateString() }}"
                       value="" />
            </div>
            <div class="flex flex-col gap-2">
                <label>Occupation</label>
                <input wire:model='occupation'
                       type="text"
                       value="" />
            </div>
            <div class="flex flex-col gap-2">
                <label for="alleged_offence">Offence(s)</label>
                <div class="relative">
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
        </div>
        <button type="button"
                x-on:click="levelStep = 2"
                class="w-full bg-blue-950 py-2 text-lg font-semibold text-white">
            Next
        </button>
    </div>

    <div x-cloak
         x-show="levelStep === 2"
         class="flex flex-col gap-4 p-4"
         novalidate="">
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <input wire:model='religion'
                   type="text"
                   placeholder="Religion"
                   value="" />
            <input wire:model='tribe'
                   type="text"
                   placeholder="Tribe"
                   value="" />
        </div>
        <x-forms.image-multi-input label="Passport (Optional)"
                                   name="passport"
                                   accept="image/*" />
        <button type="button"
                x-on:click="levelStep = 3"
                class="w-full bg-blue-950 py-2 text-lg font-semibold text-white">
            Next
        </button>
    </div>

    <div x-cloak
         x-show="levelStep === 3"
         class="flex flex-col gap-4 p-4"
         novalidate="">
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div class="flex flex-col gap-2">
                <input wire:model='sentence'
                       type="text"
                       placeholder="Sentence Information"
                       value="" />
            </div>
            <div class="flex flex-col gap-2">
                <label for="status">Convict Category</label>
                <select wire:model='category'
                        class="disabled:bg-gray-300">
                    <option value="">Select Category Convict</option>
                    @foreach ($this->categories as $c)
                        <option value="{{ $c->id }}">{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex flex-col gap-2">
                <input wire:model='court_name'
                       type="text"
                       placeholder="Court Name"
                       required=""
                       value="" />
            </div>
            <div class="flex flex-col gap-2">
                <input wire:model='court_number'
                       type="text"
                       placeholder="Court Number"
                       required=""
                       value="" />
            </div>
            <div class="flex flex-col gap-2">
                <input wire:model='charge_number'
                       type="text"
                       placeholder="Charge/Application Number"
                       required=""
                       value="" />
            </div>
            <div class="flex flex-col gap-2">
                <input wire:model='magistrate_judge'
                       type="text"
                       @if (str_contains($role, 'high-court')) placeholder="Judge Name"
                           @else
                           placeholder="Magistrate Name" @endif
                       required=""
                       value="" />
            </div>
            <div class="flex flex-col gap-2">
                <label for="status">Date of Conviction</label>
                <input wire:model='date_of_conviction'
                       type="date"
                       placeholder="Date of Conviction"
                       required=""
                       max="{{ now()->toDateString() }}"
                       value="" />
            </div>
        </div>
        <button type="button"
                wire:click='submit'
                wire:loading.class='animate-pulse'
                wire:target='submit'
                class="w-full bg-blue-950 py-2 text-lg font-semibold text-white">
            <span wire:loading.remove
                  wire:target='submit'>Create Convict</span>
            <span wire:loading
                  wire:target='submit'>Creating...</span>
        </button>
    </div>


</div>
