@props([
'name',
'label' => '',
'accept' => 'image/*',
])

<div x-data="{
        preview: null,
        handleFileChange(e) {
            if (e.target.files.length > 0) {
                this.preview = URL.createObjectURL(e.target.files[0]);
            } else {
                this.preview = null;
            }
        },
        clearPreview() {
            this.preview = null;
            $refs.fileInput.value = null;
        }
    }" class="flex flex-col items-center space-y-2">
    @if($label)
    <label class="text-sm font-medium text-gray-700">{{ $label }}</label>
    @endif

    <!-- Upload box -->
    <div x-on:click="$refs.fileInput.click()"
        class="w-32 h-32 border-2 border-gray-300 border-dashed rounded-full overflow-hidden flex items-center justify-center cursor-pointer relative">
        <!-- Preview -->
        <template x-if="preview">
            <img :src="preview" class="h-full w-full object-cover" alt="Preview">
        </template>

        <!-- Default icon -->
        <template x-if="!preview">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"
                class="h-12 w-12 text-gray-400">
                <path fill-rule="evenodd"
                    d="M7.5 6a4.5 4.5 0 1 1 9 0 4.5 4.5 0 0 1-9 0ZM3.751 20.105a8.25 8.25 0 0 1 16.498 0 .75.75 0 0 1-.437.695A18.683 18.683 0 0 1 12 22.5c-2.786 0-5.433-.608-7.812-1.7a.75.75 0 0 1-.437-.695Z"
                    clip-rule="evenodd"></path>
            </svg>
        </template>

        <!-- Remove button -->
        <button x-show="preview" x-on:click.stop="clearPreview()" type="button"
            class="absolute top-1 right-1 bg-red-600 text-white rounded-full p-1 text-xs">
            ✕
        </button>
    </div>

    <!-- File input (hidden) -->
    <input x-ref="fileInput" type="file" accept="{{ $accept }}" class="hidden" wire:model='{{ $name }}'
        name="{{ $name }}" x-on:change="handleFileChange($event)">
</div>