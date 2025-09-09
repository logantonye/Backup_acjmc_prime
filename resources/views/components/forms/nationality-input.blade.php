@props(['name'])

<div x-data="{
    selected: '',
    showOther: false
}"
     class="flex flex-col gap-2">
    @if ($attributes->has('label'))
        <span>{{ $attributes->get('label') }}</span>
    @endif
    <select x-model="selected"
            x-on:change="
            showOther = (selected === 'Other');
            if (!showOther) $wire.set('{{ $name }}', selected);
        "
            class="rounded border bg-gray-200 px-3 py-2 text-gray-700 hover:bg-gray-300">
        <option value="">Select Nationality</option>
        <option value="Nigerian">Nigerian</option>
        <option value="Other">Other</option>
    </select>

    <input x-show="showOther"
           x-transition
           type="text"
           placeholder="Enter nationality"
           class="mt-2 rounded border px-3 py-2">
</div>
