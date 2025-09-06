@props([
'clickHandler' => null
])

<div class="absolute h-full p-4 pt-6 bg-blue-950 top-0 right-0 text-white lg:hidden">
    @if($clickHandler)
    <button x-on:click="{{ $clickHandler }}">
        <x-icon name="chevron-double-left" class="h-6" />
    </button>
    @else
    <x-icon name="chevron-double-left" class="h-6" />
    @endif
</div>