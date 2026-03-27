<div class="flex flex-col gap-4">
    <div class="flex flex-col gap-4 rounded border border-dashed border-blue-950/30 p-4">
        <div class="flex flex-col gap-2">
            <h4 class="text-base font-semibold text-blue-950">Complainant</h4>
            {{-- <p class="text-sm text-gray-500">Enter the complainant division name. Only one complainant is allowed.</p> --}}
        </div>
        <div class="grid grid-cols-1 gap-3 md:grid-cols-2">
            <div class="flex flex-col gap-1 md:col-span-2">
                {{-- <label class="text-sm font-medium text-gray-700">Division / Agency Name</label> --}}
                <input type="text"
                       wire:model="complainantForm.name"
                       class="w-full rounded border border-gray-300 p-2 text-sm"
                       placeholder="Type division or agency name" />
            </div>
        </div>
        <div class="flex items-center justify-end">
            <button type="button"
                    wire:click="addComplainant"
                    wire:loading.attr="disabled"
                    class="inline-flex items-center justify-center rounded bg-blue-950 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-900">
                Add Complainant
            </button>
        </div>
        <div class="flex flex-col gap-2">
            @forelse ($complainantParties ?? [] as $party)
                <div
                     class="flex items-center justify-between rounded border border-blue-200 bg-blue-50 px-3 py-2 text-sm text-blue-950">
                    <div class="flex flex-col">
                        <span class="font-medium">{{ $party['display_name'] }}</span>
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
                <p class="text-sm text-gray-500">No complainant added yet.</p>
            @endforelse
        </div>
    </div>

    <div class="flex flex-col gap-4 rounded border border-dashed border-blue-950/30 p-4">
        <div class="flex flex-col gap-2">
            <h4 class="text-base font-semibold text-blue-950">Defendant/Suspect</h4>
            <p class="text-sm text-gray-500">Capture defendant details and add each entry using the button below.</p>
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
            @forelse ($defendantParties ?? [] as $party)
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
            <p class="text-sm text-gray-500">Select the agency and specify the division or unit that is handling the
                prosecution or
                investigation.</p>
        </div>
        <div class="flex flex-col gap-3">
            <div class="flex flex-col gap-2">
                <label class="text-sm font-medium text-gray-700">Select Agency</label>
                <select wire:model.live="prosecutingAgencySelection"
                        class="w-full rounded border border-gray-300 p-2 text-sm">
                    <option value="">Select prosecuting agency</option>
                    @foreach ($this->prosecutingAgencies as $key => $agency)
                        <option value="{{ $key }}">
                            {{ $agency['label'] }}
                        </option>
                    @endforeach
                    <option value="__other__">Other (specify)</option>
                </select>
            </div>

            @if ($prosecutingAgencySelection === '__other__')
                <div class="flex flex-col gap-2">
                    <label class="text-sm font-medium text-gray-700">Agency Name</label>
                    <input type="text"
                           wire:model="prosecutingAgencyName"
                           class="w-full rounded border border-gray-300 p-2 text-sm"
                           placeholder="Enter agency name (e.g., ICPC, Customs)" />
                </div>
            @endif

            @if ($prosecutingAgencySelection)
                <div class="flex flex-col gap-2">
                    <label class="text-sm font-medium text-gray-700">Division / Unit Name</label>
                    <input type="text"
                           wire:model="prosecutingAgencyDivision"
                           class="w-full rounded border border-gray-300 p-2 text-sm"
                           placeholder="Enter division name (e.g., Zone 2, SCID, Anti-Fraud Unit)" />
                </div>

                <div class="flex items-center justify-end">
                    <button type="button"
                            wire:click="addProsecutingAgency"
                            wire:loading.attr="disabled"
                            class="inline-flex items-center justify-center rounded bg-blue-950 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-900">
                        Add Agency Division
                    </button>
                </div>
            @endif
        </div>
        <div class="flex flex-col gap-2">
            @forelse ($prosecutingAgencyParties ?? [] as $party)
                <div
                     class="flex items-center justify-between rounded border border-blue-200 bg-blue-50 px-3 py-2 text-sm text-blue-950">
                    <div class="flex flex-col">
                        <span class="font-medium">{{ $party['display_name'] }}</span>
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
                <p class="text-sm text-gray-500">No prosecuting division added yet.</p>
            @endforelse
        </div>
    </div>

    <div class="flex flex-col gap-4 rounded border border-dashed border-blue-950/30 p-4">
        <div class="flex flex-col gap-2">
            <h4 class="text-base font-semibold text-blue-950">Nominal Complainant</h4>
            <p class="text-sm text-gray-500">Capture nominal complainant details to ensure the case title renders
                correctly.</p>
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
            @forelse ($victimParties ?? [] as $party)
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

    {{-- <livewire:components.party-linker :parties="$parties" /> --}}
</div>
