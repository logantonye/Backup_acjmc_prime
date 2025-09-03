<div x-data="{modalIsOpen: false, step: 1, witness: false, suspect: false, suspectSelect: false}">
    <div class="md:p-6 p-4 flex flex-col gap-4 md:gap-6 h-full">
        <div class="bg-white shadow col-spn-2 h-max">
            <div class="border-b-2 border-gray-300 p-4 flex justify-between items-center">
                <h3 class="text-xl font-semibold">Create Complaint/Petition</h3>
                <div class="flex gap-2">
                    <template x-for="i in 4" :key="i">
                        <button x-on:click="step = i" class="h-4 w-4 rounded-full"
                            :class="step === i ? 'bg-blue-950' : 'bg-gray-300'" :aria-label="'Page ' + i">
                        </button>
                    </template>
                </div>
            </div>
            <x-layouts.errors />
            {{-- Step 1 --}}
            <div x-cloak x-show="step == 1" class="p-4 md:grid flex flex-col grid-cols-2 gap-4">
                <div
                    class="md:border-r-2 border-b-2 border-gray-300 md:border-b-0 pb-4 md:pb-0 md:pr-4 flex gap-4 flex-col w-full">
                    <input wire:model='crime_registration_number' type="text" name="cnumber"
                        placeholder="Crime Registration Number" class="p-2 border border-gray-300 rounded" required=""
                        value=""><input wire:model='title' type="text" name="case_title"
                        placeholder="Title of Complaint/Petition" class="p-2 border border-gray-300 rounded" required=""
                        value="">
                    <div class="flex flex-col gap-2"><label for="alleged_offence">Alleged Offence(s)</label>
                        <div class="relative z-10">
                            <x-select wire:model='offences' placeholder="Search or Select offence(s)"
                                :async-data="route('api.offences')" option-label="name" option-value="id"
                                option-description="section" multiselect />
                        </div>
                    </div>
                    <div class="flex flex-wrap gap-2 mt-2"></div>
                    <div wire:model='date_of_complaint' class="flex flex-col gap-2"><label for="">Date Of
                            Complaint/Petition</label><input type="date" name="complaint_date"
                            class="p-2 border border-gray-300 rounded" required="" max="{{ now()->toDateString() }}"
                            value="">
                    </div>
                    <input wire:model='location' type="text" name="scene_of_crime"
                        placeholder="Scene or Location Of Crime" class="p-2 border border-gray-300 rounded" required=""
                        value="">
                    <div class="flex flex-col gap-2"><label for="">Date Of Incident</label><input
                            wire:model='date_of_incident' type="date" name="incident_date"
                            class="p-2 border border-gray-300 rounded" required="" max="{{ now()->toDateString() }}"
                            value=""></div>
                    <textarea wire:model='summary' name="case_summary" placeholder="Complaint/Petition Summary"
                        class="p-2 border border-gray-300 rounded" rows="4" required=""></textarea>
                </div>
                <div class="flex flex-col gap-4">
                    <div class="border-dashed border border-gray-300 grid grid-cols-5 gap-4 p-4 text-gray-400 relative">
                        <label class="col-span-5 text-gray-700">Victim(s) / Complainant(s)</label>
                        @isset($victims)
                        @foreach ($victims as $victim)
                        <div class="flex flex-col items-center gap-1 relative group"><button type="button"
                                class="border cursor-pointer h-max aspect-square flex flex-col justify-center items-center text-blue-950 w-full relative"><svg
                                    xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                    data-slot="icon" class="h-6">
                                    <path fill-rule="evenodd"
                                        d="M7.5 6a4.5 4.5 0 1 1 9 0 4.5 4.5 0 0 1-9 0ZM3.751 20.105a8.25 8.25 0 0 1 16.498 0 .75.75 0 0 1-.437.695A18.683 18.683 0 0 1 12 22.5c-2.786 0-5.433-.608-7.812-1.7a.75.75 0 0 1-.437-.695Z"
                                        clip-rule="evenodd"></path>
                                </svg></button><small class="text-xs">{{ $victim['fname'] }} {{ $victim['lname']
                                }}</small>
                            <button wire:click="removeVictim({{ $victim['id'] }})" type="button"
                                class="absolute -top-2 -right-2 bg-white rounded-full text-red-500 opacity-100 transition-opacity duration-200"
                                title="Remove person"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                    fill="currentColor" data-slot="icon" class="h-5 w-5">
                                    <path fill-rule="evenodd"
                                        d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25Zm-1.72 6.97a.75.75 0 1 0-1.06 1.06L10.94 12l-1.72 1.72a.75.75 0 1 0 1.06 1.06L12 13.06l1.72 1.72a.75.75 0 1 0 1.06-1.06L13.06 12l1.72-1.72a.75.75 0 1 0-1.06-1.06L12 10.94l-1.72-1.72Z"
                                        clip-rule="evenodd"></path>
                                </svg>
                            </button>
                        </div>
                        @endforeach
                        @endisset
                        <button x-on:click="modalIsOpen = true" type="button"
                            class="border cursor-pointer h-max aspect-square flex justify-center items-center"><svg
                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                data-slot="icon" class="h-6">
                                <path fill-rule="evenodd"
                                    d="M12 3.75a.75.75 0 0 1 .75.75v6.75h6.75a.75.75 0 0 1 0 1.5h-6.75v6.75a.75.75 0 0 1-1.5 0v-6.75H4.5a.75.75 0 0 1 0-1.5h6.75V4.5a.75.75 0 0 1 .75-.75Z"
                                    clip-rule="evenodd"></path>
                            </svg>
                        </button>
                    </div>
                </div>
                <div class="col-start-2 flex flex-col gap-4 mt-auto">
                    <button x-on:click="step = 2"
                        class="btn2 md:w-full relative p-4 flex items-center justify-center bg-blue-950 text-white">Next<svg
                            xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" data-slot="icon"
                            class="h-8 absolute right-4 top-4">
                            <path fill-rule="evenodd"
                                d="M16.28 11.47a.75.75 0 0 1 0 1.06l-7.5 7.5a.75.75 0 0 1-1.06-1.06L14.69 12 7.72 5.03a.75.75 0 0 1 1.06-1.06l7.5 7.5Z"
                                clip-rule="evenodd"></path>
                        </svg>
                    </button>
                </div>
            </div>
            {{-- End step 1 --}}
            {{-- Step 2 --}}
            <div x-cloak x-show="step == 2" class="p-4 md:grid flex flex-col grid-cols-2 gap-4">
                <div class="border-r-2 pr-4 flex gap-4 flex-col"><input wire:model='department_assigned' type="text"
                        placeholder="Department Assigned to" class="p-2 border rounded">
                    <x-forms.multi-text-area :name="'officers'" placeholder="Investigating Police Officer/Teams Name"
                        button="Add Officer/Team" />

                    @if ($files)
                    @foreach ($files as $key => $file)
                    <div wire:key='{{ $key }}' class="flex justify-between items-center bg-gray-100 p-2 rounded mb-2">
                        <span>{{
                            $file->getClientOriginalName() }}</span>
                        <x-button wire:click="removeFile({{ $key }})" label='Remove' spinner="removeFile({{ $key }})"
                            flat red />
                    </div>
                    @endforeach
                    @endif
                    <div
                        class="file border-2 border-dashed p-8 flex flex-col justify-center items-center gap-4 text-gray-400 relative rounded">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" data-slot="icon" class="h-10">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3">
                            </path>
                        </svg>
                        <p class="text-center text-sm">Upload any relevant files or images relating to the case</p>
                        <input wire:model='files' type="file" class="h-full w-full opacity-0 absolute cursor-pointer"
                            aria-label="Upload files" accept="image/*,application/pdf" multiple="">
                    </div>
                </div>
                <div class="flex flex-col gap-4">
                    <div class="border-dashed border grid grid-cols-5 gap-4 p-4 text-gray-400 relative"><label
                            class="col-span-5 text-gray-700">Witness(es)</label>
                        @isset($witnesses)
                        @foreach ($witnesses as $witness)
                        <div class="flex flex-col items-center gap-1 relative group"><button type="button"
                                class="border cursor-pointer h-max aspect-square flex flex-col justify-center items-center text-blue-950 w-full relative"><svg
                                    xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                    data-slot="icon" class="h-6">
                                    <path fill-rule="evenodd"
                                        d="M7.5 6a4.5 4.5 0 1 1 9 0 4.5 4.5 0 0 1-9 0ZM3.751 20.105a8.25 8.25 0 0 1 16.498 0 .75.75 0 0 1-.437.695A18.683 18.683 0 0 1 12 22.5c-2.786 0-5.433-.608-7.812-1.7a.75.75 0 0 1-.437-.695Z"
                                        clip-rule="evenodd"></path>
                                </svg></button><small class="text-xs">{{ $witness['fname'] }} {{ $witness['lname']
                                }}</small>
                            <button wire:click="removeWitness({{ $witness['id'] }})" type="button"
                                class="absolute -top-2 -right-2 bg-white rounded-full text-red-500 opacity-100 transition-opacity duration-200"
                                title="Remove person"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                    fill="currentColor" data-slot="icon" class="h-5 w-5">
                                    <path fill-rule="evenodd"
                                        d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25Zm-1.72 6.97a.75.75 0 1 0-1.06 1.06L10.94 12l-1.72 1.72a.75.75 0 1 0 1.06 1.06L12 13.06l1.72 1.72a.75.75 0 1 0 1.06-1.06L13.06 12l1.72-1.72a.75.75 0 1 0-1.06-1.06L12 10.94l-1.72-1.72Z"
                                        clip-rule="evenodd"></path>
                                </svg>
                            </button>
                        </div>
                        @endforeach
                        @endisset
                        <button x-on:click="witness = true" type="button"
                            class="border cursor-pointer h-max aspect-square flex justify-center items-center"><svg
                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                data-slot="icon" class="h-6">
                                <path fill-rule="evenodd"
                                    d="M12 3.75a.75.75 0 0 1 .75.75v6.75h6.75a.75.75 0 0 1 0 1.5h-6.75v6.75a.75.75 0 0 1-1.5 0v-6.75H4.5a.75.75 0 0 1 0-1.5h6.75V4.5a.75.75 0 0 1 .75-.75Z"
                                    clip-rule="evenodd"></path>
                            </svg>
                        </button>
                    </div>
                </div>
                <div class="col-start-2 flex flex-col gap-4 mt-auto"><button x-on:click='step = 1' type="button"
                        class="btn1 md:w-full border-4 border-blue-950 relative p-4 flex items-center justify-center"><svg
                            xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" data-slot="icon"
                            class="h-8 absolute left-4 top-4">
                            <path fill-rule="evenodd"
                                d="M7.72 12.53a.75.75 0 0 1 0-1.06l7.5-7.5a.75.75 0 1 1 1.06 1.06L9.31 12l6.97 6.97a.75.75 0 1 1-1.06 1.06l-7.5-7.5Z"
                                clip-rule="evenodd"></path>
                        </svg>Previous</button><button x-on:click='step = 3'
                        class="btn2 md:w-full relative p-4 flex items-center justify-center bg-blue-950 text-white">Next<svg
                            xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" data-slot="icon"
                            class="h-8 absolute right-4 top-4">
                            <path fill-rule="evenodd"
                                d="M16.28 11.47a.75.75 0 0 1 0 1.06l-7.5 7.5a.75.75 0 0 1-1.06-1.06L14.69 12 7.72 5.03a.75.75 0 0 1 1.06-1.06l7.5 7.5Z"
                                clip-rule="evenodd"></path>
                        </svg></button></div>
            </div>
            {{-- End Step 2 --}}
            {{-- Step 3 --}}
            <div x-cloak x-show="step == 3" class="p-4 md:grid flex flex-col grid-cols-2 gap-4"
                enctype="multipart/form-data">
                <div class="border-r-2 pr-4 flex gap-4 flex-col">
                    <div x-data="{suspects: @js($suspects)}" class="flex flex-col gap-2 relative">Link Suspect(s)
                        (Optional)<div class="border-dashed border grid grid-cols-4 gap-4 p-4 text-gray-400 relative">
                            <div class="col-span-4 text-sm text-gray-500 mb-2">Linked Suspects: {{ count($suspects) }}
                            </div>
                            <template x-for="suspect in suspects" :key="suspect.id">
                                <li
                                    class="cursor-pointer p-3 rounded-lg border transition-all duration-200 bg-blue-950 text-white border-blue-950">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-3">
                                            <div
                                                class="w-5 h-5 rounded border flex items-center justify-center transition-colors border-white bg-white">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-blue-950"
                                                    viewBox="0 0 20 20" fill="currentColor">
                                                    <path fill-rule="evenodd"
                                                        d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                        clip-rule="evenodd" />
                                                </svg>
                                            </div>
                                            <div>
                                                <p class="font-medium leading-tight"
                                                    x-text="suspect.fname + ' ' + (suspect.mname || '') + ' ' + suspect.lname">
                                                </p>
                                                {{-- <p class="text-xs"
                                                    :class="isSelected(suspect.id) ? 'text-blue-200' : 'text-gray-500'">
                                                    ID: <span x-text="suspect.id"></span>
                                                </p> --}}
                                            </div>
                                        </div>
                                        <div x-show="suspect.arrest_warrant" class="flex-shrink-0">
                                            <span
                                                class="inline-flex items-center rounded-full px-2 py-1 text-xs font-medium bg-white text-blue-950">
                                                Warrant
                                            </span>
                                        </div>
                                    </div>
                                </li>
                            </template>
                            </ul>
                            <div x-data="{ isOpen: false, openedWithKeyboard: false }" class="relative"
                                x-on:keydown.esc.window="isOpen = false, openedWithKeyboard = false">
                                <!-- Toggle Button -->
                                <button type="button" x-on:click="isOpen = ! isOpen"
                                    class="inline-flex w-max sm:min-w-sm items-center gap-2 whitespace-nowrap rounded-lg border border-slate-300 bg-white px-16 py-10 text-sm font-medium tracking-wide transition hover:opacity-75 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-slate-800 dark:border-slate-700 dark:bg-slate-800 dark:focus-visible:outline-slate-300"
                                    aria-haspopup="true" x-on:keydown.space.prevent="openedWithKeyboard = true"
                                    x-on:keydown.enter.prevent="openedWithKeyboard = true"
                                    x-on:keydown.down.prevent="openedWithKeyboard = true"
                                    x-bind:class="isOpen || openedWithKeyboard ? 'text-black dark:text-white' : 'text-slate-700 dark:text-slate-300'"
                                    x-bind:aria-expanded="isOpen || openedWithKeyboard">

                                    <x-icon name='plus' />
                                </button>
                                <!-- Dropdown Menu -->
                                <div x-cloak x-show="isOpen || openedWithKeyboard" x-transition
                                    x-trap="openedWithKeyboard"
                                    x-on:click.outside="isOpen = false, openedWithKeyboard = false"
                                    x-on:keydown.down.prevent="$focus.wrap().next()"
                                    x-on:keydown.up.prevent="$focus.wrap().previous()"
                                    class="absolute top-26 left-0 flex w-max sm:min-w-sm flex-col overflow-hidden rounded-lg border border-slate-300 bg-white py-1.5 dark:border-slate-700 dark:bg-slate-800"
                                    role="menu">
                                    <button x-on:click="suspect = true"
                                        class="bg-white flex items-center space-x-3 border-b border-gray-300 px-4 py-2 text-sm text-slate-700 hover:bg-slate-800/5 hover:text-black focus-visible:bg-slate-800/10 focus-visible:text-black focus-visible:outline-hidden dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-white/5 dark:hover:text-white dark:focus-visible:bg-white/10 dark:focus-visible:text-white"
                                        role="menuitem">
                                        <x-icon name='user-plus' size="16" />
                                        <span>Create new Suspect</span>
                                    </button>
                                    <button x-on:click="suspectSelect = true"
                                        class="bg-white flex items-center space-x-3 border-t border-gray-300 px-4 py-2 text-sm text-slate-700 hover:bg-slate-800/5 hover:text-black focus-visible:bg-slate-800/10 focus-visible:text-black focus-visible:outline-hidden dark:bg-slate-800 dark:text-slate-300 dark:hover:bg-white/5 dark:hover:text-white dark:focus-visible:bg-white/10 dark:focus-visible:text-white"
                                        role="menuitem">
                                        <x-icon name='link' size="16" />
                                        <span>Link Existing Suspect</span>
                                    </button>

                                </div>
                            </div>
                        </div>
                        <div class="p-4 border-4 text-amber-500 bg-amber-100 border-amber-500 text-sm"><svg
                                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor" data-slot="icon" class="h-4 inline">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z">
                                </path>
                            </svg> You can link suspects from cases instead of trying to create them again. You can also
                            create
                            entirely new Suspects
                        </div>
                    </div>
                </div>
                <div class="col-start-2 flex flex-col gap-4 mt-auto"><button x-on:click='step = 2' type="button"
                        class="btn1 md:w-full border-4 border-blue-950 relative p-4 flex items-center justify-center"><svg
                            xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" data-slot="icon"
                            class="h-8 absolute left-4 top-4">
                            <path fill-rule="evenodd"
                                d="M7.72 12.53a.75.75 0 0 1 0-1.06l7.5-7.5a.75.75 0 1 1 1.06 1.06L9.31 12l6.97 6.97a.75.75 0 1 1-1.06 1.06l-7.5-7.5Z"
                                clip-rule="evenodd"></path>
                        </svg>Previous</button><button x-on:click='step = 4'
                        class="btn2 md:w-full relative p-4 flex items-center justify-center bg-blue-950 text-white">Next<svg
                            xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" data-slot="icon"
                            class="h-8 absolute right-4 top-4">
                            <path fill-rule="evenodd"
                                d="M16.28 11.47a.75.75 0 0 1 0 1.06l-7.5 7.5a.75.75 0 0 1-1.06-1.06L14.69 12 7.72 5.03a.75.75 0 0 1 1.06-1.06l7.5 7.5Z"
                                clip-rule="evenodd"></path>
                        </svg></button></div>
            </div>
            {{-- End step 3 --}}
            {{-- Step 4 --}}
            <div x-cloak x-show="step == 4" class="p-4 md:grid flex flex-col grid-cols-2 gap-4"
                enctype="multipart/form-data">
                <div class="border-r-2 pr-4 flex gap-4 flex-col">
                    <h3>Court Information</h3>
                    <div class="flex flex-col gap-2"><label for="">Date Charged to Court</label>
                        <x-datetime-picker wire:model="date_charged_to_court" placeholder="Date Charged to Court"
                            without-time :max="now()" />
                        <span class="text-xs text-red-500">Leave blank if not applicable</span>
                    </div>
                    <div class="flex flex-col gap-2"><label for="charge_number">Charge Number</label>
                        <input wire:model='charge_number' type="text" name="charge_number"
                            placeholder="Enter Charge Number" class="p-2 border rounded w-full" value=""><span
                            class="text-xs text-red-500">Leave blank if not applicable</span>
                    </div>
                    <div class="flex flex-col gap-2"><label for="court_information">Court Name</label>
                        <input wire:model='court_name' type="text" name="court_information"
                            placeholder="Enter court name" class="p-2 border rounded w-full" value=""><span
                            class="text-xs text-red-500">Leave blank if not applicable</span>
                    </div>
                    <div class="flex flex-col gap-2"><label for="court_number">Number Of Court</label>
                        <input wire:model='court_number' type="text" name="court_number"
                            placeholder="Enter court number" class="p-2 border rounded w-full" value=""><span
                            class="text-xs text-red-500">Leave blank if not applicable</span>
                    </div>
                    <div class="flex flex-col gap-2"><label for="court_location">Location Of Court</label>
                        <x-input wire:model='court_location' type="text" name="court_location"
                            placeholder="Enter location of court" value="" /><span class="text-xs text-red-500">Leave
                            blank if
                            not applicable</span>
                    </div>
                    <x-select wire:model='case_status' name="case_status" placeholder='Complaint/Petition Status'
                        :options="$this->complaint_statuses" option-label="name" option-value="id"
                        option-description="description" />
                </div>
                <div class="col-start-2 flex flex-col gap-4 mt-auto">
                    <button x-on:click='step = 3' type="button"
                        class="btn1 md:w-full border-4 border-blue-950 relative p-4 flex items-center justify-center"><svg
                            xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" data-slot="icon"
                            class="h-8 absolute left-4 top-4">
                            <path fill-rule="evenodd"
                                d="M7.72 12.53a.75.75 0 0 1 0-1.06l7.5-7.5a.75.75 0 1 1 1.06 1.06L9.31 12l6.97 6.97a.75.75 0 1 1-1.06 1.06l-7.5-7.5Z"
                                clip-rule="evenodd"></path>
                        </svg>Previous
                    </button>
                    <button wire:click='submit' wire:loading.class='animate-pulse'
                        class="btn2 md:w-full relative p-4 flex items-center justify-center bg-blue-950 text-white">
                        <span wire:loading.remove>Create</span>
                        <span wire:loading>Processing...</span>
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" data-slot="icon"
                            class="h-8 absolute right-4 top-4">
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
        <div x-cloak x-show="modalIsOpen" x-transition.opacity.duration.200ms x-trap.inert.noscroll="modalIsOpen"
            x-on:keydown.esc.window="modalIsOpen = false" x-on:click.self="modalIsOpen = false"
            x-on:new_victim_added="modalIsOpen = false"
            class="fixed inset-0 z-50 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
            role="dialog" aria-modal="true" aria-labelledby="defaultModalTitle">
            <livewire:app.complaints.create.victim />
        </div>
        <div x-cloak x-show="witness" x-transition.opacity.duration.200ms x-trap.inert.noscroll="witness"
            x-on:keydown.esc.window="witness = false" x-on:click.self="witness = false"
            x-on:new_witness_added="witness = false"
            class="fixed inset-0 z-50 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
            role="dialog" aria-modal="true" aria-labelledby="defaultModalTitle">
            <livewire:app.complaints.create.witness />
        </div>
        <div x-cloak x-show="suspect" x-transition.opacity.duration.200ms x-trap.inert.noscroll="suspect"
            x-on:keydown.esc.window="suspect = false" x-on:click.self="suspect = false"
            x-on:new_suspect_added="suspect = false"
            class="fixed inset-0 z-50 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
            role="dialog" aria-modal="true" aria-labelledby="defaultModalTitle">
            <livewire:app.complaints.create.suspect />
        </div>

        <div x-cloak x-show="suspectSelect" x-transition.opacity.duration.200ms x-trap.inert.noscroll="suspectSelect"
            x-on:keydown.esc.window="suspectSelect = false" x-on:click.self="suspectSelect = false"
            class="fixed inset-0 z-50 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
            role="dialog" aria-modal="true" aria-labelledby="defaultModalTitle">
            <livewire:app.complaints.create.suspects />
        </div>

    </div>
</div>
