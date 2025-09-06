@props([
'isOpen' => false
])

<div
    class="lg:border-r-4 border-gray-300 fixed lg:sticky w-full top-0 h-screen overflow-y-auto overflow-x-hidden bg-white block z-50 transition-all -left-full">
    <x-sidebar.logo />

    <x-sidebar.close-button />

    <x-sidebar.navigation />
</div>