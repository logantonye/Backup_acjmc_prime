@props(['title', 'value', 'icon', 'color', 'route' => null])

@php
$bgColor = match($color) {
'red' => 'bg-red-50',
'orange' => 'bg-orange-50',
'blue' => 'bg-blue-50',
'green' => 'bg-green-50',
'yellow' => 'bg-yellow-50',
default => 'bg-gray-50'
};
$textColor = match($color) {
'red' => 'text-red-600',
'orange' => 'text-orange-600',
'blue' => 'text-blue-600',
'green' => 'text-green-600',
'yellow' => 'text-yellow-600',
default => 'text-gray-600'
};
@endphp

@if($route)
<a wire:navigate href="{{ $route }}"
    class="{{ $bgColor }} shadow p-4 flex flex-col md:flex-row md:gap-4 md:items-center cursor-pointer hover:shadow-lg transition duration-200">
    <div class="flex justify-between items-end">
        <div class="md:h-14 md:w-14 h-8 w-8 flex justify-center items-center rounded-full bg-white {{ $textColor }}">
            <x-icon :name="$icon" class="md:h-8 h-6" solid />
        </div>
        <h4 class="text-2xl {{ $textColor }} md:hidden font-medium">{{ number_format($value) }}</h4>
    </div>
    <div class="flex flex-col text-right md:text-start font-semibold h-max">
        <h4 class="text-3xl {{ $textColor }} hidden md:block">{{ number_format($value) }}</h4>
        <p class="md:text-sm text-xs -mt-1 {{ $textColor }} font-normal">{{ $title }}</p>
    </div>
</a>
@endif