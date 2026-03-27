@props([
    'text' => '',
    'limit' => 200,
    'class' => 'text-base text-gray-600',
])

@php
    $truncated = strlen($text) > $limit;
    $shortText = $truncated ? substr($text, 0, $limit) . '...' : $text;
@endphp

<div x-data="{ expanded: false }"
     {{ $attributes->merge(['class' => $class]) }}>
    @if ($truncated)
        <div x-show="!expanded">
            <span class="whitespace-pre-wrap break-words">{!! $shortText !!}</span>
            <button type="button"
                    x-on:click="expanded = true"
                    class="ml-2 rounded text-sm font-medium text-blue-600 underline hover:text-blue-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50">
                Read more
            </button>
        </div>

        <div x-show="expanded"
             x-cloak>
            <span class="whitespace-pre-wrap break-words">{!! $text !!}</span>
            <button type="button"
                    x-on:click="expanded = false"
                    class="ml-2 rounded text-sm font-medium text-blue-600 underline hover:text-blue-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50">
                Read less
            </button>
        </div>
    @else
        <span class="whitespace-pre-wrap break-words">{!! $text !!}</span>
    @endif
</div>
