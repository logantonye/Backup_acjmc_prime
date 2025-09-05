@props([
    'title',
    'items',
    'viewMoreRoute',
    'type' => 'complaints', // 'complaints', 'suspects', 'reports'
    'emptyMessage' => 'No items available'
])

<div class="bg-white shadow md:col-span-3 h-max">
    <div class="border-b border-gray-300-2 border-gray-300 p-4 flex justify-between">
        <h3>{{ $title }}</h3>
        <a class="flex gap-1 items-center" wire:navigate href="{{ $viewMoreRoute }}">
            View more
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"
                data-slot="icon" class="h-4">
                <path fill-rule="evenodd"
                    d="M16.28 11.47a.75.75 0 0 1 0 1.06l-7.5 7.5a.75.75 0 0 1-1.06-1.06L14.69 12 7.72 5.03a.75.75 0 0 1 1.06-1.06l7.5 7.5Z"
                    clip-rule="evenodd"></path>
            </svg>
        </a>
    </div>
    <ul class="p-4 flex flex-col">
        @forelse ($items as $item)
            @if($type === 'complaints')
                <x-dashboard.complaint-item :complaint="$item" />
            @elseif($type === 'suspects')
                <x-dashboard.suspect-item :suspect="$item" />
            @else
                <li class="p-2 flex flex-col">
                    <p>{{ $emptyMessage }}</p>
                </li>
            @endif
        @empty
            <li class="p-2 flex flex-col">
                <p>{{ $emptyMessage }}</p>
            </li>
        @endforelse
    </ul>
</div>
