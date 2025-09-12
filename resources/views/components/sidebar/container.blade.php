<!-- Mobile navigation backdrop -->
<div x-data
     x-show="mobileNav"
     x-transition:enter="transition-opacity ease-linear duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition-opacity ease-linear duration-300"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     x-on:click="mobileNav = false"
     class="fixed inset-0 z-40 bg-black bg-opacity-25 lg:hidden"
     aria-hidden="true">
</div>

<!-- Sidebar -->
<div x-data
     x-show="mobileNav"
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="-translate-x-full"
     x-transition:enter-end="translate-x-0"
     x-transition:leave="transition ease-in duration-300"
     x-transition:leave-start="translate-x-0"
     x-transition:leave-end="-translate-x-full"
     class="fixed left-0 top-0 z-50 block h-screen w-full overflow-y-auto overflow-x-hidden border-gray-300 bg-white lg:sticky lg:block lg:w-full lg:translate-x-0 lg:border-r-4">
    <x-sidebar.logo />

    <x-sidebar.close-button />

    <x-sidebar.navigation />
</div>
