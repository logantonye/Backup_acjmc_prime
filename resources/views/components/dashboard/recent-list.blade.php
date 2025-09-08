@props(['title', 'items', 'type', 'emptyMessage' => 'No recent items', 'route'])

<div class="bg-white shadow">
    <div class="flex justify-between items-center mb-4 border-b-2 px-4 py-4 border-gray-300">
        <h4 class="sm:text-2xl">{{ $title }}</h4>
        <div class="flex space-x-2 items-center justify-center">
            <a class="text-gray-600 sm:text-lg" wire:navigate href="{{ $route }}">View more</a>
            <x-icon name="chevron-right" class="h-4" />
        </div>
    </div>
    <div class="p-4">
        @if($items->count() > 0)
        <ul class="divide-y divide-gray-300">
            @foreach($items as $item)
            @if($type === 'complaints')
            <x-dashboard.complaint-item :complaint="$item" />
            @elseif($type === 'suspects')
            <x-dashboard.suspect-item :suspect="$item" />
            @elseif ($type === 'reports')
            <x-dashboard.report-item :report="$item" />
            @endif
            @endforeach
        </ul>
        @else
        <div class="text-center py-8">
            <p class="text-gray-500">{{ $emptyMessage }}</p>
        </div>
        @endif
    </div>
</div>
