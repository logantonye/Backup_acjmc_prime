<ul x-data="{ openSection: null }"
    class="flex flex-col gap-1 p-4 font-medium md:p-6">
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

    {{-- 1. OVERVIEW --}}
    <x-sidebar.nav-item route="dashboard"
                        icon="squares-2x2"
                        label="Overview" />

    {{-- 2. MESSAGES --}}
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

    {{-- 3. NOTIFICATIONS --}}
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

    {{-- 4. CHIEF JUDGE --}}
    <li x-data="{ open: false }"
        class="flex flex-col gap-1">
        <button x-on:click="open = !open"
                class="flex w-full items-center justify-between gap-3 border-l-4 border-transparent p-4 text-gray-500 hover:text-blue-950">
            <span class="flex items-center gap-3">
                <x-icon name="building-office-2"
                        class="h-6" />
                Chief Judge
            </span>
            <svg xmlns="http://www.w3.org/2000/svg"
                 class="h-4 w-4 transition-transform"
                 :class="open ? 'rotate-180' : ''"
                 fill="none"
                 viewBox="0 0 24 24"
                 stroke="currentColor">
                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M19 9l-7 7-7-7" />
            </svg>
        </button>
        <ul x-show="open"
            x-transition
           
            class="ml-4 flex flex-col gap-1 border-l border-gray-200 pl-2">
            <x-sidebar.nav-item route="reports"
                                icon="clipboard-document-list"
                                label="Reports"
                                :routeParams="['role' => 'chief-judge']" />
        </ul>
    </li>

    {{-- 5. ATTORNEY GENERAL --}}
    <li x-data="{ open: false }"
        class="flex flex-col gap-1">
        <button x-on:click="open = !open"
                class="flex w-full items-center justify-between gap-3 border-l-4 border-transparent p-4 text-gray-500 hover:text-blue-950">
            <span class="flex items-center gap-3">
                <x-icon name="document-text"
                        class="h-6" />
                Attorney General
            </span>
            <svg xmlns="http://www.w3.org/2000/svg"
                 class="h-4 w-4 transition-transform"
                 :class="open ? 'rotate-180' : ''"
                 fill="none"
                 viewBox="0 0 24 24"
                 stroke="currentColor">
                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M19 9l-7 7-7-7" />
            </svg>
        </button>
        <ul x-show="open"
            x-transition
           
            class="ml-4 flex flex-col gap-1 border-l border-gray-200 pl-2">
            <x-sidebar.nav-item route="reports"
                                icon="clipboard-document-list"
                                label="Reports"
                                :routeParams="['role' => 'attorney-general']" />
        </ul>
    </li>

    {{-- 6. COMMISSIONER OF POLICE --}}
    <li x-data="{ open: false }"
        class="flex flex-col gap-1">
        <button x-on:click="open = !open"
                class="flex w-full items-center justify-between gap-3 border-l-4 border-transparent p-4 text-gray-500 hover:text-blue-950">
            <span class="flex items-center gap-3">
                <x-icon name="shield-exclamation"
                        class="h-6" />
                Commissioner of Police
            </span>
            <svg xmlns="http://www.w3.org/2000/svg"
                 class="h-4 w-4 transition-transform"
                 :class="open ? 'rotate-180' : ''"
                 fill="none"
                 viewBox="0 0 24 24"
                 stroke="currentColor">
                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M19 9l-7 7-7-7" />
            </svg>
        </button>
        <ul x-show="open"
            x-transition
           
            class="ml-4 flex flex-col gap-1 border-l border-gray-200 pl-2">
            <x-sidebar.nav-item route="reports"
                                icon="clipboard-document-list"
                                label="Reports"
                                :routeParams="['role' => 'commissioner']" />
        </ul>
    </li>

    {{-- 7. CHIEF REGISTRAR --}}
    <li x-data="{ open: false }"
        class="flex flex-col gap-1">
        <button x-on:click="open = !open"
                class="flex w-full items-center justify-between gap-3 border-l-4 border-transparent p-4 text-gray-500 hover:text-blue-950">
            <span class="flex items-center gap-3">
                <x-icon name="document-check"
                        class="h-6" />
                Chief Registrar
            </span>
            <svg xmlns="http://www.w3.org/2000/svg"
                 class="h-4 w-4 transition-transform"
                 :class="open ? 'rotate-180' : ''"
                 fill="none"
                 viewBox="0 0 24 24"
                 stroke="currentColor">
                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M19 9l-7 7-7-7" />
            </svg>
        </button>
        <ul x-show="open"
            x-transition
           
            class="ml-4 flex flex-col gap-1 border-l border-gray-200 pl-2">
            <x-sidebar.nav-item route="case-files"
                                icon="folder"
                                label="Forwarded DPP Case Files"
                                :routeParams="['type' => 'forwarded', 'role' => 'chief-registrar']" />
            <x-sidebar.nav-item route="legal-advice"
                                icon="light-bulb"
                                label="Legal Advice"
                                :routeParams="['type' => 'view', 'role' => 'chief-registrar']" />
            <x-sidebar.nav-item route="information-filed"
                                icon="document-text"
                                label="Information Filed"
                                :routeParams="['role' => 'chief-registrar']" />
            <x-sidebar.nav-item route="reports"
                                icon="clipboard-document-list"
                                label="Reports"
                                :routeParams="['role' => 'chief-registrar']" />
        </ul>
    </li>

    {{-- 8. POLICE / TACTICAL TEAMS --}}
    <li x-data="{ open: false }"
        class="flex flex-col gap-1">
        <button x-on:click="open = !open"
                class="flex w-full items-center justify-between gap-3 border-l-4 border-transparent p-4 text-gray-500 hover:text-blue-950">
            <span class="flex items-center gap-3">
                <x-icon name="shield-exclamation"
                        class="h-6" />
                Police / Tactical Teams
            </span>
            <svg xmlns="http://www.w3.org/2000/svg"
                 class="h-4 w-4 transition-transform"
                 :class="open ? 'rotate-180' : ''"
                 fill="none"
                 viewBox="0 0 24 24"
                 stroke="currentColor">
                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M19 9l-7 7-7-7" />
            </svg>
        </button>
        <ul x-show="open"
            x-transition
           
            class="ml-4 flex flex-col gap-1 border-l border-gray-200 pl-2">
            <x-sidebar.nav-item route="complaints"
                                icon="document-text"
                                label="Complaints"
                                :routeParams="['role' => 'police']" />
            <x-sidebar.nav-item route="transferred"
                                icon="arrow-right"
                                label="Transferred Complaints"
                                :routeParams="['role' => 'police']" />
            <x-sidebar.nav-item route="suspects"
                                icon="users"
                                label="Suspects"
                                :routeParams="['role' => 'police']" />
            <x-sidebar.nav-item route="dpp-case-files"
                                icon="folder"
                                label="Forwarded Case Files to DPP"
                                :routeParams="['type' => 'sent', 'role' => 'police']" />
            <x-sidebar.nav-item route="legal-advice"
                                icon="light-bulb"
                                label="Legal Advice"
                                :routeParams="['type' => 'sent', 'role' => 'police']" />
            <x-sidebar.nav-item route="reports"
                                icon="clipboard-document-list"
                                label="Reports"
                                :routeParams="['role' => 'police']" />
        </ul>
    </li>

    {{-- 9. OTHER LAW ENFORCEMENT AGENCIES --}}
    <li x-data="{ open: false }"
        class="flex flex-col gap-1">
        <button x-on:click="open = !open"
                class="flex w-full items-center justify-between gap-3 border-l-4 border-transparent p-4 text-gray-500 hover:text-blue-950">
            <span class="flex items-center gap-3">
                <x-icon name="building-office-2"
                        class="h-6" />
                Other Law Enforcement Agencies
            </span>
            <svg xmlns="http://www.w3.org/2000/svg"
                 class="h-4 w-4 transition-transform"
                 :class="open ? 'rotate-180' : ''"
                 fill="none"
                 viewBox="0 0 24 24"
                 stroke="currentColor">
                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M19 9l-7 7-7-7" />
            </svg>
        </button>
        <ul x-show="open"
            x-transition
           
            class="ml-4 flex flex-col gap-1 border-l border-gray-200 pl-2">
            <x-sidebar.nav-item route="complaints"
                                icon="document-text"
                                label="Complaints"
                                :routeParams="['role' => 'other-agencies']" />
            <x-sidebar.nav-item route="transferred"
                                icon="arrow-right"
                                label="Transferred Complaints"
                                :routeParams="['role' => 'other-agencies']" />
            <x-sidebar.nav-item route="suspects"
                                icon="users"
                                label="Suspects"
                                :routeParams="['role' => 'other-agencies']" />
            <x-sidebar.nav-item route="dpp-case-files"
                                icon="folder"
                                label="Forwarded Case Files to DPP"
                                :routeParams="['type' => 'sent', 'role' => 'other-agencies']" />
            <x-sidebar.nav-item route="legal-advice"
                                icon="light-bulb"
                                label="Legal Advice"
                                :routeParams="['type' => 'sent', 'role' => 'other-agencies']" />
            <x-sidebar.nav-item route="reports"
                                icon="clipboard-document-list"
                                label="Reports"
                                :routeParams="['role' => 'other-agencies']" />
        </ul>
    </li>

    {{-- 10. HIGH COURT --}}
    <li x-data="{ open: false }"
        class="flex flex-col gap-1">
        <button x-on:click="open = !open"
                class="flex w-full items-center justify-between gap-3 border-l-4 border-transparent p-4 text-gray-500 hover:text-blue-950">
            <span class="flex items-center gap-3">
                <x-icon name="building-office-2"
                        class="h-6" />
                High Court
            </span>
            <svg xmlns="http://www.w3.org/2000/svg"
                 class="h-4 w-4 transition-transform"
                 :class="open ? 'rotate-180' : ''"
                 fill="none"
                 viewBox="0 0 24 24"
                 stroke="currentColor">
                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M19 9l-7 7-7-7" />
            </svg>
        </button>
        <ul x-show="open"
            x-transition
           
            class="ml-4 flex flex-col gap-1 border-l border-gray-200 pl-2">
            <x-sidebar.nav-item route="cases.court"
                                icon="clipboard-document-list"
                                label="Criminal Cases"
                                :routeParams="['role' => 'high-court']" />
            <x-sidebar.nav-item route="returns"
                                icon="document"
                                label="Returns"
                                :routeParams="['role' => 'high-court']" />
            <x-sidebar.nav-item route="convicts"
                                icon="shield-exclamation"
                                label="Convicts"
                                :routeParams="['role' => 'high-court']" />
            <x-sidebar.nav-item route="reports"
                                icon="clipboard-document-list"
                                label="Reports"
                                :routeParams="['role' => 'high-court']" />
        </ul>
    </li>

    {{-- 11. FAMILY COURT (HIGH COURT DIVISION) --}}
    <li x-data="{ open: false }"
        class="flex flex-col gap-1">
        <button x-on:click="open = !open"
                class="flex w-full items-center justify-between gap-3 border-l-4 border-transparent p-4 text-gray-500 hover:text-blue-950">
            <span class="flex items-center gap-3">
                <x-icon name="building-office-2"
                        class="h-6" />
                Family Court (High Court Division)
            </span>
            <svg xmlns="http://www.w3.org/2000/svg"
                 class="h-4 w-4 transition-transform"
                 :class="open ? 'rotate-180' : ''"
                 fill="none"
                 viewBox="0 0 24 24"
                 stroke="currentColor">
                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M19 9l-7 7-7-7" />
            </svg>
        </button>
        <ul x-show="open"
            x-transition
           
            class="ml-4 flex flex-col gap-1 border-l border-gray-200 pl-2">
            <x-sidebar.nav-item route="cases.court"
                                icon="clipboard-document-list"
                                label="Criminal Cases"
                                :routeParams="['role' => 'high-court-division']" />
            <x-sidebar.nav-item route="returns"
                                icon="document"
                                label="Returns"
                                :routeParams="['role' => 'high-court-division']" />
            <x-sidebar.nav-item route="convicts"
                                icon="shield-exclamation"
                                label="Convicts"
                                :routeParams="['role' => 'high-court-division']" />
            <x-sidebar.nav-item route="reports"
                                icon="clipboard-document-list"
                                label="Reports"
                                :routeParams="['role' => 'high-court-division']" />
        </ul>
    </li>

    {{-- 12. MAGISTRATES' COURTS --}}
    <li x-data="{ open: false }"
        class="flex flex-col gap-1">
        <button x-on:click="open = !open"
                class="flex w-full items-center justify-between gap-3 border-l-4 border-transparent p-4 text-gray-500 hover:text-blue-950">
            <span class="flex items-center gap-3">
                <x-icon name="building-office-2"
                        class="h-6" />
                Magistrates' Courts
            </span>
            <svg xmlns="http://www.w3.org/2000/svg"
                 class="h-4 w-4 transition-transform"
                 :class="open ? 'rotate-180' : ''"
                 fill="none"
                 viewBox="0 0 24 24"
                 stroke="currentColor">
                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M19 9l-7 7-7-7" />
            </svg>
        </button>
        <ul x-show="open"
            x-transition
           
            class="ml-4 flex flex-col gap-1 border-l border-gray-200 pl-2">
            <x-sidebar.nav-item route="cases"
                                icon="clipboard-document-list"
                                label="Criminal Cases / Applications"
                                :routeParams="['role' => 'magistrate-court']" />
            <x-sidebar.nav-item route="returns"
                                icon="document"
                                label="Returns"
                                :routeParams="['role' => 'magistrate-court']" />
            <x-sidebar.nav-item route="case-files"
                                icon="folder"
                                label="Forwarded Case Files to DPP"
                                :routeParams="['type' => 'forwarded', 'role' => 'magistrate-court']" />
            <x-sidebar.nav-item route="legal-advice"
                                icon="light-bulb"
                                label="Legal Advice"
                                :routeParams="['type' => 'forwarded', 'role' => 'magistrate-court']" />
            <x-sidebar.nav-item route="convicts"
                                icon="shield-exclamation"
                                label="Convicts"
                                :routeParams="['role' => 'magistrate-court']" />
            <x-sidebar.nav-item route="reports"
                                icon="clipboard-document-list"
                                label="Reports"
                                :routeParams="['role' => 'magistrate-court']" />
        </ul>
    </li>

    {{-- 13. CENTRAL CRIMINAL RECORD REGISTRY --}}
    <li x-data="{ open: false }"
        class="flex flex-col gap-1">
        <button x-on:click="open = !open"
                class="flex w-full items-center justify-between gap-3 border-l-4 border-transparent p-4 text-gray-500 hover:text-blue-950">
            <span class="flex items-center gap-3">
                <x-icon name="archive-box"
                        class="h-6" />
                Central Criminal Record Registry
            </span>
            <svg xmlns="http://www.w3.org/2000/svg"
                 class="h-4 w-4 transition-transform"
                 :class="open ? 'rotate-180' : ''"
                 fill="none"
                 viewBox="0 0 24 24"
                 stroke="currentColor">
                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M19 9l-7 7-7-7" />
            </svg>
        </button>
        <ul x-show="open"
            x-transition
           
            class="ml-4 flex flex-col gap-1 border-l border-gray-200 pl-2">
            <x-sidebar.nav-item route="convicts"
                                icon="shield-exclamation"
                                label="Convictions"
                                :routeParams="['role' => 'ccrr']" />
            <x-sidebar.nav-item route="reports"
                                icon="clipboard-document-list"
                                label="Reports"
                                :routeParams="['role' => 'ccrr']" />
        </ul>
    </li>

    {{-- 14. FAMILY COURT (MAGISTRATE COURT DIVISION) --}}
    <li x-data="{ open: false }"
        class="flex flex-col gap-1">
        <button x-on:click="open = !open"
                class="flex w-full items-center justify-between gap-3 border-l-4 border-transparent p-4 text-gray-500 hover:text-blue-950">
            <span class="flex items-center gap-3">
                <x-icon name="building-office-2"
                        class="h-6" />
                Family Court (Magistrate Court Division)
            </span>
            <svg xmlns="http://www.w3.org/2000/svg"
                 class="h-4 w-4 transition-transform"
                 :class="open ? 'rotate-180' : ''"
                 fill="none"
                 viewBox="0 0 24 24"
                 stroke="currentColor">
                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M19 9l-7 7-7-7" />
            </svg>
        </button>
        <ul x-show="open"
            x-transition
           
            class="ml-4 flex flex-col gap-1 border-l border-gray-200 pl-2">
            <x-sidebar.nav-item route="cases"
                                icon="clipboard-document-list"
                                label="Criminal Cases / Applications"
                                :routeParams="['role' => 'magistrate-court-division']" />
            <x-sidebar.nav-item route="returns"
                                icon="document"
                                label="Returns"
                                :routeParams="['role' => 'magistrate-court-division']" />
            <x-sidebar.nav-item route="case-files"
                                icon="folder"
                                label="Forwarded Case Files to DPP"
                                :routeParams="['type' => 'forwarded', 'role' => 'magistrate-court-division']" />
            <x-sidebar.nav-item route="legal-advice"
                                icon="light-bulb"
                                label="Legal Advice"
                                :routeParams="['type' => 'forwarded', 'role' => 'magistrate-court-division']" />
            <x-sidebar.nav-item route="convicts"
                                icon="shield-exclamation"
                                label="Convicts"
                                :routeParams="['role' => 'magistrate-court-division']" />
            <x-sidebar.nav-item route="reports"
                                icon="clipboard-document-list"
                                label="Reports"
                                :routeParams="['role' => 'magistrate-court-division']" />
        </ul>
    </li>

    {{-- 15. DPP --}}
    <li x-data="{ open: false }"
        class="flex flex-col gap-1">
        <button x-on:click="open = !open"
                class="flex w-full items-center justify-between gap-3 border-l-4 border-transparent p-4 text-gray-500 hover:text-blue-950">
            <span class="flex items-center gap-3">
                <x-icon name="folder"
                        class="h-6" />
                DPP
            </span>
            <svg xmlns="http://www.w3.org/2000/svg"
                 class="h-4 w-4 transition-transform"
                 :class="open ? 'rotate-180' : ''"
                 fill="none"
                 viewBox="0 0 24 24"
                 stroke="currentColor">
                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M19 9l-7 7-7-7" />
            </svg>
        </button>
        <ul x-show="open"
            x-transition
           
            class="ml-4 flex flex-col gap-1 border-l border-gray-200 pl-2">
            <x-sidebar.nav-item route="case-files"
                                icon="folder"
                                label="Received Remand Application Case Files"
                                :routeParams="['type' => 'received', 'role' => 'dpp']" />
            <x-sidebar.nav-item route="old-cases"
                                icon="light-bulb"
                                label="Received Old DPP Case Files"
                                :routeParams="['role' => 'dpp']" />
            <x-sidebar.nav-item route="dpp-legal-advice"
                                icon="light-bulb"
                                label="Legal Advice"
                                :routeParams="['type' => 'received', 'role' => 'dpp']" />
            <x-sidebar.nav-item route="dpp-information-filed"
                                icon="document-text"
                                label="Information Filed"
                                :routeParams="['role' => 'dpp']" />
            <x-sidebar.nav-item route="case-files"
                                icon="folder"
                                label="Returned Case Files"
                                :routeParams="['type' => 'view', 'role' => 'dpp']" />
            <x-sidebar.nav-item route="reports"
                                icon="clipboard-document-list"
                                label="Reports"
                                :routeParams="['role' => 'dpp']" />
        </ul>
    </li>

    {{-- 16. CUSTODIAL --}}
    <li x-data="{ open: false }"
        class="flex flex-col gap-1">
        <button x-on:click="open = !open"
                class="flex w-full items-center justify-between gap-3 border-l-4 border-transparent p-4 text-gray-500 hover:text-blue-950">
            <span class="flex items-center gap-3">
                <x-icon name="lock-closed"
                        class="h-6" />
                Custodial
            </span>
            <svg xmlns="http://www.w3.org/2000/svg"
                 class="h-4 w-4 transition-transform"
                 :class="open ? 'rotate-180' : ''"
                 fill="none"
                 viewBox="0 0 24 24"
                 stroke="currentColor">
                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M19 9l-7 7-7-7" />
            </svg>
        </button>
        <ul x-show="open"
            x-transition
           
            class="ml-4 flex flex-col gap-1 border-l border-gray-200 pl-2">
            <x-sidebar.nav-item route="inmates"
                                icon="users"
                                label="Inmates"
                                :routeParams="['role' => 'custodial']" />
            <x-sidebar.nav-item route="returns"
                                icon="document"
                                label="Returns"
                                :routeParams="['role' => 'custodial']" />
            <x-sidebar.nav-item route="reports"
                                icon="clipboard-document-list"
                                label="Reports"
                                :routeParams="['role' => 'custodial']" />
        </ul>
    </li>

    {{-- 17. NON-CUSTODIAL --}}
    <li x-data="{ open: false }"
        class="flex flex-col gap-1">
        <button x-on:click="open = !open"
                class="flex w-full items-center justify-between gap-3 border-l-4 border-transparent p-4 text-gray-500 hover:text-blue-950">
            <span class="flex items-center gap-3">
                <x-icon name="users"
                        class="h-6" />
                Non-Custodial
            </span>
            <svg xmlns="http://www.w3.org/2000/svg"
                 class="h-4 w-4 transition-transform"
                 :class="open ? 'rotate-180' : ''"
                 fill="none"
                 viewBox="0 0 24 24"
                 stroke="currentColor">
                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M19 9l-7 7-7-7" />
            </svg>
        </button>
        <ul x-show="open"
            x-transition
           
            class="ml-4 flex flex-col gap-1 border-l border-gray-200 pl-2">
            <x-sidebar.nav-item route="non-custodial-convicts"
                                icon="users"
                                label="Convicts"
                                :routeParams="['role' => 'non-custodial']" />
            <x-sidebar.nav-item route="reports"
                                icon="clipboard-document-list"
                                label="Reports"
                                :routeParams="['role' => 'non-custodial']" />
        </ul>
    </li>

    {{-- 18. MAGISTRATE POPD --}}
    <li x-data="{ open: false }"
        class="flex flex-col gap-1">
        <button x-on:click="open = !open"
                class="flex w-full items-center justify-between gap-3 border-l-4 border-transparent p-4 text-gray-500 hover:text-blue-950">
            <span class="flex items-center gap-3">
                <x-icon name="clipboard-document-list"
                        class="h-6" />
                Magistrate POPD
            </span>
            <svg xmlns="http://www.w3.org/2000/svg"
                 class="h-4 w-4 transition-transform"
                 :class="open ? 'rotate-180' : ''"
                 fill="none"
                 viewBox="0 0 24 24"
                 stroke="currentColor">
                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M19 9l-7 7-7-7" />
            </svg>
        </button>
        <ul x-show="open"
            x-transition
           
            class="ml-4 flex flex-col gap-1 border-l border-gray-200 pl-2">
            <x-sidebar.nav-item route="pod-reports"
                                icon="clipboard-document-list"
                                label="Reports"
                                :routeParams="['role' => 'pod']" />
        </ul>
    </li>

    {{-- 19. HISTORY --}}
    <x-sidebar.nav-item route="history"
                        icon="clock"
                        label="History" />

    {{-- 20. INSTITUTIONS --}}
    <x-sidebar.nav-item route="divisions"
                        icon="building-office-2"
                        label="Institutions" />

    {{-- 21. USER MANAGEMENT --}}
    <x-sidebar.nav-item route="users"
                        icon="users"
                        label="User Management" />

    {{-- 22. CONTACT MESSAGE --}}
    <x-sidebar.nav-item route="contacts.manage"
                        icon="chat-bubble-left-right"
                        label="Contact Messages" />

    {{-- 23. INCIDENT REPORTS --}}
    <x-sidebar.nav-item route="incidents.manage"
                        icon="exclamation-triangle"
                        label="Incident Reports" />

    {{-- 24. BLOG MANAGEMENT --}}
    <x-sidebar.nav-item route="app.blog.posts"
                        icon="newspaper"
                        label="Blog Management" />
</ul>
