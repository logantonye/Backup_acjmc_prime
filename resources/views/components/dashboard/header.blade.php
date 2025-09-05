@props(['user'])

<div class="flex flex-col md:flex-row justify-between md:items-center gap-2">
    <div>
        <h3 class="text-nowrap">Welcome {{ $user->fullName() }}</h3>
        <p class="text-gray-400 hidden md:block">Dashboard Reports</p>
    </div>
    <div class="flex gap-4 md:gap-6">
        @if (auth()->user()->can('file complaints'))
        <a class="bg-blue-950 text-white px-4 py-2 flex items-center gap-2 rounded-full" wire:navigate
            href="{{ route('complaints.create') }}">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"
                data-slot="icon" class="h-6">
                <path fill-rule="evenodd"
                    d="M12 3.75a.75.75 0 0 1 .75.75v6.75h6.75a.75.75 0 0 1 0 1.5h-6.75v6.75a.75.75 0 0 1-1.5 0v-6.75H4.5a.75.75 0 0 1 0-1.5h6.75V4.5a.75.75 0 0 1 .75-.75Z"
                    clip-rule="evenodd"></path>
            </svg>
            File Complaint
        </a>
        @endif
        @if (auth()->user()->can('create report'))
        <button x-on:click="$dispatch('show-create-report')"
            class="bg-blue-950 text-white px-4 py-2 flex items-center gap-2 rounded-full">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"
                data-slot="icon" class="h-6">
                <path fill-rule="evenodd"
                    d="M5.625 1.5H9a3.75 3.75 0 0 1 3.75 3.75v1.875c0 1.036.84 1.875 1.875 1.875H16.5a3.75 3.75 0 0 1 3.75 3.75v7.875c0 1.035-.84 1.875-1.875 1.875H5.625a1.875 1.875 0 0 1-1.875-1.875V3.375c0-1.036.84-1.875 1.875-1.875ZM12.75 12a.75.75 0 0 0-1.5 0v2.25H9a.75.75 0 0 0 0 1.5h2.25V18a.75.75 0 0 0 1.5 0v-2.25H15a.75.75 0 0 0 0-1.5h-2.25V12Z"
                    clip-rule="evenodd"></path>
                <path
                    d="M14.25 5.25a5.23 5.23 0 0 0-1.279-3.434 9.768 9.768 0 0 1 6.963 6.963A5.23 5.23 0 0 0 16.5 7.5h-1.875a.375.375 0 0 1-.375-.375V5.25Z">
                </path>
            </svg>
            Create Report
        </button>
        @endif
    </div>
</div>