@props(['complaint', 'index'])

<!-- Mobile Card View -->
<div class="bg-white p-4 transition-colors hover:bg-gray-50 md:hidden">
    <div class="flex items-start justify-between">
        <div class="flex items-center gap-3">
            <a class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-100 text-blue-900"
               wire:navigate
               href="{{ route('complaints.detail', ['id' => $complaint->id]) }}">
                <svg xmlns="http://www.w3.org/2000/svg"
                     viewBox="0 0 24 24"
                     fill="currentColor"
                     aria-hidden="true"
                     data-slot="icon"
                     class="h-5">
                    <path
                          d="M5.625 1.5c-1.036 0-1.875.84-1.875 1.875v17.25c0 1.035.84 1.875 1.875 1.875h12.75c1.035 0 1.875-.84 1.875-1.875V12.75A3.75 3.75 0 0 0 16.5 9h-1.875a1.875 1.875 0 0 1-1.875-1.875V5.25A3.75 3.75 0 0 0 9 1.5H5.625Z">
                    </path>
                    <path
                          d="M12.971 1.816A5.23 5.23 0 0 1 14.25 5.25v1.875c0 .207.168.375.375.375H16.5a5.23 5.23 0 0 1 3.434 1.279 9.768 9.768 0 0 0-6.963-6.963Z">
                    </path>
                </svg>
            </a>
            <div>
<<<<<<< HEAD
                <h3 class="font-medium text-gray-900">{{ $complaint->crime_registration_number }}</h3>
                {{-- <p class="text-sm text-gray-500">
                    {{ substr($complaint->description, 0, 50) }}{{ strlen($complaint->description) > 50 ? '...' : '' }}
                </p> --}}
=======
                <h3 class="font-medium text-gray-900">{{ $complaint->title }}</h3>
                <p class="text-sm text-gray-500">
                    {{ substr($complaint->description, 0, 50) }}{{ strlen($complaint->description) > 50 ? '...' : '' }}
                </p>
>>>>>>> main
                <div class="mt-1 flex flex-wrap gap-2 text-xs text-gray-500">
                    <span>{{ $complaint->offences->first()->name ?? 'N/A' }}</span>
                    <span>•</span>
                    <span>{{ $complaint->created_at->format('M j, Y') }}</span>
                    <span>•</span>
                    <span>{{ $complaint->status->name }}</span>
                </div>
            </div>
        </div>
        <div class="relative">
            <x-dropdown>
                <x-slot name="trigger">
                    <x-icon name="ellipsis-vertical"
                            size="10" />
                </x-slot>
                <x-dropdown.item wire:navigate
                                 href="{{ route('complaints.detail', ['id' => $complaint->id]) }}"
                                 icon="eye"
                                 label="View" />
                @if (auth()->user()->can('transfer complaints'))
                    <x-dropdown.item x-on:click="$dispatch('transfer_initiated', {id: {{ $complaint->id }} })"
                                     icon="clipboard"
                                     label="Transfer" />
                @endif
                @if (auth()->user()->can('file complaints'))
                    <x-dropdown.item x-on:click="$dispatch('edit-complaint', {complaintId: {{ $complaint->id }}})"
                                     icon="pencil-square"
                                     label="Edit" />
                @endif
            </x-dropdown>
        </div>
    </div>
</div>

<!-- Desktop Grid View -->
<div class="hidden bg-white px-4 py-3 transition-colors hover:bg-gray-50 md:grid md:grid-cols-12 md:gap-4 md:text-sm">
    <div class="flex items-center md:col-span-1">
        <span class="font-medium text-gray-700">{{ $index }}</span>
    </div>
<<<<<<< HEAD
    {{-- <div class="flex items-center md:col-span-2">
=======
    <div class="flex items-center md:col-span-2">
>>>>>>> main
        <div class="flex items-center gap-3">
            <a class="flex h-8 w-8 items-center justify-center rounded-full bg-blue-100 text-blue-900"
               wire:navigate
               href="{{ route('complaints.detail', ['id' => $complaint->id]) }}">
                <svg xmlns="http://www.w3.org/2000/svg"
                     viewBox="0 0 24 24"
                     fill="currentColor"
                     aria-hidden="true"
                     data-slot="icon"
                     class="h-4">
                    <path
                          d="M5.625 1.5c-1.036 0-1.875.84-1.875 1.875v17.25c0 1.035.84 1.875 1.875 1.875h12.75c1.035 0 1.875-.84 1.875-1.875V12.75A3.75 3.75 0 0 0 16.5 9h-1.875a1.875 1.875 0 0 1-1.875-1.875V5.25A3.75 3.75 0 0 0 9 1.5H5.625Z">
                    </path>
                    <path
                          d="M12.971 1.816A5.23 5.23 0 0 1 14.25 5.25v1.875c0 .207.168.375.375.375H16.5a5.23 5.23 0 0 1 3.434 1.279 9.768 9.768 0 0 0-6.963-6.963Z">
                    </path>
                </svg>
            </a>
            <a wire:navigate
               href="{{ route('complaints.detail', ['id' => $complaint->id]) }}"
               class="font-medium text-gray-900 hover:text-blue-600">
                {{ $complaint->title }}
            </a>
        </div>
<<<<<<< HEAD
    </div> --}}
=======
    </div>
>>>>>>> main
    <div class="flex items-center md:col-span-2">
        <span
              class="text-gray-700">{{ substr($complaint->description, 0, 40) }}{{ strlen($complaint->description) > 40 ? '...' : '' }}</span>
    </div>
    <div class="flex items-center md:col-span-2">
        <span class="text-gray-700">{{ $complaint->offences->first()->name ?? 'N/A' }}</span>
    </div>
    <div class="flex items-center md:col-span-2">
<<<<<<< HEAD
        <span class="text-gray-700">{{ $complaint->created_at->format('M j, Y') }}</span>
    </div>
    <div class="flex items-center md:col-span-2">
        <span class="text-gray-700">{{ $complaint->department ?? 'N/A' }}</span>
=======
        <span class="text-gray-700">{{ $complaint->created_at->format('F jS, Y h:i A') }}</span>
>>>>>>> main
    </div>
    <div class="flex items-center md:col-span-1">
        <span class="inline-flex rounded-full px-2 py-1 text-xs font-medium">
            {{ $complaint->status->name }}
        </span>
    </div>
    <div class="flex items-center md:col-span-1">
        <span class="text-gray-500">N/A</span>
    </div>
    <div class="flex items-center justify-end md:col-span-1">
        <div class="relative">
            <x-dropdown>
                <x-slot name="trigger">
                    <x-icon name="ellipsis-vertical"
                            size="10" />
                </x-slot>
                <x-dropdown.item wire:navigate
                                 href="{{ route('complaints.detail', ['id' => $complaint->id]) }}"
                                 icon="eye"
                                 label="View" />
                @if (auth()->user()->can('transfer complaints'))
                    <x-dropdown.item x-on:click="$dispatch('transfer_initiated', {id: {{ $complaint->id }} })"
                                     icon="clipboard"
                                     label="Transfer" />
                @endif
                @if (auth()->user()->can('file complaints'))
                    <x-dropdown.item x-on:click="$dispatch('edit-complaint', {complaintId: {{ $complaint->id }}})"
                                     icon="pencil-square"
                                     label="Edit" />
                @endif
            </x-dropdown>
        </div>
    </div>
</div>
