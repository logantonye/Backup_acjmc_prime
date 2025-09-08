<div class="max-w-4xl w-full bg-white max-h-[95%] min-h-[40%]">
    <div class="w-full bg-white">
        <div class="flex justify-between border-b-2 border-gray-300 p-4">
            <h3>Victim(s) / Complainant(s) Details</h3>
        </div>
        <x-layouts.errors />
        <div class="p-4 grid grid-cols-2 gap-2">
            <div class="col-span-2 flex justify-center mb-4">
                <x-forms.image-input name="image" />
            </div>

            <x-input wire:model='first_name' placeholder="First name *" required />
            <x-input wire:model='last_name' placeholder="Last name *" required />
            <x-input wire:model='email' type="email" placeholder="Email Address (optional)" />
            <div class="flex flex-col gap-2">
                <x-input wire:model='phone_number' placeholder="Phone Number *" name="phoneNumber" required="" /><span
                    class="text-xs text-red-500">Leave
                    blank if
                    not applicable</span>
            </div>
            <hr class="col-span-2">
            @if($nationality === 'Nigerian')
            <div class="flex flex-col gap-2">
                <label>State of Origin</label>
                <x-select wire:model='state' name="stateOfOrigin" placeholder='Select state' :options="$this->states" />
            </div>
            @endif
            <div class="flex flex-col gap-2 {{ $nationality === 'Nigerian' ? '' : 'col-span-2' }}"><label
                    for="nationality">Nationality</label>
                <x-forms.nationality-input wire:model.live="nationality" name="nationality" />
            </div>
            <div class="flex flex-col gap-2"><label>Gender *</label>
                <x-select wire:model='gender' name="gender" required="" placeholder="Select gender">
                    <x-select.option value="Male">Male</x-select.option>
                    <x-select.option value="Female">Female</x-select.option>
                    <x-select.option value="Other">Other</x-select.option>
                </x-select>
            </div>
            <button type="button" wire:click='create'
                class="bg-blue-950 text-white font-semibold text-lg py-2 w-full h-max mt-auto col-start-2">
                <span wire:loading.remove wire:target='create'>Add</span>
                <span wire:loading wire:target='create'>Processing...</span>
            </button>
        </div>
    </div>
</div>
