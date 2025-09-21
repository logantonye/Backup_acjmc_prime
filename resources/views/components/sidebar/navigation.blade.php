<ul x-data
    class="flex flex-col gap-2 p-4 font-medium md:p-6">
    @if (auth()->user()->can('view stats'))
        <x-sidebar.nav-item route="dashboard"
                            icon="squares-2x2"
                            label="Overview" />
    @endif

    @if (auth()->user()->can('message'))
        <li class="flex flex-col gap-2">
            <div class="flex flex-row space-x-2">
                <a class="{{ request()->routeIs('messages') ? 'text-blue-950 border-blue-950' : '' }} relative flex items-center gap-3 border-l-4 border-transparent p-4 text-gray-500"
                   wire:navigate
                   href="{{ route('messages') }}">
                    <x-icon name="chat-bubble-left-ellipsis"
                            class="h-6" />
                    Messages
                </a>
                <livewire:components.message-badge />
            </div>
        </li>
    @endif

    <li class="flex flex-col gap-2">
        <div class="flex flex-row space-x-2">
            <span x-on:click="$dispatch('show-notification')"
                  class="relative flex cursor-pointer items-center gap-3 border-l-4 border-transparent p-4 text-gray-500">
                <x-icon name="bell"
                        class="h-6" />
                Notifications
            </span>
            <livewire:components.notification-badge />
        </div>
    </li>

    @if (auth()->user()->can('view complaints'))
        <x-sidebar.nav-item route="complaints"
                            icon="document-text"
                            label="Complaints" />
    @endif

    @if (auth()->user()->can('view cases'))
        <x-sidebar.nav-item icon="clipboard-document-list"
                            label="Cases"
                            route="cases" />
    @endif


    @if (auth()->user()->can('view court cases'))
        <x-sidebar.nav-item icon="clipboard-document-list"
                            label="Court Cases"
                            route="cases.court" />
    @endif

    @if (auth()->user()->can('view returns') || auth()->user()->can('create return'))
        <x-sidebar.nav-item icon="document"
                            label="Returns"
                            route="returns" />
    @endif

    @if (auth()->user()->can('view transferred complaints'))
        <x-sidebar.nav-item route="transferred"
                            icon="arrow-right"
                            label="Transferred Complaints" />
    @endif

    @if (auth()->user()->can('view convicts'))
        <x-sidebar.nav-item icon="shield-exclamation"
                            label="Record of Convicts"
                            route="convicts" />
    @endif

    @if (auth()->user()->can('view non custodial convicts'))
        <x-sidebar.nav-item icon="users"
                            label="Convicts"
                            route="non-custodial-convicts" />
    @endif

    @if (auth()->user()->can('view inmates'))
        <x-sidebar.nav-item icon="users"
                            label="Inmates"
                            route="inmates" />
    @endif

    @if (auth()->user()->can('view parties'))
        <x-sidebar.nav-item icon="users"
                            label="Parties"
                            route="parties" />
    @endif

    @if (auth()->user()->can('view suspects'))
        <x-sidebar.nav-item route="suspects"
                            icon="users"
                            label="Suspects" />
    @endif

    @if (auth()->user()->can('create report') || auth()->user()->can('view reports'))
        <x-sidebar.nav-item route="reports"
                            icon="clipboard-document-list"
                            label="Reports" />
    @endif

    @if (auth()->user()->can('create pod report') || auth()->user()->can('view pod reports'))
        <x-sidebar.nav-item route="pod-reports"
                            icon="clipboard-document-list"
                            label="Reports" />
    @endif

    @if (auth()->user()->can('create old case file') || auth()->user()->can('view old case files'))
        <x-sidebar.nav-item icon="light-bulb"
                            label="Old DPP Cases"
                            route="old-cases" />
    @endif

    @can('create non custodial report')
        {{-- Navigation for non custodial reports here --}}
    @endcan

    @if (auth()->user()->can('send dpp case file'))
        <x-sidebar.nav-item icon="folder"
                            label="Forward Case File"
                            route="dpp-case-files"
                            routeParams='sent' />
    @endif

    @if (auth()->user()->can('receive dpp case file'))
        <x-sidebar.nav-item icon="folder"
                            label="Received Case File"
                            route="dpp-case-files"
                            routeParams='received' />
    @endif

    @if (auth()->user()->can('send case file'))
        <x-sidebar.nav-item icon="folder"
                            label="Sent DPP Case Files"
                            route="case-files"
                            routeParams='sent' />
    @endif

    @if (auth()->user()->can('forward case file'))
        <x-sidebar.nav-item icon="folder"
                            label="Forwarded DPP Case Files"
                            route="case-files"
                            routeParams='forwarded' />
    @endif

    @if (auth()->user()->can('receive case file'))
        <x-sidebar.nav-item icon="folder"
                            label="Received DPP Case Files"
                            route="case-files"
                            routeParams='received' />
    @endif

    @if (auth()->user()->can('view case file'))
        <x-sidebar.nav-item icon="folder"
                            label="Received DPP Case Files"
                            route="case-files"
                            routeParams='view' />
    @endif

    @if (auth()->user()->can('send legal advice'))
        <x-sidebar.nav-item icon="light-bulb"
                            label="Legal Advice"
                            route="legal-advice"
                            routeParams='sent' />
    @endif

    @if (auth()->user()->can('view legal advice'))
        <x-sidebar.nav-item icon="light-bulb"
                            label="Legal Advice"
                            route="legal-advice"
                            routeParams='view' />
    @endif

    @if (auth()->user()->can('forward legal advice'))
        <x-sidebar.nav-item icon="light-bulb"
                            label="Legal Advice"
                            route="legal-advice"
                            routeParams='forwarded' />
    @endif

    @if (auth()->user()->can('receive legal advice'))
        <x-sidebar.nav-item icon="light-bulb"
                            label="Legal Advice"
                            route="legal-advice"
                            routeParams='received' />
    @endif

    @if (auth()->user()->can('receive dpp legal advice'))
        <x-sidebar.nav-item icon="light-bulb"
                            label="Legal Advice"
                            route="dpp-legal-advice"
                            routeParams='received' />
    @endif

    @if (auth()->user()->can('view history'))
        <x-sidebar.nav-item route="history"
                            icon="clock"
                            label="History" />
    @endif

    @if (auth()->user()->can('view divisions'))
        <x-sidebar.nav-item route="divisions"
                            icon="building-office-2"
                            label="Divisions / Departments" />
    @endif

    @if (auth()->user()->can('receive case file') || auth()->user()->can('view case file'))
        <x-sidebar.nav-item route="information-filed"
                            icon="document-text"
                            label="Information Filed" />
    @endif

    @if (auth()->user()->can('manage users'))
        <x-sidebar.nav-item route="users"
                            icon="users"
                            label="User Management" />
    @endif
</ul>
