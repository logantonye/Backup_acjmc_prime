<ul class="md:p-6 p-4 flex flex-col gap-2 font-medium">
    @if (auth()->user()->can('view stats'))
    <x-sidebar.nav-item route="dashboard" icon="squares-2x2" label="Overview" />
    @endif

    <x-sidebar.nav-item route="messages" icon="chat-bubble-left-ellipsis" label="Messages" />

    <x-sidebar.nav-item icon="bell" label="Notifications" clickHandler="$dispatch('show-notification')" />

    {{--
    <x-sidebar.nav-item route="search" icon="magnifying-glass" label="Search" /> --}}

    @if (auth()->user()->can('view complaints'))
    <x-sidebar.nav-item route="complaints" icon="document-text" label="Complaints" />
    @endif

    @if (auth()->user()->can('view transferred complaints'))
    <x-sidebar.nav-item route="transferred" icon="arrow-right" label="Transferred Complaints" />
    @endif

    @if (auth()->user()->can('view suspects'))
    <x-sidebar.nav-item route="suspects" icon="users" label="Suspects" />
    @endif

    @if (auth()->user()->can('create report') || auth()->user()->can('view reports'))
    <x-sidebar.nav-item route="reports" icon="clipboard-document-list" label="Reports" />
    @endif

    @if (auth()->user()->can('view history'))
    <x-sidebar.nav-item route="history" icon="clock" label="History" />
    @endif

    @if (auth()->user()->can('view divisions'))
    <x-sidebar.nav-item route="divisions" icon="building-office-2" label="Divisions" />
    @endif
</ul>