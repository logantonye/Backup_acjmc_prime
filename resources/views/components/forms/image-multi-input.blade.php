@props([
'name',
'label' => null,
'multiple' => false,
'accept' => 'image/*',
])

<div x-data="{
        files: [],
        handleFileChange(e) {
            this.files = Array.from(e.target.files).map(file => ({
                file,
                url: URL.createObjectURL(file)
            }));
        },
        removeFile(index) {
            this.files.splice(index, 1);
            if (this.files.length === 0) {
                $refs.fileInput.value = null;
            }
        }
    }" class="flex flex-col items-center w-full">
    @isset($attributes['wire:model'])
    @php $wireModel = $attributes['wire:model']; @endphp
    @else
    @php $wireModel = $name; @endphp
    @endisset

    <!-- Upload area -->
    <div class="file border-2 border-dashed border-gray-300 rounded-md flex flex-col justify-center items-center gap-2 text-gray-400 relative p-6 w-full cursor-pointer"
        x-on:click="$refs.fileInput.click()">
        <!-- Icon -->
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-10">
            <path fill-rule="evenodd"
                d="M12 2.25a.75.75 0 0 1 .75.75v11.69l3.22-3.22a.75.75 0 1 1 1.06 1.06l-4.5 4.5a.75.75 0 0 1-1.06 0l-4.5-4.5a.75.75 0 1 1 1.06-1.06l3.22 3.22V3a.75.75 0 0 1 .75-.75Zm-9 13.5a.75.75 0 0 1 .75.75v2.25a1.5 1.5 0 0 0 1.5 1.5h13.5a1.5 1.5 0 0 0 1.5-1.5V16.5a.75.75 0 0 1 1.5 0v2.25a3 3 0 0 1-3 3H5.25a3 3 0 0 1-3-3V16.5a.75.75 0 0 1 .75-.75Z"
                clip-rule="evenodd"></path>
        </svg>

        @if ($label)
        <p class="text-sm text-center">{{ $label }}</p>
        @else
        <p class="text-center text-sm">
            {{ $multiple ? 'Upload files' : 'Upload file' }}
        </p>
        @endif

        <!-- Input -->
        <input x-ref="fileInput" type="file" class="hidden" wire:model="{{ $wireModel }}"
            name="{{ $wireModel }}{{ $multiple ? '[]' : '' }}" {{ $multiple ? 'multiple' : '' }} accept="{{ $accept }}"
            x-on:change="handleFileChange($event)">
    </div>

    <!-- Previews -->
    <div class="flex flex-wrap justify-center gap-4 mt-4 w-full">
        <template x-for="(f, index) in files" :key="index">
            <div class="relative">
                <img :src="f.url" alt="Preview" class="w-32 h-32 object-cover border rounded-md">

                <!-- Remove -->
                <button type="button" x-on:click.stop="removeFile(index)"
                    class="absolute top-0 right-0 p-1 bg-red-500 text-white rounded-full hover:bg-red-700">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-4 w-4">
                        <path fill-rule="evenodd"
                            d="M5.47 5.47a.75.75 0 0 1 1.06 0L12 10.94l5.47-5.47a.75.75 0 1 1 1.06 1.06L13.06 12l5.47 5.47a.75.75 0 1 1-1.06 1.06L12 13.06l-5.47 5.47a.75.75 0 0 1-1.06-1.06L10.94 12 5.47 6.53a.75.75 0 0 1 0-1.06Z"
                            clip-rule="evenodd"></path>
                    </svg>
                </button>
            </div>
        </template>
    </div>
    {{ $slot }}
</div>