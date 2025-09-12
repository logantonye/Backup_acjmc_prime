@props([
    'route' => null,
    'icon' => null,
    'label' => '',
    'isActive' => false,
    'href' => null,
    'wireNavigate' => true,
    'clickHandler' => null,
    'batch' => null,
    'routeParams' => null,
])

@php
    $url = $href ?? ($route ? route($route, $routeParams) : '#');
    $isCurrentRoute = $route ? request()->routeIs($route) : $isActive;
    $baseClasses = 'p-4 border-l-4 flex items-center gap-3 relative';
    $activeClasses = 'text-blue-950 border-blue-950';
    $inactiveClasses = 'text-gray-500 border-transparent';
    $classes = $baseClasses . ' ' . ($isCurrentRoute ? $activeClasses : $inactiveClasses);
@endphp

@if ($clickHandler)
    <span x-on:click="{{ $clickHandler }}"
          class="{{ $classes }} cursor-pointer"
          {{ $attributes }}>
        @if ($icon)
            <x-icon name="{{ $icon }}"
                    class="h-6" />
        @endif
        {{ $label }}
    </span>
@else
    <a class="{{ $classes }}"
       @if ($wireNavigate) wire:navigate @endif
       href="{{ $url }}"
       {{ $attributes }}>
        @if ($icon)
            <x-icon name="{{ $icon }}"
                    class="h-6" />
        @endif
        {{ $label }}
    </a>
@endif
@if ($batch)
    <x-mini-badge negative
                  label="{{ $batch }}" />
@endif
