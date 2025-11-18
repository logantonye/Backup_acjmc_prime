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
                    <div class="flex flex-col gap-4 rounded border border-dashed border-blue-950/30 p-4">
                        <div class="flex flex-col gap-2">
                            <h4 class="text-base font-semibold text-blue-950">Complainant (Law Enforcement)</h4>
                            <p class="text-sm text-gray-500">Select the lead law enforcement body or tactical unit
                                responsible for originating this matter.</p>
                        </div>
                        @php
                            $selectedAgencyKeys = collect($agencyParties)
                                ->map(function ($party) {
                                    if (!empty($party['partyable_type']) && !empty($party['partyable_id'])) {
                                        return base64_encode($party['partyable_type'] . '|' . $party['partyable_id']);
                                    }

                                    return null;
                                })
                                ->filter()
                                ->all();

                            $selectedAgencyLabels = collect($agencyParties)
                                ->pluck('prosecutor')
                                ->filter()
                                ->map(fn($value) => \Illuminate\Support\Str::lower($value))
                                ->all();
                        @endphp
                        <div class="flex flex-col gap-2 sm:flex-row">
                            <select wire:model="selectedAgencyKey"
                                    class="w-full rounded border border-gray-300 p-2 text-sm">
                                <option value="">Select law enforcement body</option>
                                @foreach ($this->lawEnforcementAgencies as $key => $agency)
                                    @php
                                        $optionDisabled =
                                            in_array($key, $selectedAgencyKeys, true) ||
                                            in_array(
                                                \Illuminate\Support\Str::lower($agency['label']),
                                                $selectedAgencyLabels,
                                                true,
                                            );
                                    @endphp
                                    <option value="{{ $key }}"
                                            {{ $optionDisabled ? 'disabled' : '' }}>
                                        {{ $agency['label'] }}
                                        @if (!empty($agency['type']) && $agency['type'] !== $agency['label'])
                                            — {{ $agency['type'] }}
                                        @endif
                                        @if (!empty($agency['location']))
                                            ({{ $agency['location'] }})
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                            <button type="button"
                                    wire:click="addAgencyComplainant"
                                    wire:loading.attr="disabled"
                                    class="inline-flex items-center justify-center rounded bg-blue-950 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-900">
                                Add
                            </button>
                        </div>
                        <div class="flex flex-col gap-2">
                            @forelse ($agencyParties as $party)
                                <div
                                     class="flex items-center justify-between rounded border border-blue-200 bg-blue-50 px-3 py-2 text-sm text-blue-950">
                                    <div class="flex flex-col">
                                        <span class="font-medium">{{ $party['display_name'] }}</span>
                                        @if (!empty($party['prosecutor']))
                                            <span class="text-xs text-blue-800/80">{{ $party['prosecutor'] }}</span>
                                        @endif
                                    </div>
                                    <button type="button"
                                            wire:click="removePartyById({{ $party['id'] }})"
                                            class="text-blue-900 transition hover:text-red-600"
                                            aria-label="Remove {{ $party['display_name'] }}">
                                        <x-icon name="x-mark"
                                                class="h-4 w-4" />
                                    </button>
                                </div>
                            @empty
                                <p class="text-sm text-gray-500">No complainant agency selected yet.</p>
                            @endforelse
                        </div>
                    </div>

                    <div class="flex flex-col gap-4 rounded border border-dashed border-blue-950/30 p-4">
                        <div class="flex flex-col gap-2">
                            <h4 class="text-base font-semibold text-blue-950">Defendant</h4>
                            <p class="text-sm text-gray-500">Capture defendant details and add each entry using the
                                button below.</p>
                        </div>
                        <div class="grid grid-cols-1 gap-3 md:grid-cols-2">
                            <div class="flex flex-col gap-1">
                                <label class="text-sm font-medium text-gray-700">First Name</label>
                                <input type="text"
                                       wire:model="defendantForm.first_name"
                                       class="rounded border border-gray-300 p-2 text-sm"
                                       placeholder="First name" />
                            </div>
                            <div class="flex flex-col gap-1">
                                <label class="text-sm font-medium text-gray-700">Other Names</label>
                                <input type="text"
                                       wire:model="defendantForm.middle_name"
                                       class="rounded border border-gray-300 p-2 text-sm"
                                       placeholder="Optional" />
                            </div>
                            <div class="flex flex-col gap-1">
                                <label class="text-sm font-medium text-gray-700">Last Name</label>
                                <input type="text"
                                       wire:model="defendantForm.last_name"
                                       class="rounded border border-gray-300 p-2 text-sm"
                                       placeholder="Surname" />
                            </div>
                            <div class="flex flex-col gap-1">
                                <label class="text-sm font-medium text-gray-700">Gender</label>
                                <select wire:model="defendantForm.gender"
                                        class="rounded border border-gray-300 p-2 text-sm">
                                    <option value="">Select gender</option>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                </select>
                            </div>
                            <div class="flex flex-col gap-1">
                                <label class="text-sm font-medium text-gray-700">Phone Number</label>
                                <input type="text"
                                       wire:model="defendantForm.phone_number"
                                       class="rounded border border-gray-300 p-2 text-sm"
                                       placeholder="Optional" />
                            </div>
                            <div class="flex flex-col gap-1">
                                <label class="text-sm font-medium text-gray-700">Email</label>
                                <input type="email"
                                       wire:model="defendantForm.email"
                                       class="rounded border border-gray-300 p-2 text-sm"
                                       placeholder="Optional" />
                            </div>
                            <div class="flex flex-col gap-1 md:col-span-2">
                                <label class="text-sm font-medium text-gray-700">Date of Birth</label>
                                <input type="date"
                                       wire:model="defendantForm.date_of_birth"
                                       max="{{ now()->toDateString() }}"
                                       class="rounded border border-gray-300 p-2 text-sm" />
                            </div>
                        </div>
                        <div class="flex items-center justify-end">
                            <button type="button"
                                    wire:click="addDefendant"
                                    wire:loading.attr="disabled"
                                    class="inline-flex items-center justify-center rounded bg-blue-950 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-900">
                                Add Defendant
                            </button>
                        </div>
                        <div class="flex flex-col gap-2">
                            @forelse ($defendantParties as $party)
                                <div
                                     class="flex items-center justify-between rounded border border-blue-200 bg-blue-50 px-3 py-2 text-sm text-blue-950">
                                    <div class="flex flex-col">
                                        <span class="font-medium">{{ $party['display_name'] }}</span>
                                        @if (!empty($party['phone']))
                                            <span class="text-xs text-blue-800/80">{{ $party['phone'] }}</span>
                                        @endif
                                    </div>
                                    <button type="button"
                                            wire:click="removePartyById({{ $party['id'] }})"
                                            class="text-blue-900 transition hover:text-red-600"
                                            aria-label="Remove {{ $party['display_name'] }}">
                                        <x-icon name="x-mark"
                                                class="h-4 w-4" />
                                    </button>
                                </div>
                            @empty
                                <p class="text-sm text-gray-500">No defendant added yet.</p>
                            @endforelse
                        </div>
                    </div>

                    <div class="flex flex-col gap-4 rounded border border-dashed border-blue-950/30 p-4">
                        <div class="flex flex-col gap-2">
                            <h4 class="text-base font-semibold text-blue-950">Prosecuting Agency</h4>
                            <p class="text-sm text-gray-500">Select the division or tactical team that is handling
                                the prosecution or investigation.</p>
                        </div>
                        <div class="flex flex-col gap-2 sm:flex-row">
                            <select wire:model="prosecutingAgencySelection"
                                    class="w-full rounded border border-gray-300 p-2 text-sm">
                                <option value="">Select prosecuting division</option>
                                @foreach ($this->prosecutingAgencies as $key => $agency)
                                    <option value="{{ $key }}">
                                        {{ $agency['label'] }}
                                        @if (!empty($agency['agency']))
                                            — {{ $agency['agency'] }}
                                        @endif
                                        @if (!empty($agency['location']))
                                            ({{ $agency['location'] }})
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                            <button type="button"
                                    wire:click="addProsecutingAgency"
                                    wire:loading.attr="disabled"
                                    class="inline-flex items-center justify-center rounded bg-blue-950 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-900">
                                Add
                            </button>
                        </div>
                        <div class="flex flex-col gap-2">
                            @forelse ($prosecutingAgencyParties as $party)
                                <div
                                     class="flex items-center justify-between rounded border border-blue-200 bg-blue-50 px-3 py-2 text-sm text-blue-950">
                                    <div class="flex flex-col">
                                        <span
                                              class="font-medium">{{ $party['prosecutor'] ?? $party['display_name'] }}</span>
                                        @if (!empty($party['division']))
                                            <span class="text-xs text-blue-800/80">{{ $party['division'] }}</span>
                                        @endif
                                    </div>
                                    <button type="button"
                                            wire:click="removePartyById({{ $party['id'] }})"
                                            class="text-blue-900 transition hover:text-red-600"
                                            aria-label="Remove {{ $party['display_name'] }}">
                                        <x-icon name="x-mark"
                                                class="h-4 w-4" />
                                    </button>
                                </div>
                            @empty
                                <p class="text-sm text-gray-500">No prosecuting agency linked yet.</p>
                            @endforelse
                        </div>
                    </div>

                    <div class="flex flex-col gap-4 rounded border border-dashed border-blue-950/30 p-4">
                        <div class="flex flex-col gap-2">
                            <h4 class="text-base font-semibold text-blue-950">Nominal Complainant</h4>
                            <p class="text-sm text-gray-500">Capture the nominal complainant&apos;s details. Each saved
                                entry is included in the case parties.</p>
                        </div>
                        <div class="grid grid-cols-1 gap-3 md:grid-cols-2">
                            <div class="flex flex-col gap-1">
                                <label class="text-sm font-medium text-gray-700">First Name</label>
                                <input type="text"
                                       wire:model="victimForm.first_name"
                                       class="rounded border border-gray-300 p-2 text-sm"
                                       placeholder="First name" />
                            </div>
                            <div class="flex flex-col gap-1">
                                <label class="text-sm font-medium text-gray-700">Other Names</label>
                                <input type="text"
                                       wire:model="victimForm.middle_name"
                                       class="rounded border border-gray-300 p-2 text-sm"
                                       placeholder="Optional" />
                            </div>
                            <div class="flex flex-col gap-1">
                                <label class="text-sm font-medium text-gray-700">Last Name</label>
                                <input type="text"
                                       wire:model="victimForm.last_name"
                                       class="rounded border border-gray-300 p-2 text-sm"
                                       placeholder="Surname" />
                            </div>
                            <div class="flex flex-col gap-1">
                                <label class="text-sm font-medium text-gray-700">Phone Number</label>
                                <input type="text"
                                       wire:model="victimForm.phone_number"
                                       class="rounded border border-gray-300 p-2 text-sm"
                                       placeholder="Optional" />
                            </div>
                            <div class="flex flex-col gap-1 md:col-span-2">
                                <label class="text-sm font-medium text-gray-700">Email</label>
                                <input type="email"
                                       wire:model="victimForm.email"
                                       class="rounded border border-gray-300 p-2 text-sm"
                                       placeholder="Optional" />
                            </div>
                        </div>
                        <div class="flex items-center justify-end">
                            <button type="button"
                                    wire:click="addVictim"
                                    wire:loading.attr="disabled"
                                    class="inline-flex items-center justify-center rounded bg-blue-950 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-900">
                                Add Nominal Complainant
                            </button>
                        </div>
                        <div class="flex flex-col gap-2">
                            @forelse ($victimParties as $party)
                                <div
                                     class="flex items-center justify-between rounded border border-blue-200 bg-blue-50 px-3 py-2 text-sm text-blue-950">
                                    <div class="flex flex-col">
                                        <span class="font-medium">{{ $party['display_name'] }}</span>
                                        @if (!empty($party['phone']))
                                            <span class="text-xs text-blue-800/80">{{ $party['phone'] }}</span>
                                        @endif
                                    </div>
                                    <button type="button"
                                            wire:click="removePartyById({{ $party['id'] }})"
                                            class="text-blue-900 transition hover:text-red-600"
                                            aria-label="Remove {{ $party['display_name'] }}">
                                        <x-icon name="x-mark"
                                                class="h-4 w-4" />
                                    </button>
                                </div>
                            @empty
                                <p class="text-sm text-gray-500">No nominal complainant added yet.</p>
                            @endforelse
                        </div>
                    </div>

                    <livewire:components.party-linker :parties="$parties" />
                </div>
                <div class="flex flex-col gap-4">
                    <div class="flex flex-col gap-2"><label for="alleged_offence">Alleged Offence(s)</label>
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
