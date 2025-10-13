<div class="flex h-full flex-col gap-4 p-4 md:gap-6 md:p-6">
    <div class="col-spn-2 h-max bg-white shadow">
        <div class="border-b-2 border-gray-300 p-4">
            <h3 class="text-xl font-semibold">Create Court Case</h3>
        </div>
        <x-layouts.errors />
        <div class="flex flex-col gap-4 p-4">
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div class="flex flex-col gap-4">
                    <div class="flex flex-col gap-2">
                        <label for="magistrate_name"
                               class="font-medium">Name of Magistrate</label>
                        <input type="text"
                               wire:model="magistrate_name"
                               class="rounded border border-gray-300 p-2"
                               required=""
                               placeholder="Enter Magistrate Name"
                               value="" />
                    </div>
                    <div class="flex flex-col gap-2">
                        <label for="court_name"
                               class="font-medium">Name of Court</label><input type="text"
                               wire:model="court_name"
                               placeholder="Enter Court Name"
                               class="w-full rounded border border-gray-300 p-2"
                               required=""
                               value="" />
                    </div>
                    <div class="flex flex-col gap-2">
                        <label for="court_number"
                               class="font-medium">Court Number</label><input type="text"
                               wire:model="court_number"
                               placeholder="Enter Court Number"
                               class="w-full rounded border border-gray-300 p-2"
                               required=""
                               value="" />
                    </div>
                    <div class="flex flex-col gap-2">
                        <label for="magisterial_district"
                               class="font-medium">Magisterial District</label><input type="text"
                               wire:model="magisterial_district"
                               class="rounded border border-gray-300 p-2"
                               required=""
                               placeholder="Enter Magisterial District"
                               value="" />
                    </div>
                    <div class="flex flex-col gap-2">
                        <label for="quarter"
                               class="font-medium">Quarter Covered</label>
                        <select wire:model="quarter"
                                class="rounded border border-gray-300 p-2"
                                required>
                            <option value="">Select Quarter</option>
                            @foreach ($this->quarters as $quarter)
                                <option value="{{ $quarter->id }}">{{ $quarter->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex flex-col gap-2">
                        <label for="case_number"
                               class="font-medium">Charge/Application Number</label><input type="text"
                               wire:model="charge_number"
                               placeholder="Enter Charge/Application number"
                               class="rounded border border-gray-300 p-2"
                               required=""
                               value="" />
                    </div>
                    <livewire:components.party-linker :parties="$parties" />
                </div>
                <div class="flex flex-col gap-4">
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
                                    <livewire:app.offences.create x-bind:name="search" />
                                </x-slot>
                            </x-select>
                        </div>
                    </div>
                    {{-- <div class="flex flex-col gap-2">
                    <x-forms.multi-input name="alleged_offence"
                                         placeholder="Alleged Offence(s)"
                                         label="Alleged Offence(s)" />
                </div> --}}
                    <x-forms.multi-input name="section_of_law"
                                         placeholder="Full Name of Sections"
                                         label="Section(s) of The Law" />
                    {{-- <div class="flex flex-col gap-2">
                    <label for="date_of_filing"
                           class="font-medium">Date of Filing</label><input type="date"
                           max="{{ date('Y-m-d') }}"
                           wire:model="date_of_filling"
                           class="rounded border border-gray-300 p-2"
                           required=""
                           value="" />
                </div> --}}
                    <div class="flex flex-col gap-2">
                        <label for="date_assigned"
                               class="font-medium">Date Assigned To Court</label><input type="date"
                               max="{{ date('Y-m-d') }}"
                               wire:model="date_assigned"
                               class="rounded border border-gray-300 p-2"
                               required=""
                               value="" />
                    </div>
                    <div class="flex flex-col gap-2">
                        <label for="date_of_arraignment"
                               class="font-medium">Date of Arraignment</label><input type="date"
                               {{-- max="{{ date('Y-m-d') }}" --}}
                               wire:model="date_of_arraignment"
                               class="rounded border border-gray-300 p-2"
                               required=""
                               value="" />
                    </div>
                    <div class="flex flex-col gap-2">
                        <label for="bail_status"
                               class="font-medium">Bail Status</label>
                        <select wire:model="bail_status"
                                class="rounded border border-gray-300 p-2">
                            <option value="">Select Bail Status</option>
                            @foreach ($this->bailStatuses as $status)
                                <option value="{{ $status->id }}">{{ $status->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex flex-col gap-2">
                        <label for="case_category"
                               class="font-medium">Case Category</label>
                        <select wire:model="case_category"
                                class="rounded border border-gray-300 p-2"
                                required>
                            <option value="">Select category</option>
                            @foreach ($this->categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex flex-col gap-2">
                        <label for="place_of_detention"
                               class="font-medium">Place of Detention</label>
                        <select wire:model="place_of_detention"
                                class="rounded border border-gray-300 p-2"
                                required>
                            <option value="">Select Place of Detention</option>
                            @foreach ($this->detentionCenters as $center)
                                <option value="{{ $center->id }}">{{ $center->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex flex-col gap-2">
                        <label for="place_of_detention"
                               class="font-medium">Next Adjourn Date</label><input type="date"
                               {{-- max="{{ date('Y-m-d') }}" --}}
                               wire:model="next_adjourn_date"
                               class="rounded border border-gray-300 p-2"
                               required=""
                               value="" />
                    </div>
                    <div class="flex flex-col gap-2">
                        <label for="status"
                               class="font-medium">Status</label>
                        <select wire:model.live="status"
                                class="rounded border border-gray-300 p-2"
                                required>
                            <option value="">Select Status</option>
                            @foreach ($this->statuses as $status)
                                <option value="{{ $status->id }}">{{ $status->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Evidence Section (Hearing/Defence Status) -->
                    @if ($this->needsEvidence)
                        <div class="flex flex-col gap-2">
                            <div class="flex items-center justify-between">
                                <label class="font-medium">{{ $this->evidencePrefix }} Evidence</label>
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
                                              d="M12 4v16m8-8H4"></path>
                                    </svg>
                                    Add Evidence
                                </button>
                            </div>

                            @if (empty($evidence))
                                <div class="text-sm text-gray-500">
                                    Click "Add Evidence" to start adding {{ strtolower($this->evidencePrefix) }}
                                    evidence
                                    entries.
                                </div>
                            @else
                                @foreach ($evidence as $index => $evidenceItem)
                                    <div class="flex gap-2">
                                        <div class="flex-1">
                                            <input type="text"
                                                   wire:model="evidence.{{ $index }}"
                                                   class="w-full rounded border border-gray-300 p-2"
                                                   placeholder="Add evidence of {{ $this->evidencePrefix }}{{ $index + 1 }}"
                                                   value="{{ $evidenceItem }}" />
                                        </div>
                                        <button type="button"
                                                wire:click="removeEvidence({{ $index }})"
                                                class="flex items-center rounded bg-red-600 px-3 py-2 text-white hover:bg-red-700">
                                            <svg class="h-4 w-4"
                                                 fill="none"
                                                 stroke="currentColor"
                                                 viewBox="0 0 24 24">
                                                <path stroke-linecap="round"
                                                      stroke-linejoin="round"
                                                      stroke-width="2"
                                                      d="M6 18L18 6M6 6l12 12"></path>
                                            </svg>
                                        </button>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    @endif

                    <!-- Judgement Section (Judgement/Sentence Status) -->
                    @if ($this->needsJudgement)
                        <div class="flex flex-col gap-2">
                            <div>
                                <label for="judgement_outcome"
                                       class="font-medium">Judgement Outcome</label>
                                <select wire:model="judgement_outcome"
                                        class="w-full rounded border border-gray-300 p-2"
                                        required>
                                    <option value="">Select Judgement Outcome</option>
                                    @foreach ($this->judgementOptions as $option)
                                        <option value="{{ $option }}">{{ $option }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    @endif
                    <div class="flex flex-col gap-2">
                        <label for="place_of_detention"
                               class="font-medium">Date Disposed</label>
                        <input type="date"
                               max="{{ date('Y-m-d') }}"
                               wire:model="date_disposed"
                               class="rounded border border-gray-300 p-2"
                               required=""
                               value="" />
                    </div>
                </div>
            </div>
            <button wire:click='create'
                    wire:loading.class='animate-pulse'
                    wire:target='create'
                    type="submit"
                    class="w-full rounded bg-blue-950 p-4 text-white transition-colors hover:bg-blue-900">
                <span wire:loading.remove
                      wire:target='create'>Create Court Case</span>
                <span wire:loading
                      wire:target='create'>Creating...</span>
            </button>
        </div>
    </div>
</div>
