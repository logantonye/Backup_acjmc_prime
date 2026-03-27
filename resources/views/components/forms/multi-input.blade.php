@props(['name'])

<div x-data="{
        inputs: [],
        inputValue: '',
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
    }">
    <div style="margin-bottom: 15px;">
        @if ($attributes->has('label'))
        <label style="display: block; font-weight: 500;">{{ $attributes->get('label') }}</label>
        @endif
        <div style="display: flex; flex-wrap: wrap; gap: 10px;">
            <template x-for="(input, index) in inputs" :key="index">
                <div
                    style="display: flex; align-items: center; background-color: rgb(248, 249, 250); padding: 8px 15px; border-radius: 20px; box-shadow: rgba(0, 0, 0, 0.1) 0px 1px 3px;">
                    <span style="margin-right: 8px; font-size: 14px;" x-text="input"></span>
                    <button type="button" x-on:click="removeInput(index)"
                        style="color: red; background: none; border: none; cursor: pointer; font-size: 16px;">-</button>
                </div>
            </template>
        </div>

        <div class="flex flex-col gap-2">
            <div class="relative">
                <input placeholder="{{ $attributes->get('placeholder') }}" x-model="inputValue"
                    x-on:keyup.enter="addInput()"
                    style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid rgb(206, 212, 218); font-size: 14px; box-shadow: rgba(0, 0, 0, 0.1) 0px 1px 3px;">
                <button type="button" x-on:click="addInput()"
                    class="text-blue-900 font-semibold absolute bottom-2 right-2">Add</button>
            </div>
            @if ($attributes->has('under'))
            <span class="text-xs text-red-500">{{ $attributes->get('under') }}</span>
            @endif
        </div>
    </div>

    <!-- Hidden input bound to Livewire -->
    <input type="hidden" x-ref="hidden" wire:model="{{ $name }}">
</div>
