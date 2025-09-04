@props([
'name', // Livewire property (e.g. "files")
'label' => null, // Optional label
'multiple' => true, // Multiple file support
'accept' => '', // Acceptable MIME types, e.g. "image/*,application/pdf"
'removeMethod' => null // Livewire method to remove a file (e.g. "removeFile")
])

<div class="w-full flex flex-col gap-4">

    <!-- List of uploaded files -->
    <div class="flex flex-col">
        @isset($attributes['wire:model'])
        @php $wireModel = $attributes['wire:model']; @endphp
        @else
        @php $wireModel = $name; @endphp
        @endisset

        @foreach ($this->{$wireModel} ?? [] as $key => $file)
        <div wire:key="{{ $key }}" class="flex items-center justify-between bg-gray-100 p-2 rounded mb-2">

            <div class="flex items-center gap-3">
                @if (method_exists($file, 'temporaryUrl') && Str::startsWith($file->getMimeType(), 'image/'))
                <!-- Image preview -->
                <img src="{{ $file->temporaryUrl() }}" class="w-12 h-12 object-cover rounded border" alt="Preview">
                @endif

                <!-- File name -->
                <span class="truncate text-sm">
                    {{ method_exists($file, 'getClientOriginalName') ? $file->getClientOriginalName() : $file }}
                </span>
            </div>

            @if($removeMethod)
            <button wire:click="{{ $removeMethod }}({{ $key }})" type="button"
                class="px-2 py-1 text-xs bg-red-600 text-white rounded hover:bg-red-700">
                Remove
            </button>
            @endif
        </div>
        @endforeach
    </div>

    <!-- File input area -->
    <div class="file border-2 border-dashed p-8 flex flex-col justify-center items-center gap-4 text-gray-400 relative rounded cursor-pointer"
        x-on:click="$refs.fileInput.click()">

        <!-- Upload icon -->
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
            class="h-10">
            <path stroke-linecap="round" stroke-linejoin="round"
                d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
        </svg>

        <p class="text-center text-sm">
            {{ $label ?? ($multiple ? 'Upload files' : 'Upload a file') }}
        </p>

        <!-- File input (hidden but clickable only via wrapper) -->
        <input x-ref="fileInput" wire:model="{{ $wireModel }}" type="file"
            class="absolute inset-0 opacity-0 pointer-events-none" accept="{{ $accept }}" {{ $multiple ? 'multiple' : ''
            }}>
    </div>
</div>