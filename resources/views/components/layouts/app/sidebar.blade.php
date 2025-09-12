<x-sidebar.container />

<div class="flex flex-col overflow-x-hidden bg-gray-50 lg:col-span-4 lg:h-screen lg:overflow-y-auto">
    <x-app-header :title="$title ?? null" />

    @if (auth()->user()->can('transfer complaints'))
        <livewire:app.complaints.transfer />
    @endif

    <livewire:app.notifications />

    {{ $slot }}

    <x-app-modals />
</div>
