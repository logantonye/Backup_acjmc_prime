<ul x-data
    class="flex flex-col gap-2 p-4 font-medium md:p-6">
    <!-- Go Back Button -->
    <li class="mb-2">
        <button onclick="window.history.back()"
                class="flex w-full items-center gap-3 rounded-lg border-l-4 border-transparent p-4 text-gray-500 transition-colors hover:bg-gray-100 hover:text-blue-950">
            <svg xmlns="http://www.w3.org/2000/svg"
                 fill="none"
                 viewBox="0 0 24 24"
                 stroke-width="1.5"
                 stroke="currentColor"
                 class="h-6 w-6">
                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
            </svg>
            Go Back
        </button>
    </li>

    @if (auth()->user()->can('view stats') && auth()->user()->roles->first()->name != 'pod')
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
                            label="Magistrate Court Cases"
                            route="cases" />
    @endif


    @if (auth()->user()->can('view court cases'))
        <x-sidebar.nav-item icon="clipboard-document-list"
                            label="High Court Cases"
                            route="cases.court" />
    @endif

<<<<<<< HEAD
    @if ((auth()->user()->can('view returns') || auth()->user()->can('create return')) && auth()->user()->roles->first()->name !== 'chief-registrar')
=======
    @if (auth()->user()->can('view returns') || auth()->user()->can('create return'))
>>>>>>> main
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

    {{-- @if (auth()->user()->can('view parties'))
        <x-sidebar.nav-item icon="users"
                            label="Parties / Suspects"
                            route="parties" />
    @endif --}}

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

    @if (auth()->user()->can('generate reports'))
        <x-sidebar.nav-item route="admin.reports.generate"
                            icon="document-chart-bar"
                            label="Generate Reports" />
    @endif

    @if (auth()->user()->can('create pod report') || auth()->user()->can('view pod reports'))
        <x-sidebar.nav-item route="pod-reports"
                            icon="clipboard-document-list"
                            label="Magistrate POD Inspection" />
    @endif

    @if (auth()->user()->can('create old case file') || auth()->user()->can('view old case files'))
        <x-sidebar.nav-item icon="light-bulb"
                            label="Received Old DPP Case Files"
                            route="old-cases" />
    @endif

    {{-- @can('create non custodial report')
        <x-sidebar.nav-item icon="clipboard-document-list"
                            label="Pre-Sentence Supervision Intake"
                            route="non-custodial-reports.pre-sentence-supervision-intake-form.list" />

        <x-sidebar.nav-item icon="clipboard-document-list"
                            label="Pre-Sentence Fast Delivery"
                            route="non-custodial-reports.pre-sentence-fast-delivery-form.list" />

        <x-sidebar.nav-item icon="clipboard-document-list"
                            label="Non-Custodial Progress Report"
                            route="non-custodial-reports.non-custodial-sentence-progress-report.list" />

        <x-sidebar.nav-item icon="clipboard-document-list"
                            label="Non-Custodial Breach Form"
                            route="non-custodial-reports.non-custodial-sentence-breach-form.list" />

        <x-sidebar.nav-item icon="clipboard-document-list"
                            label="Non-Custodial Completion Form"
                            route="non-custodial-reports.non-custodial-sentence-completion-form.list" />

        <x-sidebar.nav-item icon="clipboard-document-list"
                            label="Community Service Assessment"
                            route="non-custodial-reports.same-day-community-service-assessment-form.list" />

        <x-sidebar.nav-item icon="clipboard-document-list"
                            label="Consent Form"
                            route="non-custodial-reports.consent-form.list" />

        <x-sidebar.nav-item icon="clipboard-document-list"
                            label="Case Management Plan"
                            route="non-custodial-reports.case-management-plan.list" />

        <x-sidebar.nav-item icon="clipboard-document-list"
                            label="Non-Custodial Service Record"
                            route="non-custodial-reports.non-custodial-service-record.list" />

        <x-sidebar.nav-item icon="clipboard-document-list"
                            label="Warning Letter"
                            route="non-custodial-reports.warning-letter.list" />

        <x-sidebar.nav-item icon="clipboard-document-list"
                            label="Final Warning Breach Proceeding"
                            route="non-custodial-reports.final-warning-of-breach-proceeding.list" />

        <x-sidebar.nav-item icon="clipboard-document-list"
                            label="Restoration Intervention Screening"
                            route="non-custodial-reports.restoration-intervention-screening-form.list" />

        <x-sidebar.nav-item icon="clipboard-document-list"
                            label="Failure to Observe Condition"
                            route="non-custodial-reports.failure-to-observe-condition-form.list" />
    @endcan --}}
    @php
        $role = auth()->user()->roles->first()->name;
    @endphp

    @if (auth()->user()->can('send dpp case file'))
        <x-sidebar.nav-item icon="folder"
                            label="DPP Case Files"
                            route="dpp-case-files"
                            routeParams='sent' />
    @endif

    @if (auth()->user()->can('receive dpp case file'))
        <x-sidebar.nav-item icon="folder"
                            label="Police Case File"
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
                            label="Received Remand Application Case Files"
                            route="case-files"
                            routeParams='received' />
    @endif

    @if (auth()->user()->can('view case file') && $role != 'chief-registrar')
        <x-sidebar.nav-item icon="folder"
                            label="Received DPP Case Files"
                            route="case-files"
                            routeParams='view' />
    @endif

<<<<<<< HEAD
@if (auth()->user()->can('send legal advice') && !auth()->user()->can('receive dpp legal advice'))
            <li class="flex flex-col gap-2">
                <div class="flex flex-row space-x-2">
                    <a class="{{ request()->routeIs('legal-advice') ? 'text-blue-950 border-blue-950' : '' }} relative flex items-center gap-3 border-l-4 border-transparent p-4 text-gray-500"
                       wire:navigate
                       href="{{ route('legal-advice', ['type' => 'sent']) }}">
                        <x-icon name="light-bulb"
                                class="h-6" />
                        Legal Advice
                    </a>
                    <livewire:components.legal-advice-badge />
                </div>
            </li>
            @endif

            @if (auth()->user()->can('view legal advice') && $role != 'chief-registrar' && !auth()->user()->can('receive dpp legal advice'))
                <x-sidebar.nav-item icon="light-bulb"
                                    label="Legal Advice"
                                    route="legal-advice"
                                    routeParams='view' />
            @endif
=======
    @if (auth()->user()->can('send legal advice'))
        <li class="flex flex-col gap-2">
            <div class="flex flex-row space-x-2">
                <a class="{{ request()->routeIs('legal-advice') ? 'text-blue-950 border-blue-950' : '' }} relative flex items-center gap-3 border-l-4 border-transparent p-4 text-gray-500"
                   wire:navigate
                   href="{{ route('legal-advice', ['type' => 'sent']) }}">
                    <x-icon name="light-bulb"
                            class="h-6" />
                    Legal Advice
                </a>
                <livewire:components.legal-advice-badge />
            </div>
        </li>
    @endif

    @if (auth()->user()->can('view legal advice') && $role != 'chief-registrar')
        <x-sidebar.nav-item icon="light-bulb"
                            label="Legal Advice"
                            route="legal-advice"
                            routeParams='view' />
    @endif
>>>>>>> main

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
        @php
            $label = match (auth()->user()->roles->first()->name) {
<<<<<<< HEAD
                'chief-judge' => 'All Court',
=======
>>>>>>> main
                'chief-registrar' => 'Courts/Magisterial Districts',
                'attorney-general' => 'Departments',
                'commissioner' => 'Divisions / Teams',
                default => 'Divisions / Department',
            };
        @endphp
        <x-sidebar.nav-item route="divisions"
                            icon="building-office-2"
                            label="{{ $label }}" />
    @endif

    @if (auth()->user()->can('receive case file') || auth()->user()->can('view case file'))
<<<<<<< HEAD
        <x-sidebar.nav-item :route="in_array($role, ['police', 'tactical-division']) ? 'dpp-information-filed' : 'information-filed'"
=======
        <x-sidebar.nav-item route="information-filed"
>>>>>>> main
                            icon="document-text"
                            label="Information Filed" />
    @endif

    @if (auth()->user()->can('manage users'))
        <x-sidebar.nav-item route="users"
                            icon="users"
                            label="User Management" />
    @endif

    @if (auth()->user()->can('manage contacts'))
        <x-sidebar.nav-item route="contacts.manage"
                            icon="chat-bubble-left-right"
                            label="Contact Messages" />
    @endif

    @if (auth()->user()->can('manage incidents'))
        <x-sidebar.nav-item route="incidents.manage"
                            icon="exclamation-triangle"
                            label="Incident Reports" />
    @endif

    @if (auth()->user()->can('manage blog'))
        <x-sidebar.nav-item route="app.blog.posts"
                            icon="newspaper"
                            label="Blog Management" />
    @endif
</ul>
