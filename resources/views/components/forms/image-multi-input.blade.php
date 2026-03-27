@props(['name', 'label' => null, 'multiple' => false, 'accept' => 'image/*'])
@isset($attributes['wire:model'])
    @php $wireModel = $attributes['wire:model']; @endphp
@else
    @php $wireModel = $name; @endphp
@endisset
<div x-data="imageMultiInput('{{ $wireModel }}', '{{ route('file.upload') }}', '{{ route('file.delete') }}')"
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
        <p x-show="files.filter(f => f != null && f.url).length > 0"
           class="text-xs font-medium text-blue-600">
            <span x-text="files.filter(f => f != null && f.url).length"></span> file<span
                  x-show="files.filter(f => f != null && f.url).length !== 1">s</span> selected
        </p>

        <!-- Upload Progress -->
        <div x-show="uploading"
             class="mt-2 w-full">
            <div class="h-2 rounded-full bg-gray-200">
                <div class="h-2 rounded-full bg-blue-600 transition-all duration-300"
                     :style="`width: ${uploadProgress}%`"></div>
            </div>
            <p class="mt-1 text-center text-xs">Uploading... <span x-text="uploadProgress"></span>%</p>
        </div>

        <!-- Input -->
        <input x-ref="fileInput"
               type="file"
               class="hidden"
               {{ $multiple ? 'multiple' : '' }}
               accept="{{ $accept }}"
               x-on:change="handleFileChange($event)"
               :disabled="uploading">
    </div>

    <!-- Clear All Button -->
    <div x-show="files.length > 0"
         class="mt-4 flex w-full justify-center">
        <button type="button"
                x-on:click="clearAllFiles()"
                :disabled="uploading"
                class="rounded-md bg-red-500 px-4 py-2 text-sm text-white transition-colors hover:bg-red-600 disabled:bg-gray-400">
            Clear All Files
        </button>
    </div>

    <!-- Previews -->
    <div class="mt-4 flex w-full flex-wrap justify-center gap-4">
        <template x-for="(file, originalIndex) in files"
                  :key="originalIndex">
            <div class="relative"
                 x-show="file != null && file.url">
                <img :src="file.url"
                     :alt="file?.name || 'File'"
                     class="h-32 w-32 rounded-md border object-cover">

                <!-- File name -->
                <div class="absolute bottom-0 left-0 right-0 truncate bg-black bg-opacity-75 p-1 text-xs text-white">
                    <span x-text="file?.name || 'Unnamed file'"></span>
                </div>

                <!-- File size -->
                <div class="absolute left-0 top-0 rounded-br bg-blue-600 bg-opacity-75 px-1 py-0.5 text-xs text-white">
                    <span x-text="file?.size ? Math.round(file.size / 1024) + 'KB' : 'Unknown size'"></span>
                </div>

                <!-- Remove -->
                <button type="button"
                        x-on:click.stop="removeFile(originalIndex)"
                        :disabled="uploading"
                        class="absolute right-0 top-0 rounded-full bg-red-500 p-1 text-white hover:bg-red-700 disabled:bg-gray-400">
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
