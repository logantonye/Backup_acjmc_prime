<div class="max-h-[95%] min-h-[40%] w-full max-w-4xl bg-white">
    <div class="w-full bg-white">
        <div class="flex justify-between border-b-2 border-gray-300 p-4">
            <h3>Victim(s) / Complainant(s) Details</h3>
        </div>
        <x-layouts.errors />
        <div class="grid grid-cols-2 gap-2 p-4">
            <div class="col-span-2 mb-4 flex justify-center">
                <x-forms.image-input name="image" />
            </div>

            <x-input wire:model='first_name'
                     placeholder="First name *"
                     required />
            <x-input wire:model='last_name'
                     placeholder="Last name *"
                     required />
            <x-input wire:model='email'
                     type="email"
                     placeholder="Email Address (optional)" />
            <div class="flex flex-col gap-2">
                <x-input wire:model='phone_number'
                         placeholder="Phone Number *"
                         name="phoneNumber"
                         required="" /><span class="text-xs text-red-500">Leave
                    blank if
                    not applicable</span>
            </div>
            <hr class="col-span-2">
            @if ($nationality === 'Nigerian')
                <div class="flex flex-col gap-2">
                    <label>State of Origin</label>
                    <x-select wire:model='state'
                              name="stateOfOrigin"
                              placeholder='Select state'
                              :options="$this->states" />
                </div>
            @endif
            <div class="{{ $nationality === 'Nigerian' ? '' : 'col-span-2' }} flex flex-col gap-2"><label
                       for="nationality">Nationality</label>
                <x-forms.nationality-input wire:model.live="nationality"
                                           name="nationality" />
            </div>
            <div class="flex flex-col gap-2"><label>Gender *</label>
                <x-select wire:model='gender'
                          name="gender"
                          required=""
                          placeholder="Select gender">
                    <x-select.option value="Male">Male</x-select.option>
                    <x-select.option value="Female">Female</x-select.option>
                    <x-select.option value="Other">Other</x-select.option>
                </x-select>
            </div>
            <button type="button"
                    wire:click='create'
                    class="col-start-2 mt-auto h-max w-full bg-blue-950 py-2 text-lg font-semibold text-white">
                <span wire:loading.remove
                      wire:target='create'>Update</span>
                <span wire:loading
                      wire:target='create'>Processing...</span>
            </button>
        </div>
    </div>
</div>
