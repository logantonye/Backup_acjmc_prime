@props(['name', 'label' => null, 'multiple' => true, 'accept' => ''])
@isset($attributes['wire:model'])
    @php $wireModel = $attributes['wire:model']; @endphp
@else
    @php $wireModel = $name; @endphp
@endisset

<div x-data="fileMultiInput('{{ $wireModel }}', '{{ route('file.upload') }}', '{{ route('file.delete') }}')"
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

    <!-- File Previews -->
    <div class="mt-4 flex w-full flex-wrap justify-center gap-4">
        <template x-for="(file, originalIndex) in files"
                  :key="originalIndex">
            <div class="relative flex w-64 flex-col"
                 x-show="file != null && file.url">

                <!-- File Preview Container -->
                <div
                     class="relative flex h-32 w-full items-center justify-center overflow-hidden rounded-md border bg-gray-50">
                    <!-- Image Preview -->
                    <template x-if="file.type && file.type.startsWith('image/')">
                        <img :src="file.url"
                             :alt="file?.name || 'File'"
                             class="h-full w-full object-cover">
                    </template>

                    <!-- Non-Image File Icon -->
                    <template x-if="!file.type || !file.type.startsWith('image/')">
                        <div class="flex h-full w-full flex-col items-center justify-center p-4 text-center">
                            <!-- File Icon -->
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 viewBox="0 0 24 24"
                                 fill="currentColor"
                                 class="h-12 w-12 text-gray-400"
                                 :class="{
                                     'text-red-500': file.name && file.name.toLowerCase().includes('.pdf'),
                                     'text-blue-500': file.name && (file.name.toLowerCase().includes('.doc') || file
                                         .name.toLowerCase().includes('.docx')),
                                     'text-green-500': file.name && (file.name.toLowerCase().includes('.xls') || file
                                         .name.toLowerCase().includes('.xlsx')),
                                     'text-purple-500': file.name && (file.name.toLowerCase().includes('.mp4') || file
                                         .name.toLowerCase().includes('.avi') || file.name.toLowerCase().includes(
                                             '.mov')),
                                     'text-orange-500': file.name && (file.name.toLowerCase().includes('.mp3') || file
                                         .name.toLowerCase().includes('.wav'))
                                 }">
                                <path fill-rule="evenodd"
                                      d="M5.625 1.5c-1.036 0-1.875.84-1.875 1.875v17.25c0 1.035.84 1.875 1.875 1.875h12.75c1.035 0 1.875-.84 1.875-1.875V12.75A3.75 3.75 0 0 0 16.5 9h-1.875a1.875 1.875 0 0 1-1.875-1.875V5.25A3.75 3.75 0 0 0 9 1.5H5.625ZM7.5 15a.75.75 0 0 1 .75-.75h7.5a.75.75 0 0 1 0 1.5h-7.5A.75.75 0 0 1 7.5 15Zm.75 2.25a.75.75 0 0 0 0 1.5H12a.75.75 0 0 0 0-1.5H8.25Z"
                                      clip-rule="evenodd" />
                                <path
                                      d="M12.971 1.816A5.23 5.23 0 0 1 14.25 5.25v1.875c0 .207.168.375.375.375H16.5a5.23 5.23 0 0 1 3.434 1.279 9.768 9.768 0 0 0-6.963-6.963Z" />
                            </svg>

                            <!-- File Extension -->
                            <span class="mt-1 text-xs font-bold uppercase"
                                  x-text="file.name ? file.name.split('.').pop() : 'FILE'"
                                  :class="{
                                      'text-red-500': file.name && file.name.toLowerCase().includes('.pdf'),
                                      'text-blue-500': file.name && (file.name.toLowerCase().includes('.doc') || file
                                          .name.toLowerCase().includes('.docx')),
                                      'text-green-500': file.name && (file.name.toLowerCase().includes('.xls') || file
                                          .name.toLowerCase().includes('.xlsx')),
                                      'text-purple-500': file.name && (file.name.toLowerCase().includes('.mp4') || file
                                          .name.toLowerCase().includes('.avi') || file.name.toLowerCase().includes(
                                              '.mov')),
                                      'text-orange-500': file.name && (file.name.toLowerCase().includes('.mp3') || file
                                          .name.toLowerCase().includes('.wav')),
                                      'text-gray-500': !file.name || (!file.name.toLowerCase().includes('.pdf') && !file
                                          .name.toLowerCase().includes('.doc') && !file.name.toLowerCase().includes(
                                              '.xls') && !file.name.toLowerCase().includes('.mp4') && !file.name
                                          .toLowerCase().includes('.mp3'))
                                  }"></span>
                        </div>
                    </template>

                    <!-- File size badge -->
                    <div class="absolute left-1 top-1 rounded bg-blue-600 bg-opacity-75 px-1 py-0.5 text-xs text-white">
                        <span x-text="file?.size ? Math.round(file.size / 1024) + 'KB' : 'Unknown size'"></span>
                    </div>

                    <!-- Remove button -->
                    <button type="button"
                            x-on:click.stop="removeFile(originalIndex)"
                            :disabled="uploading"
                            class="absolute right-1 top-1 rounded-full bg-red-500 p-1 text-white hover:bg-red-700 disabled:bg-gray-400">
                        <svg xmlns="http://www.w3.org/2000/svg"
                             viewBox="0 0 24 24"
                             fill="currentColor"
                             class="h-3 w-3">
                            <path fill-rule="evenodd"
                                  d="M5.47 5.47a.75.75 0 0 1 1.06 0L12 10.94l5.47-5.47a.75.75 0 1 1 1.06 1.06L13.06 12l5.47 5.47a.75.75 0 1 1-1.06 1.06L12 13.06l-5.47 5.47a.75.75 0 0 1-1.06-1.06L10.94 12 5.47 6.53a.75.75 0 0 1 0-1.06Z"
                                  clip-rule="evenodd"></path>
                        </svg>
                    </button>
                </div>

                <!-- File name -->
                <div class="mt-2 truncate text-center text-xs text-gray-700">
                    <span x-text="file?.name || 'Unnamed file'"></span>
                </div>
            </div>
        </template>
    </div>
    {{ $slot }}
</div>
