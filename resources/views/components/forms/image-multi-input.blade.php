@props(['name', 'label' => null, 'multiple' => false, 'accept' => 'image/*'])
@isset($attributes['wire:model'])
    @php $wireModel = $attributes['wire:model']; @endphp
@else
    @php $wireModel = $name; @endphp
@endisset
<div x-data="{
    files: [],
    handleFileChange(e) {
        // Add new files to existing selection instead of replacing
        const newFiles = Array.from(e.target.files).map(file => ({
            file,
            url: URL.createObjectURL(file)
        }));

        // Append new files to existing files array
        this.files = [...this.files, ...newFiles];
        $wire.set('{{ $wireModel }}', this.files);

        // Clear the input so the same files can be selected again if needed
        e.target.value = null;
    },
    removeFile(index) {
        // Clean up the URL object to prevent memory leaks
        URL.revokeObjectURL(this.files[index].url);

        this.files.splice(index, 1);
        if (this.files.length === 0) {
            $refs.fileInput.value = null;
        }
        $wire.set('{{ $wireModel }}', this.files);
    },
    clearAllFiles() {
        // Clean up all URL objects to prevent memory leaks
        this.files.forEach(f => URL.revokeObjectURL(f.url));

        this.files = [];
        $wire.set('{{ $wireModel }}', this.files);
        $refs.fileInput.value = null;
    }
}"
     class="flex w-full flex-col items-center">
    <!-- Upload area -->
    <div class="file relative flex w-full cursor-pointer flex-col items-center justify-center gap-2 rounded-md border-2 border-dashed border-gray-300 p-6 text-gray-400"
         x-on:click="$refs.fileInput.click()">
        <!-- Icon -->
        <svg xmlns="http://www.w3.org/2000/svg"
             viewBox="0 0 24 24"
             fill="currentColor"
             class="h-10">
            <path fill-rule="evenodd"
                  d="M12 2.25a.75.75 0 0 1 .75.75v11.69l3.22-3.22a.75.75 0 1 1 1.06 1.06l-4.5 4.5a.75.75 0 0 1-1.06 0l-4.5-4.5a.75.75 0 1 1 1.06-1.06l3.22 3.22V3a.75.75 0 0 1 .75-.75Zm-9 13.5a.75.75 0 0 1 .75.75v2.25a1.5 1.5 0 0 0 1.5 1.5h13.5a1.5 1.5 0 0 0 1.5-1.5V16.5a.75.75 0 0 1 1.5 0v2.25a3 3 0 0 1-3 3H5.25a3 3 0 0 1-3-3V16.5a.75.75 0 0 1 .75-.75Z"
                  clip-rule="evenodd"></path>
        </svg>

        @if ($label)
            <p class="text-center text-sm">{{ $label }}</p>
        @else
            <p class="text-center text-sm">
                {{ $multiple ? 'Upload files' : 'Upload file' }}
            </p>
        @endif

        <!-- Show count of selected files -->
        <p x-show="files.length > 0"
           class="text-xs font-medium text-blue-600">
            <span x-text="files.length"></span> file<span x-show="files.length !== 1">s</span> selected
        </p>

        <!-- Input -->
        <input x-ref="fileInput"
               type="file"
               class="hidden"
               name="{{ $wireModel }}{{ $multiple ? '[]' : '' }}"
               {{ $multiple ? 'multiple' : '' }}
               accept="{{ $accept }}"
               x-on:change="handleFileChange($event)">
    </div>

    <!-- Clear All Button -->
    <div x-show="files.length > 0"
         class="mt-4 flex w-full justify-center">
        <button type="button"
                x-on:click="clearAllFiles()"
                class="rounded-md bg-red-500 px-4 py-2 text-sm text-white transition-colors hover:bg-red-600">
            Clear All Files
        </button>
    </div>

    <!-- Previews -->
    <div class="mt-4 flex w-full flex-wrap justify-center gap-4">
        <template x-for="(f, index) in files"
                  :key="index">
            <div class="relative">
                <img :src="f.url"
                     alt="Preview"
                     class="h-32 w-32 rounded-md border object-cover">

                <!-- Remove -->
                <button type="button"
                        x-on:click.stop="removeFile(index)"
                        class="absolute right-0 top-0 rounded-full bg-red-500 p-1 text-white hover:bg-red-700">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         viewBox="0 0 24 24"
                         fill="currentColor"
                         class="h-4 w-4">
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
