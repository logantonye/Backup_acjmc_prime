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
                <h3 id="editPartyModalTitle"
                    class="text-lg font-semibold text-gray-900">Edit Party</h3>
                @if ($party)
                    <p class="text-sm text-gray-500">{{ $party->fullName() }}</p>
                @endif
            </div>
        </div>
        <button x-on:click="editParty = false"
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
             x-data="{ activeTab: 'personal' }">
            <!-- Tab Navigation -->
            <div class="border-b border-gray-200">
                <nav class="-mb-px flex space-x-8"
                     aria-label="Tabs">
                    <button @click="activeTab = 'personal'"
                            :class="activeTab === 'personal' ? 'border-blue-500 text-blue-600' :
                                'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                            class="whitespace-nowrap border-b-2 px-1 py-2 text-sm font-medium">
                        Personal Information
                    </button>
                    <button @click="activeTab = 'contact'"
                            :class="activeTab === 'contact' ? 'border-blue-500 text-blue-600' :
                                'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                            class="whitespace-nowrap border-b-2 px-1 py-2 text-sm font-medium">
                        Contact & Location
                    </button>
                    <button @click="activeTab = 'status'"
                            :class="activeTab === 'status' ? 'border-blue-500 text-blue-600' :
                                'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                            class="whitespace-nowrap border-b-2 px-1 py-2 text-sm font-medium">
                        Status & Details
                    </button>
                </nav>
            </div>

            <!-- Personal Information Tab -->
            <div x-show="activeTab === 'personal'"
                 x-transition>
                <!-- Non-editable name display -->
                @if ($party)
                    <div class="mb-6 rounded-lg bg-gray-50 p-4">
                        <h4 class="mb-2 text-sm font-medium text-gray-700">Name (Not Editable)</h4>
                        <p class="text-lg font-semibold text-gray-900">{{ $party->fname }} {{ $party->lname }}
                        </p>
                        <p class="text-sm text-gray-500">First and last names cannot be modified</p>
                    </div>
                @endif

                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                    <!-- Middle Name -->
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

                    <!-- Gender -->
                    <div class="space-y-2">
                        <label class="block text-sm font-medium text-gray-700">Gender</label>
                        <select wire:model="gender"
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="">Select Gender</option>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                            <option value="Other">Other</option>
                        </select>
                        @error('gender')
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

            <!-- Contact & Location Tab -->
            <div x-show="activeTab === 'contact'"
                 x-transition>
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                    <!-- Phone -->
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

                    <!-- Email -->
                    <div class="space-y-2">
                        <label class="block text-sm font-medium text-gray-700">Email Address</label>
                        <input type="email"
                               wire:model="email"
                               placeholder="Enter email address"
                               class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                        @error('email')
                            <p class="text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Nationality -->
                    <div class="space-y-2 md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700">Nationality</label>
                        <x-forms.nationality-input wire:model.live="nationality" name="nationality" />
                        @error('nationality')
                            <p class="text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    @if ($nationality === 'Nigerian')
                        <!-- State -->
                        <div class="space-y-2">
                            <label class="block text-sm font-medium text-gray-700">State of Origin</label>
                            <select wire:model="state"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="">Select State</option>
                                <!-- You would need to add states data here -->
                            </select>
                            @error('state')
                                <p class="text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- LGA -->
                        <div class="space-y-2">
                            <label class="block text-sm font-medium text-gray-700">Local Government Area
                                (LGA)</label>
                            <input type="text"
                                   wire:model="lga"
                                   placeholder="Enter LGA"
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                            @error('lga')
                                <p class="text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    @elseif ($nationality && $nationality !== '')
                        <!-- State -->
                        <div class="space-y-2">
                            <label class="block text-sm font-medium text-gray-700">State/Province</label>
                            <input type="text"
                                   wire:model="state"
                                   placeholder="Enter state or province"
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                            @error('state')
                                <p class="text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- LGA -->
                        <div class="space-y-2">
                            <label class="block text-sm font-medium text-gray-700">City/District</label>
                            <input type="text"
                                   wire:model="lga"
                                   placeholder="Enter city or district"
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                            @error('lga')
                                <p class="text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    @endif
                </div>
            </div>

            <!-- Status & Details Tab -->
            <div x-show="activeTab === 'status'"
                 x-transition>
                <div class="grid grid-cols-1 gap-6">
                    <!-- Party Status -->
                    <div class="space-y-2">
                        <label class="block text-sm font-medium text-gray-700">Party Status</label>
                        <select wire:model="status_id"
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="">Select Status</option>
                            @if ($this->statuses && $this->statuses->count() > 0)
                                @foreach ($this->statuses as $status)
                                    <option value="{{ $status->id }}">{{ $status->name }}</option>
                                @endforeach
                            @endif
                        </select>
                        @error('status_id')
                            <p class="text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Footer -->
    <div class="flex justify-between border-t border-gray-200 bg-gray-50 px-6 py-4">
        <button x-on:click="editParty = false"
                class="inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-xs font-semibold uppercase tracking-widest text-gray-700 shadow-sm transition duration-150 ease-in-out hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2">
            Cancel
        </button>

        <button wire:click="updateParty"
                wire:loading.attr="disabled"
                class="inline-flex items-center rounded-md border border-transparent bg-blue-600 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-white transition duration-150 ease-in-out hover:bg-blue-700 focus:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 active:bg-blue-900 disabled:opacity-50">
            <div wire:loading
                 wire:target="updateParty"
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
                  wire:target="updateParty">
                Update Party
            </span>
        </button>
    </div>

</div>
