<div>
    <div class="w-full bg-white">
        <div class="flex justify-between border-b-2 border-gray-300 p-4">
            <h3>Victim(s) / Complainant(s) Details</h3>
        </div>
        <div class="p-4 grid grid-cols-2 gap-2">
            <div class="col-span-2 flex justify-center mb-4">
                <div x-on:click="document.querySelector('#victim_image_upload').click()"
                    class="w-32 h-32 border-2 border-gray-300 border-dashed rounded-full overflow-hidden flex items-center justify-center cursor-pointer">
                    @if ($image)
                    <img class="rounded-full h-32 w-32" src="{{ $image->temporaryUrl() }}" alt="">
                    @else
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"
                        data-slot="icon" class="h-12 w-12 text-gray-400">
                        <path fill-rule="evenodd"
                            d="M7.5 6a4.5 4.5 0 1 1 9 0 4.5 4.5 0 0 1-9 0ZM3.751 20.105a8.25 8.25 0 0 1 16.498 0 .75.75 0 0 1-.437.695A18.683 18.683 0 0 1 12 22.5c-2.786 0-5.433-.608-7.812-1.7a.75.75 0 0 1-.437-.695Z"
                            clip-rule="evenodd"></path>
                    </svg>
                    @endif
                </div><input wire:model='image' id="victim_image_upload" type="file" class="hidden" accept="image/*">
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
            <div class="flex flex-col gap-2">
                <label>State of Origin</label>
                <x-select wire:model='state' name="stateOfOrigin" placeholder='Select state' :options="$this->states" />
            </div>
            <div class="flex flex-col gap-2"><label for="nationality">Nationality</label>
                <x-select wire:model='nationality' name="nationality" placeholder="Select nationality">
                    <x-select.option value="Nigerian">Nigerian</x-select.option>
                    <x-select.option value="Other">Other</x-select.option>
                </x-select>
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
                <span wire:loading.remove>Add</span>
                <span wire:loading>Processing...</span>
            </button>
        </div>
    </div>
</div>
