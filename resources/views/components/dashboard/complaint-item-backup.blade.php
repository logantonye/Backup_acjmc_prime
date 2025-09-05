@props(['complaint'])

<li class="md:grid flex justify-between grid-cols-7 py-4 border-b border-gray-300">
    <div class="col-span-2 flex items-center gap-2">
        <a class="h-10 aspect-square rounded-full bg-blue-100 text-blue-950 flex justify-center items-center"
            wire:navigate href="{{ route('complaints.detail', ['id' => $complaint->id]) }}">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                stroke="currentColor" aria-hidden="true" data-slot="icon" class="h-6">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z">
                </path>
            </svg>
        </a>
        <a class="flex flex-col" wire:navigate href="{{ route('complaints.detail', ['id' => $complaint->id]) }}">
            <h3 class="font-semibold text-xs max-w-[300px] truncate">{{ $complaint->title }}</h3>
            <p class="text-xs">{{ $complaint->crime_number }}</p>
        </a>
    </div>
    <div class="md:flex col-span-2 flex flex-col text-sm">
        <h3 class="font-semibold text-xs">Date</h3>
        <div class="text-sm">{{ $complaint->complaint_at->format('F jS, Y h:i A') }}</div>
    </div>
    <div class="flex items-center justify-between col-span-1 md:col-span-3 gap-6 mt-2 md:mt-0">
        <div class="flex-col hidden md:flex">
            <h3 class="font-semibold text-xs">Status</h3>
            <div class="text-amber-700 text-sm">{{ $complaint->status->name }}</div>
        </div>
        <x-dropdown>
            <x-slot name="trigger">
                <x-icon name="ellipsis-vertical" size="10" />
            </x-slot>
            <x-dropdown.item wire:navigate href="{{ route('complaints.detail', ['id' => $complaint->id]) }}"
                icon="eye" label="View" />
            <x-dropdown.item x-on:click="$dispatch('transfer_initiated', {id: {{ $complaint->id }}})"
                icon="clipboard" label="Transfer" />
            <x-dropdown.item icon="pencil-square" label="Edit" />
        </x-dropdown>
    </div>
</li>
