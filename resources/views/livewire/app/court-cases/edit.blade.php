<div class="relative max-h-full w-full max-w-6xl overflow-hidden rounded-lg bg-white shadow-xl">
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
                <h3 class="text-lg font-semibold text-gray-900">Edit Court Case</h3>
                @if ($case)
                    <p class="text-sm text-gray-500">{{ $case->judge_name ?? 'Court Case #' . $case->id }}</p>
                @endif
            </div>
        </div>
        <button x-on:click="editCourtCase = false"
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
            <!-- Editable Information Section -->
            <div class="space-y-4">
                <h4 class="text-md font-medium text-gray-900">Editable Information</h4>
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                    <!-- Case Status -->
                    <div class="space-y-2">
                        <label class="block text-sm font-medium text-gray-700">Case Status</label>
                        <select wire:model.live="case_status_id"
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="">Select Status</option>
                            @foreach ($this->statuses as $status)
                                <option value="{{ $status->id }}">{{ $status->name }}</option>
                            @endforeach
                        </select>
                        @error('case_status_id')
                            <p class="text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Bail Status -->
                    <div class="space-y-2">
                        <label class="block text-sm font-medium text-gray-700">Bail Status</label>
                        <select wire:model="bail_status_id"
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="">Select Bail Status</option>
                            @foreach ($this->bailStatuses as $status)
                                <option value="{{ $status->id }}">{{ $status->name }}</option>
                            @endforeach
                        </select>
                        @error('bail_status_id')
                            <p class="text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Detention Center -->
                    <div class="space-y-2">
                        <label class="block text-sm font-medium text-gray-700">Detention Center</label>
                        <select wire:model="detention_center_id"
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="">Select Detention Center</option>
                            @foreach ($this->detentionCenters as $center)
                                <option value="{{ $center->id }}">{{ $center->name }}</option>
                            @endforeach
                        </select>
                        @error('detention_center_id')
                            <p class="text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Date Disposed -->
                    <div class="space-y-2">
                        <label class="block text-sm font-medium text-gray-700">Date Disposed</label>
                        <input type="date"
                               wire:model="disposed_at"
                               max="{{ date('Y-m-d') }}"
                               class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                        @error('disposed_at')
                            <p class="text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Judgement Outcome (only for Judgement/Sentence status) -->
                @if ($this->needsJudgement)
                    <div class="space-y-2">
                        <label class="block text-sm font-medium text-gray-700">Judgement Outcome</label>
                        <select wire:model="judgement_outcome"
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="">Select Judgement Outcome</option>
                            @foreach ($this->judgementOptions as $option)
                                <option value="{{ $option }}">{{ $option }}</option>
                            @endforeach
                        </select>
                        @error('judgement_outcome')
                            <p class="text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                @endif
            </div>

            <!-- Evidence Section (only for Hearing/Defence status) -->
            @if ($this->needsEvidence)
                <div class="space-y-4">
                    <div class="flex items-center justify-between">
                        <h4 class="text-md font-medium text-gray-900">{{ $this->evidencePrefix }} Evidence</h4>
                        <button type="button"
                                wire:click="addEvidence"
                                class="flex items-center gap-1 rounded bg-blue-600 px-3 py-1 text-sm text-white hover:bg-blue-700">
                            <svg class="h-4 w-4"
                                 fill="none"
                                 stroke="currentColor"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M12 4v16m8-8H4" />
                            </svg>
                            Add Evidence
                        </button>
                    </div>

                    @if (count($evidence) > 0)
                        <div class="space-y-3">
                            @foreach ($evidence as $index => $evidenceItem)
                                <div class="flex gap-2">
                                    <input type="text"
                                           wire:model="evidence.{{ $index }}"
                                           placeholder="Enter {{ strtolower($this->evidencePrefix) }} evidence item"
                                           class="flex-1 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                                    <button type="button"
                                            wire:click="removeEvidence({{ $index }})"
                                            class="rounded bg-red-600 px-3 py-2 text-sm text-white hover:bg-red-700">
                                        <svg class="h-4 w-4"
                                             fill="none"
                                             stroke="currentColor"
                                             viewBox="0 0 24 24">
                                            <path stroke-linecap="round"
                                                  stroke-linejoin="round"
                                                  stroke-width="2"
                                                  d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-sm text-gray-500">No evidence added yet. Click "Add Evidence" to add
                            {{ strtolower($this->evidencePrefix) }} evidence items.</p>
                    @endif
                </div>
            @endif
        </div>
    </div>

    <!-- Modal Footer -->
    <div class="flex justify-between border-t border-gray-200 bg-gray-50 px-6 py-4">
        <button x-on:click="editCourtCase = false"
                type="button"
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
                Update Court Case
            </span>
        </button>
    </div>
</div>
