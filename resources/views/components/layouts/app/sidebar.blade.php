<x-sidebar.container />

<div class="lg:col-span-4 lg:h-screen lg:overflow-y-auto overflow-x-hidden bg-gray-50 flex flex-col">
    <x-app-header :title="$title ?? null" />

    @if (auth()->user()->can('transfer complaints'))
    <livewire:app.complaints.transfer />
    @endif

    <livewire:app.notifications />

    {{ $slot }}

    <x-app-modals />
</div>