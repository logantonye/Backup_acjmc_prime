@props(['title', 'items', 'type', 'emptyMessage' => 'No recent items'])

<div class="bg-white shadow p-4">
    <div class="flex justify-between items-center mb-4">
        <h4 class="font-bold">{{ $title }}</h4>
    </div>
    <div>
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
