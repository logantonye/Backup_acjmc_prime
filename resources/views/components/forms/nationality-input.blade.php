@props(['name', 'label' => null])

<div x-data="{
    init() {
        // Watch for changes from Livewire and update local state
        this.$wire.$watch('{{ $name }}', (value) => {
            this.updateShowOther(value);
        });
        
        // Initialize on mount
        this.updateShowOther(this.$wire.get('{{ $name }}'));
    },
    updateShowOther(value) {
        this.showOther = value && value !== 'Nigerian' && value !== '';
    },
    showOther: false,
    selectNationality(value) {
        this.$wire.set('{{ $name }}', value);
        if (value !== 'Nigerian') {
            this.showOther = value && value !== '';
        }
    },
    inputNationality(value) {
        this.$wire.set('{{ $name }}', value);
        this.updateShowOther(value);
    },
    reset() {
        this.$wire.set('{{ $name }}', '');
        this.showOther = false;
    }
}"
     class="flex flex-col gap-2">
    @if ($label)
        <span>{{ $label }}</span>
    @elseif ($attributes->has('label'))
        <span>{{ $attributes->get('label') }}</span>
    @endif
    
    <select x-show="!showOther"
            x-model="$wire.{{ $name }}"
            @change="selectNationality($event.target.value)"
            class="rounded border bg-gray-200 px-3 py-2 text-gray-700 hover:bg-gray-300">
        <option value="">Select Nationality</option>
        <option value="Nigerian">Nigerian</option>
        <option value=" ">Other</option>
    </select>

    <input x-show="showOther"
           x-model="$wire.{{ $name }}"
           @input="inputNationality($event.target.value)"
           x-transition
           type="text"
           placeholder="Enter nationality"
           class="rounded border px-3 py-2">

    <button x-show="showOther"
            @click="reset()"
            type="button"
            class="mt-1 text-sm text-gray-500 hover:text-gray-700">
        ← Back to selection
    </button>
</div>
