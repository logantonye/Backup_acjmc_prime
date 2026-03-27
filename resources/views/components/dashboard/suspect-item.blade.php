@props(['suspect'])

<li class="flex grid-cols-7 justify-between py-4 md:grid">
    <div class="col-span-2 flex items-center gap-2">
        <a class="flex aspect-square h-10 items-center justify-center rounded-full bg-blue-100 text-blue-950"
           wire:navigate
           href="{{ route('suspects.detail', ['id' => $suspect->id]) }}">
            <svg xmlns="http://www.w3.org/2000/svg"
                 fill="none"
                 viewBox="0 0 24 24"
                 stroke-width="1.5"
                 stroke="currentColor"
                 aria-hidden="true"
                 data-slot="icon"
                 class="h-6">
                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z">
                </path>
            </svg>
        </a>
        <a class="flex flex-col"
           wire:navigate
           href="{{ route('suspects.detail', ['id' => $suspect->id]) }}">
            <h4 class="text-xs font-semibold">{{ $suspect->fname }} {{ $suspect->mname }} {{ $suspect->lname }}</h4>
        </a>
    </div>
    <div class="col-span-2 flex flex-col text-sm md:flex">
        <h3 class="text-xs font-semibold">Date</h3>
        <div class="text-sm">
            {{ $suspect->arrested_at ? $suspect->arrested_at->format('F jS, Y') : $suspect->created_at->format('F jS, Y') }}
        </div>
    </div>
    <div class="col-span-3 mt-2 flex items-center justify-between gap-6 md:mt-0">
        <div class="hidden flex-col md:flex">
            <h3 class="text-xs font-semibold">Status</h3>
            <div class="text-sm text-amber-700">{{ $suspect->status->name }}</div>
        </div>
        <x-dropdown>
            <x-slot name="trigger">
                <x-icon name="ellipsis-vertical"
                        size="10" />
            </x-slot>
            <x-dropdown.item wire:navigate
                             href="{{ route('suspects.detail', ['id' => $suspect->id]) }}"
                             icon="eye"
                             label="View" />
        </x-dropdown>
    </div>
</li>
