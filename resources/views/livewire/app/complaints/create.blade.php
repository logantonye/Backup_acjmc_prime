<div x-data="{
    modalIsOpen: false,
    step: 1,
    witness: false,
    suspect: false,
    suspectSelect: false,
}">
    <div class="flex h-full flex-col gap-4 p-4 md:gap-6 md:p-6">
        <div class="col-spn-2 h-max bg-white shadow">
            <div class="flex items-center justify-between border-b-2 border-gray-300 p-4">
                <h3 class="text-xl font-semibold">Create Complaint/Petition</h3>
                <div class="flex gap-2">
                    <template x-for="i in 4"
                              :key="i">
                        <button x-on:click="step = i"
                                class="h-4 w-4 rounded-full"
                                :class="step === i ? 'bg-blue-950' : 'bg-gray-300'"
                                :aria-label="'Page ' + i">
                        </button>
                    </template>
                </div>
            </div>
            <x-layouts.errors />
            {{-- Step 1 --}}
            <div x-cloak
                 x-show="step == 1"
                 class="flex grid-cols-2 flex-col gap-4 p-4 md:grid">
                <div
                     class="flex w-full flex-col gap-4 border-b-2 border-gray-300 pb-4 md:border-b-0 md:border-r-2 md:pb-0 md:pr-4">
                    <input wire:model='crime_registration_number'
                           type="text"
                           name="cnumber"
                           placeholder="Crime Registration Number"
                           class="rounded border border-gray-300 p-2"
                           required=""
                           value=""><input wire:model='title'
                           type="text"
                           name="case_title"
                           placeholder="Title of Complaint/Petition"
                           class="rounded border border-gray-300 p-2"
                           required=""
                           value="">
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
                                    <livewire:app.offences.create wire:key='offences'
                                                                  x-bind:name="search" />
                                </x-slot>
                            </x-select>
                        </div>
                    </div>
                    <div class="mt-2 flex flex-wrap gap-2"></div>
                    <div wire:model='date_of_complaint'
                         class="flex flex-col gap-2"><label for="">Date Of
                            Complaint/Petition</label><input type="date"
                               name="complaint_date"
                               class="rounded border border-gray-300 p-2"
                               required=""
                               max="{{ now()->toDateString() }}"
                               value="">
                    </div>
                    <input wire:model='location'
                           type="text"
                           name="scene_of_crime"
                           placeholder="Scene or Location Of Crime"
                           class="rounded border border-gray-300 p-2"
                           required=""
                           value="">
                    <div class="flex flex-col gap-2"><label for="">Date Of Incident</label><input
                               wire:model='date_of_incident'
                               type="date"
                               name="incident_date"
                               class="rounded border border-gray-300 p-2"
                               required=""
                               max="{{ now()->toDateString() }}"
                               value=""></div>
                    <textarea wire:model='summary'
                              name="case_summary"
                              placeholder="Complaint/Petition Summary"
                              class="rounded border border-gray-300 p-2"
                              rows="4"
                              required=""></textarea>
                </div>
                <div class="flex flex-col gap-4">
                    <div class="relative grid grid-cols-5 gap-4 border border-dashed border-gray-300 p-4 text-gray-400">
                        <label class="col-span-5 text-gray-700">Victim(s) / Complainant(s)</label>
                        @isset($victims)
                            @foreach ($victims as $victim)
                                <div class="group relative flex flex-col items-center gap-1">
                                    <button type="button"
                                            x-on:click="$dispatch('show-edit-victim', {id: {{ $victim['id'] }}})"
                                            class="relative flex aspect-square h-max w-full cursor-pointer flex-col items-center justify-center border text-blue-950"><svg
                                             xmlns="http://www.w3.org/2000/svg"
                                             viewBox="0 0 24 24"
                                             fill="currentColor"
                                             data-slot="icon"
                                             class="h-6">
                                            <path fill-rule="evenodd"
                                                  d="M7.5 6a4.5 4.5 0 1 1 9 0 4.5 4.5 0 0 1-9 0ZM3.751 20.105a8.25 8.25 0 0 1 16.498 0 .75.75 0 0 1-.437.695A18.683 18.683 0 0 1 12 22.5c-2.786 0-5.433-.608-7.812-1.7a.75.75 0 0 1-.437-.695Z"
                                                  clip-rule="evenodd"></path>
                                        </svg></button><small class="text-xs">{{ $victim['fname'] }}
                                        {{ $victim['lname'] }}</small>
                                    <button wire:click="removeVictim({{ $victim['id'] }})"
                                            type="button"
                                            class="absolute -right-2 -top-2 rounded-full bg-white text-red-500 opacity-100 transition-opacity duration-200"
                                            title="Remove person"><svg xmlns="http://www.w3.org/2000/svg"
                                             viewBox="0 0 24 24"
                                             fill="currentColor"
                                             data-slot="icon"
                                             class="h-5 w-5">
                                            <path fill-rule="evenodd"
                                                  d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25Zm-1.72 6.97a.75.75 0 1 0-1.06 1.06L10.94 12l-1.72 1.72a.75.75 0 1 0 1.06 1.06L12 13.06l1.72 1.72a.75.75 0 1 0 1.06-1.06L13.06 12l1.72-1.72a.75.75 0 1 0-1.06-1.06L12 10.94l-1.72-1.72Z"
                                                  clip-rule="evenodd"></path>
                                        </svg>
                                    </button>
                                </div>
                            @endforeach
                        @endisset
                        <button x-on:click="modalIsOpen = true"
                                type="button"
                                class="flex aspect-square h-max cursor-pointer items-center justify-center border"><svg
                                 xmlns="http://www.w3.org/2000/svg"
                                 viewBox="0 0 24 24"
                                 fill="currentColor"
                                 data-slot="icon"
                                 class="h-6">
                                <path fill-rule="evenodd"
                                      d="M12 3.75a.75.75 0 0 1 .75.75v6.75h6.75a.75.75 0 0 1 0 1.5h-6.75v6.75a.75.75 0 0 1-1.5 0v-6.75H4.5a.75.75 0 0 1 0-1.5h6.75V4.5a.75.75 0 0 1 .75-.75Z"
                                      clip-rule="evenodd"></path>
                            </svg>
                        </button>
                    </div>
                </div>
                <div class="col-start-2 mt-auto flex flex-col gap-4">
                    <button x-on:click="step = 2"
                            class="btn2 relative flex items-center justify-center bg-blue-950 p-4 text-white md:w-full">Next<svg
                             xmlns="http://www.w3.org/2000/svg"
                             viewBox="0 0 24 24"
                             fill="currentColor"
                             data-slot="icon"
                             class="absolute right-4 top-4 h-8">
                            <path fill-rule="evenodd"
                                  d="M16.28 11.47a.75.75 0 0 1 0 1.06l-7.5 7.5a.75.75 0 0 1-1.06-1.06L14.69 12 7.72 5.03a.75.75 0 0 1 1.06-1.06l7.5 7.5Z"
                                  clip-rule="evenodd"></path>
                        </svg>
                    </button>
                </div>
            </div>
            {{-- End step 1 --}}
            {{-- Step 2 --}}
            <div x-cloak
                 x-show="step == 2"
                 class="flex grid-cols-2 flex-col gap-4 p-4 md:grid">
                <div class="flex flex-col gap-4 border-r-2 pr-4"><input wire:model='department_assigned'
                           type="text"
                           placeholder="Department Assigned to"
                           class="rounded border p-2">
                    <x-forms.multi-text-area :name="'officers'"
                                             placeholder="Investigating Police Officer/Teams Name"
                                             button="Add Officer/Team" />

                    <x-forms.file-multi-input wire:model="files"
                                              name="files"
                                              accept="image/*,application/pdf,.doc,.docx"
                                              label="Upload any relevant files or images relating to the case" />
                </div>
                <div class="flex flex-col gap-4">
                    <div class="relative grid grid-cols-5 gap-4 border border-dashed p-4 text-gray-400"><label
                               class="col-span-5 text-gray-700">Witness(es)</label>
                        @isset($witnesses)
                            @foreach ($witnesses as $witness)
                                <div class="group relative flex flex-col items-center gap-1">
                                    <button type="button"
                                            x-on:click="$dispatch('show-edit-witness', {id: {{ $witness['id'] }}})"
                                            class="relative flex aspect-square h-max w-full cursor-pointer flex-col items-center justify-center border text-blue-950"><svg
                                             xmlns="http://www.w3.org/2000/svg"
                                             viewBox="0 0 24 24"
                                             fill="currentColor"
                                             data-slot="icon"
                                             class="h-6">
                                            <path fill-rule="evenodd"
                                                  d="M7.5 6a4.5 4.5 0 1 1 9 0 4.5 4.5 0 0 1-9 0ZM3.751 20.105a8.25 8.25 0 0 1 16.498 0 .75.75 0 0 1-.437.695A18.683 18.683 0 0 1 12 22.5c-2.786 0-5.433-.608-7.812-1.7a.75.75 0 0 1-.437-.695Z"
                                                  clip-rule="evenodd"></path>
                                        </svg>
                                    </button>
                                    <small class="text-xs">{{ $witness['fname'] }}
                                        {{ $witness['lname'] }}</small>
                                    <button wire:click="removeWitness({{ $witness['id'] }})"
                                            type="button"
                                            class="absolute -right-2 -top-2 rounded-full bg-white text-red-500 opacity-100 transition-opacity duration-200"
                                            title="Remove person"><svg xmlns="http://www.w3.org/2000/svg"
                                             viewBox="0 0 24 24"
                                             fill="currentColor"
                                             data-slot="icon"
                                             class="h-5 w-5">
                                            <path fill-rule="evenodd"
                                                  d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25Zm-1.72 6.97a.75.75 0 1 0-1.06 1.06L10.94 12l-1.72 1.72a.75.75 0 1 0 1.06 1.06L12 13.06l1.72 1.72a.75.75 0 1 0 1.06-1.06L13.06 12l1.72-1.72a.75.75 0 1 0-1.06-1.06L12 10.94l-1.72-1.72Z"
                                                  clip-rule="evenodd"></path>
                                        </svg>
                                    </button>
                                </div>
                            @endforeach
                        @endisset
                        <button x-on:click="witness = true"
                                type="button"
                                class="flex aspect-square h-max cursor-pointer items-center justify-center border"><svg
                                 xmlns="http://www.w3.org/2000/svg"
                                 viewBox="0 0 24 24"
                                 fill="currentColor"
                                 data-slot="icon"
                                 class="h-6">
                                <path fill-rule="evenodd"
                                      d="M12 3.75a.75.75 0 0 1 .75.75v6.75h6.75a.75.75 0 0 1 0 1.5h-6.75v6.75a.75.75 0 0 1-1.5 0v-6.75H4.5a.75.75 0 0 1 0-1.5h6.75V4.5a.75.75 0 0 1 .75-.75Z"
                                      clip-rule="evenodd"></path>
                            </svg>
                        </button>
                    </div>
                </div>
                <div class="col-start-2 mt-auto flex flex-col gap-4"><button x-on:click='step = 1'
                            type="button"
                            class="btn1 relative flex items-center justify-center border-4 border-blue-950 p-4 md:w-full"><svg
                             xmlns="http://www.w3.org/2000/svg"
                             viewBox="0 0 24 24"
                             fill="currentColor"
                             data-slot="icon"
                             class="absolute left-4 top-4 h-8">
                            <path fill-rule="evenodd"
                                  d="M7.72 12.53a.75.75 0 0 1 0-1.06l7.5-7.5a.75.75 0 1 1 1.06 1.06L9.31 12l6.97 6.97a.75.75 0 1 1-1.06 1.06l-7.5-7.5Z"
                                  clip-rule="evenodd"></path>
                        </svg>Previous</button><button x-on:click='step = 3'
                            class="btn2 relative flex items-center justify-center bg-blue-950 p-4 text-white md:w-full">Next<svg
                             xmlns="http://www.w3.org/2000/svg"
                             viewBox="0 0 24 24"
                             fill="currentColor"
                             data-slot="icon"
                             class="absolute right-4 top-4 h-8">
                            <path fill-rule="evenodd"
                                  d="M16.28 11.47a.75.75 0 0 1 0 1.06l-7.5 7.5a.75.75 0 0 1-1.06-1.06L14.69 12 7.72 5.03a.75.75 0 0 1 1.06-1.06l7.5 7.5Z"
                                  clip-rule="evenodd"></path>
                        </svg></button></div>
            </div>
            {{-- End Step 2 --}}
            {{-- Step 3 --}}
            <div x-cloak
                 x-show="step == 3"
                 class="flex grid-cols-2 flex-col gap-4 p-4 md:grid">
                <div class="flex flex-col gap-4 border-r-2 pr-4">
                    {{-- Option 1: Livewire Component (Reactive) --}}
                    <livewire:components.suspect-linker wire:key='suspectsLinker'
                                                        :suspects="$suspects" />

                    {{-- Option 2: Blade Component (Simpler, but less reactive) --}}
                    {{--
                    <x-suspect-linker :suspects="$suspects" removeMethod="removeSuspect" /> --}}
                </div>
                <div class="col-start-2 mt-auto flex flex-col gap-4"><button x-on:click='step = 2'
                            type="button"
                            class="btn1 relative flex items-center justify-center border-4 border-blue-950 p-4 md:w-full"><svg
                             xmlns="http://www.w3.org/2000/svg"
                             viewBox="0 0 24 24"
                             fill="currentColor"
                             data-slot="icon"
                             class="absolute left-4 top-4 h-8">
                            <path fill-rule="evenodd"
                                  d="M7.72 12.53a.75.75 0 0 1 0-1.06l7.5-7.5a.75.75 0 1 1 1.06 1.06L9.31 12l6.97 6.97a.75.75 0 1 1-1.06 1.06l-7.5-7.5Z"
                                  clip-rule="evenodd"></path>
                        </svg>Previous</button><button x-on:click='step = 4'
                            class="btn2 relative flex items-center justify-center bg-blue-950 p-4 text-white md:w-full">Next<svg
                             xmlns="http://www.w3.org/2000/svg"
                             viewBox="0 0 24 24"
                             fill="currentColor"
                             data-slot="icon"
                             class="absolute right-4 top-4 h-8">
                            <path fill-rule="evenodd"
                                  d="M16.28 11.47a.75.75 0 0 1 0 1.06l-7.5 7.5a.75.75 0 0 1-1.06-1.06L14.69 12 7.72 5.03a.75.75 0 0 1 1.06-1.06l7.5 7.5Z"
                                  clip-rule="evenodd"></path>
                        </svg></button></div>
            </div>
            {{-- End step 3 --}}
            {{-- Step 4 --}}
            <div x-cloak
                 x-show="step == 4"
                 class="flex grid-cols-2 flex-col gap-4 p-4 md:grid"
                 enctype="multipart/form-data">
                <div class="flex flex-col gap-4 border-r-2 pr-4">
                    <h3>Court Information</h3>
                    <div class="flex flex-col gap-2"><label for="">Date Charged to Court</label>
                        <x-datetime-picker wire:model="date_charged_to_court"
                                           placeholder="Date Charged to Court"
                                           without-time
                                           :max="now()" />
                        <span class="text-xs text-red-500">Leave blank if not applicable</span>
                    </div>
                    <div class="flex flex-col gap-2"><label for="charge_number">Charge Number</label>
                        <input wire:model='charge_number'
                               type="text"
                               name="charge_number"
                               placeholder="Enter Charge Number"
                               class="w-full rounded border p-2"
                               value=""><span class="text-xs text-red-500">Leave blank if not applicable</span>
                    </div>
                    <div class="flex flex-col gap-2"><label for="court_information">Court Name</label>
                        <input wire:model='court_name'
                               type="text"
                               name="court_information"
                               placeholder="Enter court name"
                               class="w-full rounded border p-2"
                               value=""><span class="text-xs text-red-500">Leave blank if not applicable</span>
                    </div>
                    <div class="flex flex-col gap-2"><label for="court_number">Number Of Court</label>
                        <input wire:model='court_number'
                               type="text"
                               name="court_number"
                               placeholder="Enter court number"
                               class="w-full rounded border p-2"
                               value=""><span class="text-xs text-red-500">Leave blank if not applicable</span>
                    </div>
                    <div class="flex flex-col gap-2"><label for="court_location">Location Of Court</label>
                        <x-input wire:model='court_location'
                                 type="text"
                                 name="court_location"
                                 placeholder="Enter location of court"
                                 value="" /><span class="text-xs text-red-500">Leave
                            blank if
                            not applicable</span>
                    </div>
                    <x-select wire:model='case_status'
                              name="case_status"
                              placeholder='Complaint/Petition Status'
                              :options="$this->complaint_statuses"
                              option-label="name"
                              option-value="id"
                              option-description="description" />
                </div>
                <div class="col-start-2 mt-auto flex flex-col gap-4">
                    <button x-on:click='step = 3'
                            type="button"
                            class="btn1 relative flex items-center justify-center border-4 border-blue-950 p-4 md:w-full"><svg
                             xmlns="http://www.w3.org/2000/svg"
                             viewBox="0 0 24 24"
                             fill="currentColor"
                             data-slot="icon"
                             class="absolute left-4 top-4 h-8">
                            <path fill-rule="evenodd"
                                  d="M7.72 12.53a.75.75 0 0 1 0-1.06l7.5-7.5a.75.75 0 1 1 1.06 1.06L9.31 12l6.97 6.97a.75.75 0 1 1-1.06 1.06l-7.5-7.5Z"
                                  clip-rule="evenodd"></path>
                        </svg>Previous
                    </button>
                    <button wire:click='submit'
                            wire:loading.class='animate-pulse'
                            class="btn2 relative flex items-center justify-center bg-blue-950 p-4 text-white md:w-full">
                        <span wire:loading.remove
                              wire:target='submit'>Create</span>
                        <span wire:loading
                              wire:target='submit'>Processing...</span>
                        <svg xmlns="http://www.w3.org/2000/svg"
                             viewBox="0 0 24 24"
                             fill="currentColor"
                             data-slot="icon"
                             class="absolute right-4 top-4 h-8">
                            <path fill-rule="evenodd"
                                  d="M16.28 11.47a.75.75 0 0 1 0 1.06l-7.5 7.5a.75.75 0 0 1-1.06-1.06L14.69 12 7.72 5.03a.75.75 0 0 1 1.06-1.06l7.5 7.5Z"
                                  clip-rule="evenodd"></path>
                        </svg>
                    </button>
                </div>
            </div>
            {{-- End Step 4 --}}
        </div>
    </div>
    <div>
        <div x-cloak
             x-show="modalIsOpen"
             x-transition.opacity.duration.200ms
             x-trap.inert.noscroll="modalIsOpen"
             x-on:keydown.esc.window="modalIsOpen = false"
             x-on:click.self="modalIsOpen = false"
             x-on:new_victim_added="modalIsOpen = false"
             class="z-5 fixed inset-0 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
             role="dialog"
             aria-modal="true"
             aria-labelledby="defaultModalTitle">
            <livewire:app.complaints.create.victim wire:key='victims' />
        </div>
        <div x-cloak
             x-show="witness"
             x-transition.opacity.duration.200ms
             x-trap.inert.noscroll="witness"
             x-on:keydown.esc.window="witness = false"
             x-on:click.self="witness = false"
             x-on:new_witness_added="witness = false"
             class="z-5 fixed inset-0 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
             role="dialog"
             aria-modal="true"
             aria-labelledby="defaultModalTitle">
            <livewire:app.complaints.create.witness wire:key='witnesses' />
        </div>
    </div>
</div>
