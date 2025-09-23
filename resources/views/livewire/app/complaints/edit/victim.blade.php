<div class="max-h-[95%] min-h-[40%] w-full max-w-4xl bg-white">
    <div class="w-full bg-white">
        <div class="flex justify-between border-b-2 border-gray-300 p-4">
            <h3>Edit Victim / Complainant Details</h3>
        </div>
        <x-layouts.errors />
        <div class="grid grid-cols-2 gap-2 p-4">
            <div class="col-span-2 mb-4 flex justify-center">
                <x-forms.image-input name="image" />
                @isset($victim?->image)
                    <div class="mt-2">
                        <img src="{{ $victim->image?->file() }}"
                             alt="Current image"
                             class="h-20 w-20 rounded-full object-cover">
                    </div>
                @endisset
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
                       required="" />
                <span class="text-xs text-red-500">Leave blank if not applicable</span>
            </div>
            <hr class="col-span-2">
            @if ($nationality === 'Nigerian')
                <div class="flex flex-col gap-2">
                    <label>State of Origin</label>
                    <select wire:model='state'
                            name="state"
                            required
                            class="rounded border bg-gray-200 px-3 py-2 text-gray-700 hover:bg-gray-300">
                        <option value="">Select State</option>
                        @foreach ($this->states as $sta)
                            <option value="{{ $sta }}">{{ $sta }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex flex-col gap-2">
                    <label>Local Government Area (LGA)</label>
                    <input wire:model='lga'
                           type="text"
                           placeholder="Enter LGA"
                           required
                           class="rounded border bg-gray-200 px-3 py-2 text-gray-700 hover:bg-gray-300">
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
            <div class="{{ $nationality === 'Nigerian' ? '' : 'col-span-2' }} flex flex-col gap-2">
                <label for="nationality">Nationality</label>
                <x-forms.nationality-input wire:model.live="nationality"
                                           name="nationality" />
            </div>
            <div class="flex flex-col gap-2">
                <label for="">Gender</label>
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
                    wire:click='update'
                    class="col-start-2 mt-auto h-max w-full bg-blue-950 py-2 text-lg font-semibold text-white">
                <span wire:loading.remove
                      wire:target='update'>Update</span>
                <span wire:loading
                      wire:target='update'>Processing...</span>
            </button>
        </div>
    </div>
</div>
