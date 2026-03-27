<div>
    <!-- Custom Modal -->
    <div x-cloak
         x-show="$wire.showModal"
         x-transition.opacity.duration.200ms
         x-trap.inert.noscroll="$wire.showModal"
         @keydown.esc.window="$wire.showModal = false"
         @click.self="$wire.showModal = false"
         class="fixed inset-0 z-50 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
         role="dialog"
         aria-modal="true"
         aria-labelledby="editSuspectModalTitle">

        <div class="relative max-h-full w-full max-w-4xl overflow-hidden rounded-lg bg-white shadow-xl">
            <!-- Modal Header -->
            <div class="flex items-center justify-between border-b border-gray-200 p-6">
                <div class="flex items-center gap-3">
                    <svg class="h-6 w-6 text-blue-600"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    <div>
                        <h3 id="editSuspectModalTitle"
                            class="text-lg font-semibold text-gray-900">Edit Suspect</h3>
                        @if ($suspect)
                            <p class="text-sm text-gray-500">{{ $suspect->fullName() }}</p>
                        @endif
                    </div>
                </div>
                <button wire:click="closeModal"
                        type="button"
                        class="rounded-md bg-white text-gray-400 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                    <span class="sr-only">Close</span>
                    <svg class="h-6 w-6"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Modal Body -->
            <div class="max-h-96 overflow-y-auto p-6">
                <div class="space-y-6"
                     x-data="{ activeTab: 'basic' }">
                    <!-- Tab Navigation -->
                    <div class="border-b border-gray-200">
                        <nav class="-mb-px flex space-x-8"
                             aria-label="Tabs">
                            <button @click="activeTab = 'basic'"
                                    :class="activeTab === 'basic' ? 'border-blue-500 text-blue-600' :
                                        'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                                    class="whitespace-nowrap border-b-2 px-1 py-2 text-sm font-medium">
                                Basic Information
                            </button>
                            {{-- <button @click="activeTab = 'personal'"
                                    :class="activeTab === 'personal' ? 'border-blue-500 text-blue-600' :
                                        'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                                    class="whitespace-nowrap border-b-2 px-1 py-2 text-sm font-medium">
                                Personal Details
                            </button>
                            <button @click="activeTab = 'evidence'"
                                    :class="activeTab === 'evidence' ? 'border-blue-500 text-blue-600' :
                                        'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                                    class="whitespace-nowrap border-b-2 px-1 py-2 text-sm font-medium">
                                Evidence & Items
                            </button>
                            <button @click="activeTab = 'surety'"
                                    :class="activeTab === 'surety' ? 'border-blue-500 text-blue-600' :
                                        'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                                    class="whitespace-nowrap border-b-2 px-1 py-2 text-sm font-medium">
                                Surety Information
                            </button> --}}
                        </nav>
                    </div>

                    <!-- Basic Information Tab -->
                    <div x-show="activeTab === 'basic'"
                         x-transition>
                        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                            <!-- Suspect Status -->
                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-gray-700">Suspect Status</label>
                                <select wire:model="suspect_status_id"
                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    <option value="">Select Status</option>
                                    @if ($this->statuses && $this->statuses->count() > 0)
                                        @foreach ($this->statuses as $status)
                                            <option value="{{ $status->id }}">{{ $status->name }}</option>
                                        @endforeach
                                    @endif
                                </select>
                                @error('suspect_status_id')
                                    <p class="text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Location of Arrest -->
                            {{-- <div class="space-y-2">
                                <label class="block text-sm font-medium text-gray-700">Location of Arrest</label>
                                <input type="text"
                                       wire:model="location_of_arrest"
                                       placeholder="Enter location of arrest"
                                       @if ($suspect && $suspect->location_of_arrest) disabled @endif
                                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 disabled:bg-gray-100" />
                                @if ($suspect && $suspect->location_of_arrest)
                                    <p class="text-xs text-gray-500">Current: {{ $suspect->location_of_arrest }}</p>
                                @endif
                                @error('location_of_arrest')
                                    <p class="text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div> --}}

                            <!-- Date of Detention -->
                            {{-- <div class="space-y-2">
                                <label class="block text-sm font-medium text-gray-700">Date of Detention</label>
                                <input type="date"
                                       wire:model="detained_at"
                                       @if ($suspect && $suspect->detained_at) disabled @endif
                                       max="{{ now()->format('Y-m-d') }}"
                                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 disabled:bg-gray-100" />
                                @if ($suspect && $suspect->detained_at)
                                    <p class="text-xs text-gray-500">Current:
                                        {{ $suspect->detained_at->format('F j, Y') }}</p>
                                @endif
                                @error('detained_at')
                                    <p class="text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div> --}}

                            <!-- Date of Release -->
                            {{-- <div class="space-y-2">
                                <label class="block text-sm font-medium text-gray-700">Date of Release</label>
                                <input type="date"
                                       wire:model="released_at"
                                       @if ($suspect && $suspect->released_at) disabled @endif
                                       x-bind:min="$wire.detained_at"
                                       max="{{ now()->format('Y-m-d') }}"
                                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 disabled:bg-gray-100" />
                                @if ($suspect && $suspect->released_at)
                                    <p class="text-xs text-gray-500">Current:
                                        {{ $suspect->released_at->format('F j, Y') }}</p>
                                @endif
                                @error('released_at')
                                    <p class="text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div> --}}
                        </div>
                    </div>

                    <!-- Personal Details Tab -->
                    <div x-show="activeTab === 'personal'"
                         x-transition>
                        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                            <!-- Other Names (Middle Name) -->
                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-gray-700">Other Names</label>
                                <input type="text"
                                       wire:model="mname"
                                       placeholder="Enter other names"
                                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                                @error('mname')
                                    <p class="text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Phone Number -->
                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-gray-700">Phone Number</label>
                                <input type="tel"
                                       wire:model="phone"
                                       placeholder="Enter phone number"
                                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                                @error('phone')
                                    <p class="text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- State -->
                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-gray-700">State</label>
                                <input type="text"
                                       wire:model="state"
                                       placeholder="Enter state"
                                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                                @error('state')
                                    <p class="text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- LGA -->
                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-gray-700">LGA</label>
                                <input type="text"
                                       wire:model="lga"
                                       placeholder="Enter LGA"
                                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                                @error('lga')
                                    <p class="text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Date of Birth -->
                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-gray-700">Date of Birth</label>
                                <input type="date"
                                       wire:model="dob"
                                       max="{{ now()->format('Y-m-d') }}"
                                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                                @error('dob')
                                    <p class="text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Occupation -->
                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-gray-700">Occupation</label>
                                <input type="text"
                                       wire:model="occupation"
                                       placeholder="Enter occupation"
                                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                                @error('occupation')
                                    <p class="text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Religion -->
                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-gray-700">Religion</label>
                                <input type="text"
                                       wire:model="religion"
                                       placeholder="Enter religion"
                                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                                @error('religion')
                                    <p class="text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Tribe -->
                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-gray-700">Tribe</label>
                                <input type="text"
                                       wire:model="tribe"
                                       placeholder="Enter tribe"
                                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                                @error('tribe')
                                    <p class="text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Evidence & Items Tab -->
                    <div x-show="activeTab === 'evidence'"
                         x-transition>
                        <div class="space-y-4">
                            <p class="text-sm text-gray-600">
                                Add or update evidence and items found with the suspect.
                            </p>

                            <div class="grid grid-cols-1 gap-6">
                                <!-- Items -->
                                <div class="space-y-2">
                                    <label class="block text-sm font-medium text-gray-700">Items Found</label>
                                    <textarea wire:model="items"
                                              rows="4"
                                              placeholder="Describe items found with the suspect..."
                                              class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"></textarea>
                                    @error('items')
                                        <p class="text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Exhibits -->
                                <div class="space-y-2">
                                    <label class="block text-sm font-medium text-gray-700">Exhibits</label>
                                    <textarea wire:model="exhibits"
                                              rows="4"
                                              placeholder="Describe exhibits collected..."
                                              class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"></textarea>
                                    @error('exhibits')
                                        <p class="text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Surety Information Tab -->
                    <div x-show="activeTab === 'surety'"
                         x-transition>
                        <div class="space-y-4">
                            <p class="text-sm text-gray-600">
                                Add or update surety (bail) information for this suspect.
                            </p>

                            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                                <!-- Surety Name -->
                                <div class="space-y-2">
                                    <label class="block text-sm font-medium text-gray-700">Surety Name</label>
                                    <input type="text"
                                           wire:model="surety_name"
                                           placeholder="Enter surety name"
                                           class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                                    @error('surety_name')
                                        <p class="text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Surety Gender -->
                                <div class="space-y-2">
                                    <label class="block text-sm font-medium text-gray-700">Surety Gender</label>
                                    <select wire:model="surety_gender"
                                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                        <option value="">Select Gender</option>
                                        <option value="Male">Male</option>
                                        <option value="Female">Female</option>
                                        <option value="Other">Other</option>
                                    </select>
                                    @error('surety_gender')
                                        <p class="text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Surety Nationality -->
                                <div class="space-y-2">
                                    <label class="block text-sm font-medium text-gray-700">Surety Nationality</label>
                                    <input type="text"
                                           wire:model="surety_nationality"
                                           placeholder="Enter nationality"
                                           class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                                    @error('surety_nationality')
                                        <p class="text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Surety State -->
                                <div class="space-y-2">
                                    <label class="block text-sm font-medium text-gray-700">Surety State</label>
                                    <input type="text"
                                           wire:model="surety_state"
                                           placeholder="Enter state"
                                           class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                                    @error('surety_state')
                                        <p class="text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Surety LGA -->
                                <div class="space-y-2">
                                    <label class="block text-sm font-medium text-gray-700">Surety LGA</label>
                                    <input type="text"
                                           wire:model="surety_lga"
                                           placeholder="Enter local government area"
                                           class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                                    @error('surety_lga')
                                        <p class="text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Surety Date of Birth -->
                                <div class="space-y-2">
                                    <label class="block text-sm font-medium text-gray-700">Surety Date of Birth</label>
                                    <input type="date"
                                           wire:model="surety_dob"
                                           max="{{ now()->subYears(18)->format('Y-m-d') }}"
                                           class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                                    @error('surety_dob')
                                        <p class="text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Surety Occupation -->
                                <div class="space-y-2">
                                    <label class="block text-sm font-medium text-gray-700">Surety Occupation</label>
                                    <input type="text"
                                           wire:model="surety_occupation"
                                           placeholder="Enter occupation"
                                           class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                                    @error('surety_occupation')
                                        <p class="text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Date of Bail -->
                                <div class="space-y-2">
                                    <label class="block text-sm font-medium text-gray-700">Date of Bail</label>
                                    <input type="date"
                                           wire:model="bailed_at"
                                           max="{{ now()->format('Y-m-d') }}"
                                           class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                                    @error('bailed_at')
                                        <p class="text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Surety Address -->
                                <div class="space-y-2 md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-700">Surety Address</label>
                                    <textarea wire:model="surety_address"
                                              placeholder="Enter surety address"
                                              rows="3"
                                              class="w-full resize-none rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"></textarea>
                                    @error('surety_address')
                                        <p class="text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="flex justify-between border-t border-gray-200 bg-gray-50 px-6 py-4">
                    <button wire:click="closeModal"
                            class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-xs font-semibold uppercase tracking-widest text-gray-700 shadow-sm transition duration-150 ease-in-out hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
                        Cancel
                    </button>

                    <button wire:click="updateSuspect"
                            wire:loading.attr="disabled"
                            class="inline-flex items-center rounded-md border border-transparent bg-blue-600 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-white transition duration-150 ease-in-out hover:bg-blue-700 focus:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 active:bg-blue-900 disabled:opacity-50">
                        <div wire:loading
                             wire:target="updateSuspect"
                             class="flex items-center">
                            <svg class="-ml-1 mr-2 h-4 w-4 animate-spin text-white"
                                 xmlns="http://www.w3.org/2000/svg"
                                 fill="none"
                                 viewBox="0 0 24 24">
                                <circle class="opacity-25"
                                        cx="12"
                                        cy="12"
                                        r="10"
                                        stroke="currentColor"
                                        stroke-width="4"></circle>
                                <path class="opacity-75"
                                      fill="currentColor"
                                      d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                </path>
                            </svg>
                            Updating...
                        </div>
                        <span wire:loading.remove
                              wire:target="updateSuspect">
                            Update Suspect
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </div>
