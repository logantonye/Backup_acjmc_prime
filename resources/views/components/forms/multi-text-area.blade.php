@props(['name'])

<div x-data="{
    inputs: [],
    inputValue: '',
    init() {
        // Listen for Livewire reset
        Livewire.on('reset', () => {
            this.inputs = [];
            this.inputValue = '';
            this.sync();
        });
    },
    addInput() {
        if (this.inputValue.trim()) {
            this.inputs.push(this.inputValue.trim());
            this.sync();
            this.inputValue = '';
        }
    },
    removeInput(index) {
        this.inputs.splice(index, 1);
        this.sync();
    },
    sync() {
        this.$refs.hidden.value = JSON.stringify(this.inputs);
        this.$refs.hidden.dispatchEvent(new Event('input'));
    }
}"
     class="flex flex-col gap-2">
    <template x-for="(input, index) in inputs"
              :key="index">
        <div class="flex max-w-fit items-center rounded-full bg-gray-100 px-3 py-1 text-sm">
            <span class="mr-2"
                  x-text="input"></span>
            <button x-on:click="removeInput(index)"
                    type="button"
                    class="text-gray-500 transition-colors hover:text-red-500">
                <svg xmlns="http://www.w3.org/2000/svg"
                     width="24"
                     height="24"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="2"
                     stroke-linecap="round"
                     stroke-linejoin="round"
                     class="lucide lucide-circle-x h-4 w-4">
                    <circle cx="12"
                            cy="12"
                            r="10"></circle>
                    <path d="m15 9-6 6"></path>
                    <path d="m9 9 6 6"></path>
                </svg>
            </button>
        </div>
    </template>

    @if ($attributes->has('label'))
        <span>{{ $attributes->get('label') }}</span>
    @endif

    <div class="flex gap-2">
        <textarea placeholder="{{ $attributes->get('placeholder') }}"
                  x-model="inputValue"
                  x-on:keyup.enter="addInput()"
                  class="w-full rounded border p-2"
                  rows="3"></textarea>
    </div>

    <button x-on:click="addInput()"
            type="button"
            class="w-fit rounded bg-blue-950 px-4 py-2 text-white transition-colors hover:bg-blue-900">
        {{ $attributes->get('button') }}
    </button>

    <!-- hidden input for Livewire binding -->
    <input type="hidden"
           x-ref="hidden"
           wire:model="{{ $name }}">
</div>
