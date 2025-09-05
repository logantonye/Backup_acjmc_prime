@props(['suspect'])

<li class="md:grid flex justify-between grid-cols-7 py-4">
    <div class="col-span-2 flex items-center gap-2">
        <a class="h-10 aspect-square rounded-full bg-blue-100 text-blue-950 flex justify-center items-center"
            wire:navigate href="{{ route('suspects.detail', ['id' => $suspect->id]) }}">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                stroke="currentColor" aria-hidden="true" data-slot="icon" class="h-6">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z">
                </path>
            </svg>
        </a>
        <a class="flex flex-col" wire:navigate href="{{ route('suspects.detail', ['id' => $suspect->id]) }}">
            <h4 class="font-semibold text-xs">{{ $suspect->fname }} {{ $suspect->mname }} {{ $suspect->lname }}</h4>
        </a>
    </div>
    <div class="md:flex  col-span-2 flex flex-col text-sm">
        <h3 class="font-semibold text-xs">Date</h3>
        <div class="text-sm">{{ $suspect->arrested_at ? $suspect->arrested_at->format('F jS, Y h:i A') :
            $suspect->created_at->format('F jS, Y h:i A') }}</div>
    </div>
    <div class="flex items-center justify-between col-span-3 gap-6 mt-2 md:mt-0">
        <div class="flex-col hidden md:flex ">
            <h3 class="font-semibold text-xs">Status</h3>
            <div class="text-amber-700 text-sm">Released On Bail</div>
        </div>
        <x-dropdown>
            <x-slot name="trigger">
                <x-icon name="ellipsis-vertical" size="10" />
            </x-slot>
            <x-dropdown.item wire:navigate href="{{ route('suspects.detail', ['id' => $suspect->id]) }}" icon="eye"
                label="View" />
        </x-dropdown>
    </div>
</li>