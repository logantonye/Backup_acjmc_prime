@props(['suspect'])

<li class="p-2 flex flex-col md:flex-row md:items-center gap-4">
    <div class="flex-1">
        <a class="font-semibold text-sm hover:underline" wire:navigate
            href="{{ route('suspects.detail', ['id' => $suspect->id]) }}">
            <h4 class="font-semibold text-xs">{{ $suspect->fname }} {{ $suspect->mname }} {{ $suspect->lname }}</h4>
        </a>
    </div>
    <div class="md:flex col-span-2 flex flex-col text-sm">
        <h3 class="font-semibold text-xs">Date</h3>
        <div class="text-sm">{{ $suspect->arrested_at->format('F jS, Y h:i A') }}</div>
    </div>
    <div class="flex items-center justify-between col-span-3 gap-6 mt-2 md:mt-0">
        <div class="flex-col hidden md:flex">
            <h3 class="font-semibold text-xs">Status</h3>
            <div class="text-amber-700 text-sm">{{ $suspect->status->name }}</div>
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