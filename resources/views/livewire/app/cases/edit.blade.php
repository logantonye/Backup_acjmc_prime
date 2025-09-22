<div>
    <!-- Custom Modal -->
    <div x-cloak
         x-show="$wire.showModal"
         x-transition.opacity.duration.200ms
         x-trap.inert.noscroll="$wire.showModal"
         @keydown.esc.window="$wire.showModal = false, editCase = false"
         @click.self="$wire.showModal = false, editCase = flase"
         class="fixed inset-0 z-50 flex w-full items-center justify-center bg-black/20 p-4 pb-8 backdrop-blur-md lg:p-8"
         role="dialog"
         aria-modal="true"
         aria-labelledby="editCaseModalTitle">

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
                        <h3 id="editCaseModalTitle"
                            class="text-lg font-semibold text-gray-900">Edit Case</h3>
                        @if ($case)
                            <p class="text-sm text-gray-500">{{ $case->magistrate_name ?? 'Case #' . $case->id }}</p>
                        @endif
                    </div>
                </div>
                <button wire:click="closeModal"
                        x-on:click="editCase = false"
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
                <div class="space-y-6">
                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                        <!-- Court Name -->
                        <div class="space-y-2">
                            <label class="block text-sm font-medium text-gray-700">Court Name</label>
                            <input type="text"
                                   wire:model="court_name"
                                   placeholder="Enter court name"
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                            @error('court_name')
                                <p class="text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Court Number -->
                        <div class="space-y-2">
                            <label class="block text-sm font-medium text-gray-700">Court Number</label>
                            <input type="text"
                                   wire:model="court_number"
                                   placeholder="Enter court number"
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                            @error('court_number')
                                <p class="text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Date of Arraignment -->
                        <div class="space-y-2">
                            <label class="block text-sm font-medium text-gray-700">Date of Arraignment</label>
                            <input type="date"
                                   wire:model="arraigned_at"
                                   max="{{ now()->format('Y-m-d') }}"
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                            @error('arraigned_at')
                                <p class="text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Next Adjournment Date -->
                        <div class="space-y-2">
                            <label class="block text-sm font-medium text-gray-700">Next Adjournment Date</label>
                            <input type="date"
                                   wire:model="next_adjourned_at"
                                   x-bind:min="$wire.arraigned_at"
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                            @error('next_adjourned_at')
                                <p class="text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Date Disposed -->
                        <div class="space-y-2">
                            <label class="block text-sm font-medium text-gray-700">Date Disposed</label>
                            <input type="date"
                                   wire:model="disposed_at"
                                   x-bind:min="$wire.arraigned_at"
                                   max="{{ now()->format('Y-m-d') }}"
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                            @error('disposed_at')
                                <p class="text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Case Status -->
                        <div class="space-y-2">
                            <label class="block text-sm font-medium text-gray-700">Case Status</label>
                            <select wire:model="case_status_id"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="">Select Status</option>
                                @if ($this->statuses && $this->statuses->count() > 0)
                                    @foreach ($this->statuses as $status)
                                        <option value="{{ $status->id }}">{{ $status->name }}</option>
                                    @endforeach
                                @endif
                            </select>
                            @error('case_status_id')
                                <p class="text-sm text-red-600">{{ $message }}</p>
                            @enderror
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

                <button wire:click="updateCase"
                        wire:loading.attr="disabled"
                        class="inline-flex items-center rounded-md border border-transparent bg-blue-600 px-4 py-2 text-xs font-semibold uppercase tracking-widest text-white transition duration-150 ease-in-out hover:bg-blue-700 focus:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 active:bg-blue-900 disabled:opacity-50">
                    <div wire:loading
                         wire:target="updateCase"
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
                          wire:target="updateCase">
                        Update Case
                    </span>
                </button>
            </div>
        </div>
    </div>
</div>
