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
         aria-labelledby="editComplaintModalTitle">

        <div class="relative max-h-full w-full max-w-5xl overflow-hidden rounded-lg bg-white shadow-xl">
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
                              d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <div>
                        <h3 id="editComplaintModalTitle"
                            class="text-lg font-semibold text-gray-900">Edit Complaint</h3>
                        @if ($complaint)
                            <p class="text-sm text-gray-500">{{ $complaint->title }}</p>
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
                     x-data="{ activeTab: 'status' }">
                    <!-- Tab Navigation -->
                    <div class="border-b border-gray-200">
                        <nav class="-mb-px flex space-x-8"
                             aria-label="Tabs">
                            <button @click="activeTab = 'status'"
                                    :class="activeTab === 'status' ? 'border-blue-500 text-blue-600' :
                                        'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                                    class="whitespace-nowrap border-b-2 px-1 py-2 text-sm font-medium">
                                Status & Info
                            </button>
                            <button @click="activeTab = 'victims'"
                                    :class="activeTab === 'victims' ? 'border-blue-500 text-blue-600' :
                                        'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                                    class="whitespace-nowrap border-b-2 px-1 py-2 text-sm font-medium">
                                Victims ({{ count($selectedVictims) }})
                            </button>
                            <button @click="activeTab = 'witnesses'"
                                    :class="activeTab === 'witnesses' ? 'border-blue-500 text-blue-600' :
                                        'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                                    class="whitespace-nowrap border-b-2 px-1 py-2 text-sm font-medium">
                                Witnesses ({{ count($selectedWitnesses) }})
                            </button>
                            <button @click="activeTab = 'suspects'"
                                    :class="activeTab === 'suspects' ? 'border-blue-500 text-blue-600' :
                                        'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                                    class="whitespace-nowrap border-b-2 px-1 py-2 text-sm font-medium">
                                Suspects ({{ count($selectedSuspects) }})
                            </button>
                        </nav>
                    </div>

                    <!-- Status & Info Tab -->
                    <div x-show="activeTab === 'status'"
                         x-transition>
                        <div class="space-y-4">
                            <p class="text-sm text-gray-600">
                                Update the complaint status and basic information.
                            </p>

                            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                                <!-- Complaint Status -->
                                <div class="space-y-2">
                                    <label class="block text-sm font-medium text-gray-700">Complaint Status</label>
                                    <select wire:model="complaint_status_id"
                                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                        <option value="">Select Status</option>
                                        @if ($this->statuses && $this->statuses->count() > 0)
                                            @foreach ($this->statuses as $status)
                                                <option value="{{ $status->id }}">{{ $status->name }}</option>
                                            @endforeach
                                        @endif
                                    </select>
                                    @error('complaint_status_id')
                                        <p class="text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Alleged Offences -->
                                <div class="space-y-2 md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-700">Alleged Offence(s)</label>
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
                                    @error('offences')
                                        <p class="text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Charge Number -->
                                <div class="space-y-2">
                                    <label class="block text-sm font-medium text-gray-700">Charge Number</label>
                                    <input type="text"
                                           wire:model="charge_number"
                                           placeholder="Enter charge number"
                                           class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    @error('charge_number')
                                        <p class="text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Department -->
                                <div class="space-y-2">
                                    <label class="block text-sm font-medium text-gray-700">Department</label>
                                    <input type="text"
                                           wire:model="department"
                                           placeholder="Enter department"
                                           class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    @error('department')
                                        <p class="text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Court Name -->
                                <div class="space-y-2">
                                    <label class="block text-sm font-medium text-gray-700">Court Name</label>
                                    <input type="text"
                                           wire:model="court_name"
                                           placeholder="Enter court name"
                                           class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    @error('court_name')
                                        <p class="text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Officers -->
                                <div class="space-y-2">
                                    <label class="block text-sm font-medium text-gray-700">Officers</label>
                                    <x-forms.multi-text-area :name="'officers'"
                                                             placeholder="Investigating Police Officer/Teams Name"
                                                             button="Add Officer/Team" />
                                    @error('officers')
                                        <p class="text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Summary/Description (spans full width) -->
                                <div class="space-y-2 md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-700">Summary</label>
                                    <textarea wire:model="description"
                                              rows="4"
                                              placeholder="Enter complaint summary/description"
                                              class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"></textarea>
                                    @error('description')
                                        <p class="text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- Complaint Info (Read-only) -->
                                @if ($complaint)
                                    <div class="space-y-2">
                                        <label class="block text-sm font-medium text-gray-700">Crime Registration
                                            Number</label>
                                        <input type="text"
                                               value="{{ $complaint->crime_number }}"
                                               disabled
                                               class="w-full rounded-md border-gray-300 bg-gray-100 shadow-sm">
                                    </div>

                                    <div class="space-y-2">
                                        <label class="block text-sm font-medium text-gray-700">Date of
                                            Complaint</label>
                                        <input type="text"
                                               value="{{ $complaint->complaint_at?->format('F j, Y') }}"
                                               disabled
                                               class="w-full rounded-md border-gray-300 bg-gray-100 shadow-sm">
                                    </div>

                                    <div class="space-y-2">
                                        <label class="block text-sm font-medium text-gray-700">Date of Incident</label>
                                        <input type="text"
                                               value="{{ $complaint->incident_at?->format('F j, Y') }}"
                                               disabled
                                               class="w-full rounded-md border-gray-300 bg-gray-100 shadow-sm">
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Victims Tab -->
                    <div x-show="activeTab === 'victims'"
                         x-transition>
                        <div class="space-y-4">
                            <p class="text-sm text-gray-600">
                                Add or remove victims associated with this complaint.
                            </p>

                            <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                                <!-- Current Victims -->
                                <div>
                                    <h4 class="mb-3 font-medium text-gray-900">Current Victims
                                        ({{ count($selectedVictims) }})</h4>
                                    <div class="max-h-40 space-y-2 overflow-y-auto">
                                        @forelse ($selectedVictims as $victim)
                                            <div class="flex items-center justify-between rounded-lg bg-blue-50 p-3">
                                                <div class="flex-1">
                                                    <p class="font-medium text-gray-900">{{ $victim['name'] }}</p>
                                                    <p class="text-sm text-gray-500">
                                                        {{ $victim['email'] ?: 'No email' }} •
                                                        {{ $victim['phone'] ?: 'No phone' }}</p>
                                                </div>
                                                <button wire:click="removeVictim({{ $victim['id'] }})"
                                                        class="p-1 text-red-600 hover:text-red-800">
                                                    <svg class="h-4 w-4"
                                                         fill="none"
                                                         stroke="currentColor"
                                                         viewBox="0 0 24 24">
                                                        <path stroke-linecap="round"
                                                              stroke-linejoin="round"
                                                              stroke-width="2"
                                                              d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                        </path>
                                                    </svg>
                                                </button>
                                            </div>
                                        @empty
                                            <p class="py-4 text-center text-gray-500">No victims currently linked</p>
                                        @endforelse
                                    </div>
                                </div>

                                <!-- Available Victims -->
                                <div>
                                    <h4 class="mb-3 font-medium text-gray-900">Available Victims
                                        ({{ count($availableVictims) }})</h4>
                                    <div class="max-h-40 space-y-2 overflow-y-auto">
                                        @forelse ($availableVictims as $victim)
                                            <div class="flex items-center justify-between rounded-lg bg-gray-50 p-3">
                                                <div class="flex-1">
                                                    <p class="font-medium text-gray-900">{{ $victim['name'] }}</p>
                                                    <p class="text-sm text-gray-500">
                                                        {{ $victim['email'] ?: 'No email' }} •
                                                        {{ $victim['phone'] ?: 'No phone' }}</p>
                                                </div>
                                                <button wire:click="addVictim({{ $victim['id'] }})"
                                                        class="p-1 text-blue-600 hover:text-blue-800">
                                                    <svg class="h-4 w-4"
                                                         fill="none"
                                                         stroke="currentColor"
                                                         viewBox="0 0 24 24">
                                                        <path stroke-linecap="round"
                                                              stroke-linejoin="round"
                                                              stroke-width="2"
                                                              d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                                    </svg>
                                                </button>
                                            </div>
                                        @empty
                                            <p class="py-4 text-center text-gray-500">No available victims to add</p>
                                        @endforelse
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Witnesses Tab -->
                    <div x-show="activeTab === 'witnesses'"
                         x-transition>
                        <div class="space-y-4">
                            <p class="text-sm text-gray-600">
                                Add or remove witnesses associated with this complaint.
                            </p>

                            <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                                <!-- Current Witnesses -->
                                <div>
                                    <h4 class="mb-3 font-medium text-gray-900">Current Witnesses
                                        ({{ count($selectedWitnesses) }})</h4>
                                    <div class="max-h-40 space-y-2 overflow-y-auto">
                                        @forelse ($selectedWitnesses as $witness)
                                            <div class="flex items-center justify-between rounded-lg bg-green-50 p-3">
                                                <div class="flex-1">
                                                    <p class="font-medium text-gray-900">{{ $witness['name'] }}</p>
                                                    <p class="text-sm text-gray-500">
                                                        {{ $witness['email'] ?: 'No email' }} •
                                                        {{ $witness['phone'] ?: 'No phone' }}</p>
                                                </div>
                                                <button wire:click="removeWitness({{ $witness['id'] }})"
                                                        class="p-1 text-red-600 hover:text-red-800">
                                                    <svg class="h-4 w-4"
                                                         fill="none"
                                                         stroke="currentColor"
                                                         viewBox="0 0 24 24">
                                                        <path stroke-linecap="round"
                                                              stroke-linejoin="round"
                                                              stroke-width="2"
                                                              d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                        </path>
                                                    </svg>
                                                </button>
                                            </div>
                                        @empty
                                            <p class="py-4 text-center text-gray-500">No witnesses currently linked</p>
                                        @endforelse
                                    </div>
                                </div>

                                <!-- Available Witnesses -->
                                <div>
                                    <h4 class="mb-3 font-medium text-gray-900">Available Witnesses
                                        ({{ count($availableWitnesses) }})</h4>
                                    <div class="max-h-40 space-y-2 overflow-y-auto">
                                        @forelse ($availableWitnesses as $witness)
                                            <div class="flex items-center justify-between rounded-lg bg-gray-50 p-3">
                                                <div class="flex-1">
                                                    <p class="font-medium text-gray-900">{{ $witness['name'] }}</p>
                                                    <p class="text-sm text-gray-500">
                                                        {{ $witness['email'] ?: 'No email' }} •
                                                        {{ $witness['phone'] ?: 'No phone' }}</p>
                                                </div>
                                                <button wire:click="addWitness({{ $witness['id'] }})"
                                                        class="p-1 text-green-600 hover:text-green-800">
                                                    <svg class="h-4 w-4"
                                                         fill="none"
                                                         stroke="currentColor"
                                                         viewBox="0 0 24 24">
                                                        <path stroke-linecap="round"
                                                              stroke-linejoin="round"
                                                              stroke-width="2"
                                                              d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                                    </svg>
                                                </button>
                                            </div>
                                        @empty
                                            <p class="py-4 text-center text-gray-500">No available witnesses to add</p>
                                        @endforelse
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Suspects Tab -->
                    <div x-show="activeTab === 'suspects'"
                         x-transition>
                        <div class="space-y-4">
                            <p class="text-sm text-gray-600">
                                Add or remove suspects linked to this complaint.
                            </p>

                            <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                                <!-- Current Suspects -->
                                <div>
                                    <h4 class="mb-3 font-medium text-gray-900">Current Suspects
                                        ({{ count($selectedSuspects) }})</h4>
                                    <div class="max-h-40 space-y-2 overflow-y-auto">
                                        @forelse ($selectedSuspects as $suspect)
                                            <div class="flex items-center justify-between rounded-lg bg-orange-50 p-3">
                                                <div class="flex-1">
                                                    <p class="font-medium text-gray-900">{{ $suspect['name'] }}</p>
                                                    <p class="text-sm text-gray-500">
                                                        {{ $suspect['status'] ?: 'No status' }} •
                                                        {{ $suspect['nationality'] ?: 'No nationality' }}</p>
                                                </div>
                                                <button wire:click="removeSuspect({{ $suspect['id'] }})"
                                                        class="p-1 text-red-600 hover:text-red-800">
                                                    <svg class="h-4 w-4"
                                                         fill="none"
                                                         stroke="currentColor"
                                                         viewBox="0 0 24 24">
                                                        <path stroke-linecap="round"
                                                              stroke-linejoin="round"
                                                              stroke-width="2"
                                                              d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                        </path>
                                                    </svg>
                                                </button>
                                            </div>
                                        @empty
                                            <p class="py-4 text-center text-gray-500">No suspects currently linked</p>
                                        @endforelse
                                    </div>
                                </div>

                                <!-- Available Suspects -->
                                <div>
                                    <h4 class="mb-3 font-medium text-gray-900">Available Suspects
                                        ({{ count($availableSuspects) }})</h4>
                                    <div class="max-h-40 space-y-2 overflow-y-auto">
                                        @forelse ($availableSuspects as $suspect)
                                            <div class="flex items-center justify-between rounded-lg bg-gray-50 p-3">
                                                <div class="flex-1">
                                                    <p class="font-medium text-gray-900">{{ $suspect['name'] }}</p>
                                                    <p class="text-sm text-gray-500">
                                                        {{ $suspect['status'] ?: 'No status' }} •
                                                        {{ $suspect['nationality'] ?: 'No nationality' }}</p>
                                                </div>
                                                <button wire:click="addSuspect({{ $suspect['id'] }})"
                                                        class="p-1 text-orange-600 hover:text-orange-800">
                                                    <svg class="h-4 w-4"
                                                         fill="none"
                                                         stroke="currentColor"
                                                         viewBox="0 0 24 24">
                                                        <path stroke-linecap="round"
                                                              stroke-linejoin="round"
                                                              stroke-width="2"
                                                              d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                                    </svg>
                                                </button>
                                            </div>
                                        @empty
                                            <p class="py-4 text-center text-gray-500">No available suspects to add</p>
                                        @endforelse
                                    </div>
                                </div>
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

                <button wire:click="updateComplaint"
                        wire:loading.attr="disabled"
                        class="inline-flex items-center rounded-md border border-transparent bg-blue-600 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-white transition duration-150 ease-in-out hover:bg-blue-700 focus:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 active:bg-blue-900 disabled:opacity-50">
                    <div wire:loading
                         wire:target="updateComplaint"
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
                                  d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 714 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                            </path>
                        </svg>
                        Updating...
                    </div>
                    <span wire:loading.remove
                          wire:target="updateComplaint">
                        Update Complaint
                    </span>
                </button>
            </div>
        </div>
    </div>
</div>
