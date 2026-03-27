@props(['name', 'label' => null, 'accept' => 'image/*'])
@isset($attributes['wire:model'])
    @php $wireModel = $attributes['wire:model']; @endphp
@else
    @php $wireModel = $name; @endphp
@endisset

<div x-data="imageSingleInput('{{ $wireModel }}', '{{ route('file.upload') }}', '{{ route('file.delete') }}')"
     class="flex flex-col items-center space-y-2">
    @if ($label)
        <label class="text-sm font-medium text-gray-700">{{ $label }}</label>
    @endif

    <!-- Upload box -->
    <div x-on:click="$refs.fileInput.click()"
         class="relative flex h-32 w-32 cursor-pointer items-center justify-center overflow-hidden rounded-full border-2 border-dashed border-gray-300">

        <!-- Preview -->
        <template x-if="file && file.url">
            <img :src="file.url"
                 class="h-full w-full object-cover"
                 alt="Preview">
        </template>

        <!-- Default icon -->
        <template x-if="!file || !file.url">
            <div class="flex flex-col items-center">
                <svg xmlns="http://www.w3.org/2000/svg"
                     viewBox="0 0 24 24"
                     fill="currentColor"
                     aria-hidden="true"
                     class="h-12 w-12 text-gray-400">
                    <path fill-rule="evenodd"
                          d="M7.5 6a4.5 4.5 0 1 1 9 0 4.5 4.5 0 0 1-9 0ZM3.751 20.105a8.25 8.25 0 0 1 16.498 0 .75.75 0 0 1-.437.695A18.683 18.683 0 0 1 12 22.5c-2.786 0-5.433-.608-7.812-1.7a.75.75 0 0 1-.437-.695Z"
                          clip-rule="evenodd"></path>
                </svg>
                <span x-show="!$data.uploading"
                      class="mt-1 text-xs text-gray-500">Upload</span>
            </div>
        </template>

        <!-- Upload Progress -->
        <div x-show="$data.uploading"
             class="absolute inset-0 flex flex-col items-center justify-center bg-white bg-opacity-90">
            <div class="h-2 w-20 rounded-full bg-gray-200">
                <div class="h-2 rounded-full bg-blue-600 transition-all duration-300"
                     :style="`width: ${$data.uploadProgress}%`"></div>
            </div>
            <p class="mt-1 text-xs text-blue-600"><span x-text="$data.uploadProgress"></span>%</p>
        </div>

        <!-- Remove button -->
        <button x-show="file && file.url && !$data.uploading"
                x-on:click.stop="removeFile()"
                type="button"
                class="absolute right-1 top-1 rounded-full bg-red-600 p-1 text-xs text-white hover:bg-red-700">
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

    <!-- File info -->
    <div x-show="file && file.url && !$data.uploading"
         class="text-center">
        <p class="text-xs text-gray-600"
           x-text="file?.name || 'Unnamed file'"></p>
        <p class="text-xs text-gray-500"
           x-text="file?.size ? Math.round(file.size / 1024) + 'KB' : 'Unknown size'"></p>
    </div>

    <!-- File input (hidden) -->
    <input x-ref="fileInput"
           type="file"
           accept="{{ $accept }}"
           class="hidden"
           x-on:change="handleFileChange($event)"
           :disabled="$data.uploading">

    {{ $slot }}
</div>
