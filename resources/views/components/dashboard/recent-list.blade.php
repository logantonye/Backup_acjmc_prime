@props(['title', 'items', 'type', 'emptyMessage' => 'No recent items', 'route'])

<div class="bg-white shadow">
    <div class="mb-4 flex items-center justify-between border-b-2 border-gray-300 px-4 py-4">
        <h4 class="sm:text-2xl">{{ $title }}</h4>
        <div class="flex items-center justify-center space-x-2">
            <a class="text-gray-600 sm:text-lg"
               wire:navigate
               href="{{ $route }}">View more</a>
            <x-icon name="chevron-right"
                    class="h-4" />
        </div>
    </div>
    <div class="px-4">
        @if ($items->count() > 0)
            <ul class="divide-y divide-gray-300">
                @foreach ($items as $item)
                    @if ($type === 'complaints')
                        <x-dashboard.complaint-item :complaint="$item" />
                    @elseif($type === 'suspects')
                        <x-dashboard.suspect-item :suspect="$item" />
                    @elseif ($type === 'reports')
                        <x-dashboard.report-item :report="$item" />
                    @elseif ($type === 'returns')
                        <x-dashboard.return-item :return="$item" />
                    @elseif ($type === 'inmates')
                        <x-dashboard.inmate-item :inmate="$item" />
                    @elseif ($type === 'non_custodial_convicts')
                        <x-dashboard.non-custodial-convict-item :convict="$item" />
                    @elseif ($type === 'convicts')
                        <x-dashboard.convict-item :convict="$item" />
                    @endif
                @endforeach
            </ul>
        @else
            <div class="py-8 text-center">
                <p class="text-gray-500">{{ $emptyMessage }}</p>
            </div>
        @endif
    </div>
</div>
