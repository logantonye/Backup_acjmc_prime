<div x-data="partyForm(@js($this->states))"
     class="max-h-[95%] min-h-[40%] w-full max-w-4xl bg-white">
    <div class="w-full bg-white">
        <div class="flex justify-between border-b-2 border-gray-300 p-4">
            <h3>Victim(s) / Complainant(s) Details</h3>
        </div>
        <x-layouts.errors />
        <div class="grid grid-cols-2 gap-2 p-4">
            <div class="col-span-2 mb-4 flex justify-center">
                <x-forms.image-input name="image" />
            </div>

            <input wire:model='first_name'
                   placeholder="First name *"
                   required />
            <input wire:model='last_name'
                   placeholder="Last name *"
                   required />
            <input wire:model='email'
                   type="email"
                   placeholder="Email Address (optional)" />
            <div class="flex flex-col gap-2">
                <input wire:model='phone_number'
                       placeholder="Phone Number *"
                       name="phoneNumber"
                       required="" /><span class="text-xs text-red-500">Leave
                    blank if
                    not applicable</span>
            </div>
            <hr class="col-span-2">
            @if ($nationality === 'Nigerian')
                <div class="flex flex-col gap-2">
                    <label for="state">State of Origin</label>
                    <select wire:model='state'
                            x-model="selectedState"
                            @change="updateLgas()"
                            class="rounded border bg-gray-200 px-3 py-2 text-gray-700 hover:bg-gray-300">
                        <option value="">Select state</option>
                        <template x-for="(state, index) in states()"
                                  :key="index">
                            <option :value="state"
                                    x-text="state"></option>
                        </template>
                    </select>
                </div>
                <div class="flex flex-col gap-2">
                    <label for="lga">Local Government Area (L.G.A)</label>
                    <select wire:model="lga"
                            class="rounded border bg-gray-200 px-3 py-2 text-gray-700 hover:bg-gray-300">
                        <option value="">Select Local Government</option>
                        <template x-for="(lga, index) in lgas"
                                  :key="index">
                            <option :value="lga"
                                    x-text="lga"></option>
                        </template>
                    </select>
                </div>
            @elseif ($nationality && $nationality !== '')
                <div class="flex flex-col gap-2">
                    <label>State/Province</label>
                    <input wire:model='state'
                           type="text"
                           placeholder="Enter state or province"
                           class="rounded border bg-gray-200 px-3 py-2 text-gray-700 hover:bg-gray-300">
                </div>
                <div class="flex flex-col gap-2">
                    <label>City/District</label>
                    <input wire:model='lga'
                           type="text"
                           placeholder="Enter city or district"
                           class="rounded border bg-gray-200 px-3 py-2 text-gray-700 hover:bg-gray-300">
                </div>
            @endif
            <div class="{{ $nationality === 'Nigerian' ? '' : 'col-span-2' }} flex flex-col gap-2"><label
                       for="nationality">Nationality</label>
                <x-forms.nationality-input name="nationality" />
            </div>
            <div class="flex flex-col gap-2"><label for="">Gender</label>
                <select wire:model='gender'
                        name="gender"
                        required
                        class="rounded border bg-gray-200 px-3 py-2 text-gray-700 hover:bg-gray-300">
                    <option value="">Select gender</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                    <option value="Other">Other</option>
                </select>
            </div>
            <button type="button"
                    wire:click='create'
                    class="col-start-2 mt-auto h-max w-full bg-blue-950 py-2 text-lg font-semibold text-white">
                <span wire:loading.remove
                      wire:target='create'>Add</span>
                <span wire:loading
                      wire:target='create'>Processing...</span>
            </button>
        </div>
    </div>
</div>
