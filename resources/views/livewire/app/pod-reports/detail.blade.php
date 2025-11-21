<div x-data="{ selectedTab: 'general' }"
     class="flex h-full flex-col gap-4 p-4 md:gap-6 md:p-6">
    <div class="flex flex-col gap-6 divide-y-2 divide-gray-300 pb-6 print:min-h-screen print:grid-cols-1 print:gap-0">
        <div class="bg-white p-4 shadow">
            <div class="flex items-center gap-4">
                <div class="flex items-center gap-4 overflow-x-auto">
                    <h4 x-on:click="selectedTab = 'general'"
                        :class="selectedTab == 'general' ? 'text-blue-950' : 'text-gray-400'"
                        class="cursor-pointer whitespace-nowrap">
                        General Details</h4>
                    <span class="text-gray-400">|</span>
                    <h4 x-on:click="selectedTab = 'statistics'"
                        :class="selectedTab == 'statistics' ? 'text-blue-950' : 'text-gray-400'"
                        class="cursor-pointer whitespace-nowrap">
                        Statistics</h4>
                    {{-- <span class="text-gray-400">|</span>
                    <h4 x-on:click="selectedTab = 'directives'"
                        :class="selectedTab == 'directives' ? 'text-blue-950' : 'text-gray-400'"
                        class="cursor-pointer whitespace-nowrap">
                        Directives & Orders</h4> --}}
                    <span class="text-gray-400">|</span>
                    <h4 x-on:click="selectedTab = 'inspection'"
                        :class="selectedTab == 'inspection' ? 'text-blue-950' : 'text-gray-400'"
                        class="cursor-pointer whitespace-nowrap">
                        Officers Remark</h4>
                </div>
                {{-- <button onclick="window.print()"
                        class="hidden-print ml-auto mt-auto flex h-max items-center gap-3 rounded-full bg-blue-950 p-2 font-semibold text-white md:py-3 md:pl-4 md:pr-8">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         viewBox="0 0 24 24"
                         fill="currentColor"
                         aria-hidden="true"
                         data-slot="icon"
                         class="h-6">
                        <path fill-rule="evenodd"
                              d="M5.625 1.5H9a3.75 3.75 0 0 1 3.75 3.75v1.875c0 1.036.84 1.875 1.875 1.875H16.5a3.75 3.75 0 0 1 3.75 3.75v7.875c0 1.035-.84 1.875-1.875 1.875H5.625a1.875 1.875 0 0 1-1.875-1.875V3.375c0-1.036.84-1.875 1.875-1.875Zm5.845 17.03a.75.75 0 0 0 1.06 0l3-3a.75.75 0 1 0-1.06-1.06l-1.72 1.72V12a.75.75 0 0 0-1.5 0v4.19l-1.72-1.72a.75.75 0 0 0-1.06 1.06l3 3Z"
                              clip-rule="evenodd"></path>
                        <path
                              d="M14.25 5.25a5.23 5.23 0 0 0-1.279-3.434 9.768 9.768 0 0 1 6.963 6.963A5.23 5.23 0 0 0 16.5 7.5h-1.875a.375.375 0 0 1-.375-.375V5.25Z">
                        </path>
                    </svg>
                    <span class="hidden whitespace-nowrap md:block">Print Report</span>
                </button> --}}
            </div>
        </div>

        <!-- General Details Tab -->
        <div x-cloak
             x-show="selectedTab === 'general'"
             class="h-max bg-white shadow md:col-span-2">
            <div class="flex justify-between border-b-2 border-gray-300 p-4">
                <div class="">
                    <h3 class="print:text-xl print:font-semibold">General Details</h3>
                </div>
            </div>
            <ul class="flex flex-col gap-3 divide-y-2 divide-gray-300 p-4">
                <div class="grid grid-cols-1 gap-4 pb-3 pt-3 md:grid-cols-2">
                    <div>
                        <h5 class="font-semibold text-blue-950">Report Title</h5>
                        <p class="mt-1 text-base text-gray-600">{{ $report->title ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <h5 class="font-semibold text-blue-950">Report ID</h5>
                        <p class="mt-1 text-base text-gray-600">#{{ $report->id }}</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 pt-3 md:grid-cols-2">
                    <div>
                        <h5 class="font-semibold text-blue-950">Facility Name</h5>
                        <p class="mt-1 text-base text-gray-600">{{ $report->facility_name ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <h5 class="font-semibold text-blue-950">Pod/Detention Place</h5>
                        <p class="mt-1 text-base text-gray-600">{{ $report->pod ?? 'N/A' }}</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 pt-3 md:grid-cols-2">
                    <div>
                        <h5 class="font-semibold text-blue-950">Report Start Date</h5>
                        <p class="mt-1 text-base text-gray-600">
                            {{ $report->start_at ? $report->start_at->format('M d, Y h:i A') : 'N/A' }}
                        </p>
                    </div>
                    <div>
                        <h5 class="font-semibold text-blue-950">Report End Date</h5>
                        <p class="mt-1 text-base text-gray-600">
                            {{ $report->end_at ? $report->end_at->format('M d, Y h:i A') : 'N/A' }}
                        </p>
                    </div>
                </div>

                {{-- @if ($report->recipient)
                    <div class="pt-3">
                        <h5 class="font-semibold text-blue-950">Sent To</h5>
                        <div class="mt-2 flex items-center gap-3">
                            <div class="flex h-12 w-12 items-center justify-center rounded-full bg-blue-100">
                                <span class="text-sm font-semibold text-blue-900">
                                    {{ substr($report->recipient->profile->name, 0, 1) }}
                                </span>
                            </div>
                            <div>
                                <h4 class="font-medium text-blue-950">{{ $report->recipient->profile->fullName() }}</h4>
                                <p class="text-sm text-gray-500">{{ $report->recipient->email }}</p>
                            </div>
                        </div>
                    </div>
                @endif --}}

                <div class="pt-3">
                    <h5 class="font-semibold text-blue-950">Created</h5>
                    <p class="mt-1 text-base text-gray-600">
                        {{ $report->created_at->format('M d, Y h:i A') }}
                    </p>
                </div>
            </ul>
        </div>

        <!-- Statistics Tab -->
        <div x-cloak
             x-show="selectedTab === 'statistics'"
             class="h-max bg-white shadow md:col-span-2">
            <div class="flex justify-between border-b-2 border-gray-300 p-4">
                <div class="">
                    <h3 class="print:text-xl print:font-semibold">Statistics</h3>
                </div>
            </div>
            <div class="p-4">
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                    <div class="rounded-lg border border-gray-200 p-4">
                        <h5 class="font-semibold text-blue-950">Number of Arrests</h5>
                        <p class="mt-2 text-2xl font-bold text-gray-900">{{ $report->arrest_count ?? 0 }}</p>
                    </div>

                    <div class="rounded-lg border border-gray-200 p-4">
                        <h5 class="font-semibold text-blue-950">Bail Granted</h5>
                        <p class="mt-2 text-2xl font-bold text-gray-900">{{ $report->bail_count ?? 0 }}</p>
                    </div>

                    <div class="rounded-lg border border-gray-200 p-4">
                        <h5 class="font-semibold text-blue-950">Cases to Court</h5>
                        <p class="mt-2 text-2xl font-bold text-gray-900">{{ $report->to_court_count ?? 0 }}</p>
                    </div>

                    <div class="rounded-lg border border-gray-200 p-4">
                        <h5 class="font-semibold text-blue-950">Transferred Cases</h5>
                        <p class="mt-2 text-2xl font-bold text-gray-900">{{ $report->transferred_count ?? 0 }}</p>
                    </div>

                    <div class="rounded-lg border border-gray-200 p-4">
                        <h5 class="font-semibold text-blue-950">In Detention</h5>
                        <p class="mt-2 text-2xl font-bold text-gray-900">{{ $report->in_detention_count ?? 0 }}</p>
                    </div>

                    {{-- <div class="rounded-lg border border-gray-200 p-4">
                        <h5 class="font-semibold text-blue-950">Directives Affected</h5>
                        <p class="mt-2 text-2xl font-bold text-gray-900">{{ $report->directive_affected ?? 0 }}</p>
                    </div> --}}
                </div>
            </div>
        </div>

        <!-- Directives & Orders Tab (COMMENTED OUT) -->
        {{-- <div x-cloak
             x-show="selectedTab === 'directives'"
             class="h-max bg-white shadow md:col-span-2">
            <div class="flex justify-between border-b-2 border-gray-300 p-4">
                <div class="">
                    <h3 class="print:text-xl print:font-semibold">Directives & Orders</h3>
                </div>
            </div>
            <div class="p-4">
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                    <div class="space-y-4">
                        <h4 class="text-lg font-semibold text-blue-950">Court Orders</h4>

                        <div class="rounded-lg border border-gray-200 p-4">
                            <h5 class="font-semibold text-blue-950">Order of Remand in Correctional</h5>
                            <p class="mt-1 text-lg text-gray-600">{{ $report->remand_in_correctional ?? 0 }}</p>
                        </div>

                        <div class="rounded-lg border border-gray-200 p-4">
                            <h5 class="font-semibold text-blue-950">Order of Arraignment</h5>
                            <p class="mt-1 text-lg text-gray-600">{{ $report->order_arraignment ?? 0 }}</p>
                        </div>

                        <div class="rounded-lg border border-gray-200 p-4">
                            <h5 class="font-semibold text-blue-950">Order Granting Bail</h5>
                            <p class="mt-1 text-lg text-gray-600">{{ $report->order_bail ?? 0 }}</p>
                        </div>

                        <div class="rounded-lg border border-gray-200 p-4">
                            <h5 class="font-semibold text-blue-950">Order Releasing Illegally Detained</h5>
                            <p class="mt-1 text-lg text-gray-600">{{ $report->order_illegal ?? 0 }}</p>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <h4 class="text-lg font-semibold text-blue-950">Directives</h4>

                        <div class="rounded-lg border border-gray-200 p-4">
                            <h5 class="font-semibold text-blue-950">Directive on Improved Healthcare</h5>
                            <p class="mt-1 text-lg text-gray-600">{{ $report->directives_health_care ?? 0 }}</p>
                        </div>

                        <div class="rounded-lg border border-gray-200 p-4">
                            <h5 class="font-semibold text-blue-950">Directive on Release of Unknown Offences</h5>
                            <p class="mt-1 text-lg text-gray-600">{{ $report->unknown_to_law ?? 0 }}</p>
                        </div>

                        <div class="rounded-lg border border-gray-200 p-4">
                            <h5 class="font-semibold text-blue-950">Directive on Release of Minors</h5>
                            <p class="mt-1 text-lg text-gray-600">{{ $report->directive_minors ?? 0 }}</p>
                        </div>

                        <div class="rounded-lg border border-gray-200 p-4">
                            <h5 class="font-semibold text-blue-950">Directive on Separation of Minors</h5>
                            <p class="mt-1 text-lg text-gray-600">{{ $report->directive_separation ?? 0 }}</p>
                        </div>
                    </div>
                </div>

                @if ($report->comments)
                    <div class="mt-6">
                        <h5 class="font-semibold text-blue-950">General Comments</h5>
                        <div class="mt-2 rounded-lg border border-gray-200 p-4">
                            <p class="whitespace-pre-wrap text-gray-600">{{ $report->comments }}</p>
                        </div>
                    </div>
                @endif
            </div>
        </div> --}}

        <!-- Police Inspection Tab -->
        <div x-cloak
             x-show="selectedTab === 'inspection'"
             class="h-max bg-white shadow md:col-span-2">
            <div class="flex justify-between border-b-2 border-gray-300 p-4">
                <div class="">
                    <h3 class="print:text-xl print:font-semibold">Officers Remark</h3>
                </div>
            </div>
            <div class="p-4">
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                    <div>
                        <h5 class="font-semibold text-blue-950">Magistrate Name</h5>
                        <p class="mt-1 text-base text-gray-600">{{ $report->magistrate_name ?? 'N/A' }}</p>
                    </div>

                    <div>
                        <h5 class="font-semibold text-blue-950">Officer in Charge</h5>
                        <p class="mt-1 text-base text-gray-600">{{ $report->officer_name ?? 'N/A' }}</p>
                    </div>
                </div>

                @if ($report->magistrate_action)
                    <div class="mt-6">
                        <h5 class="font-semibold text-blue-950">Action Taken by Magistrate</h5>
                        <div class="mt-2 rounded-lg border border-gray-200 p-4">
                            <p class="whitespace-pre-wrap text-gray-600">{{ $report->magistrate_action }}</p>
                        </div>
                    </div>
                @endif

                @if ($report->remark)
                    <div class="mt-6">
                        <h5 class="font-semibold text-blue-950">Remarks</h5>
                        <div class="mt-2 rounded-lg border border-gray-200 p-4">
                            <p class="text-gray-700">{{ $report->remark }}</p>
                        </div>
                    </div>
                @endif --}}
            </div>
        </div>
    </div>
</div>
