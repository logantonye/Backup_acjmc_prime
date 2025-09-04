@props(['name'])

<div x-data="{ showOther: false, temp: '' }" class="flex flex-col gap-2">
    <select x-model="temp" x-on:change="
            showOther = $event.target.value === 'Other';
            if (!showOther) $wire.set('{{ $name }}', temp);
        " class="px-3 py-2 border rounded bg-gray-200 text-gray-700 hover:bg-gray-300">
        <option value="">Select Nationality</option>
        <option value="Nigerian">Nigerian</option>
        <option value="Other">Other</option>
    </select>
    <input x-show="showOther" x-transition type="text" wire:model="{{ $name }}" placeholder="Enter nationality"
        class="px-3 py-2 border rounded mt-2">
</div>
