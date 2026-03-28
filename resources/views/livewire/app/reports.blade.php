<<<<<<< HEAD
<div x-data="{ 
    activeTab: @entangle('tab'),
    init() {
        // Sync tab with URL parameter on page load
        this.activeTab = @this.tab;
    }
}"
=======
<div x-data="{ activeTab: 'all' }"
>>>>>>> main
     class="flex h-full flex-col gap-4 p-4 md:gap-6 md:p-6">
    <div class="h-max w-full bg-white shadow">
        <div class="border-b-2 p-4">
            <div class="mb-4 flex flex-wrap items-center justify-between gap-4">
<<<<<<< HEAD
                @if (!$division)
                    <div class="flex items-center gap-4">
                        <!-- All Tab - Always visible -->
                        <h3 x-on:click="activeTab = 'all'"
                            :class="activeTab === 'all' ? 'text-blue-900' : 'text-gray-300'"
                            class="cursor-pointer text-xl">All Reports</h3>

                        @if (auth()->user()->can('create report') || auth()->user()->can('view reports'))
                            <span class="text-gray-400">|</span>
                        @endif

                        @if (auth()->user()->can('create report'))
                            <h3 x-on:click="activeTab = 'sent'"
                                :class="activeTab === 'sent' ? 'text-blue-900' : 'text-gray-300'"
                                class="cursor-pointer text-xl">Sent Reports</h3>
                        @endif
                        @if (auth()->user()->can('view reports'))
                            @if (auth()->user()->cannot('create report'))
                                <span x-intersect.once="activeTab = 'received'"></span>
                            @else
                                <span class="text-gray-400">|</span>
                            @endif
                            <h3 x-on:click="activeTab = 'received'"
                                :class="activeTab === 'received' ? 'text-blue-900' : 'text-gray-300'"
                                class="cursor-pointer text-xl">Received Reports</h3>
                        @endif
                    </div>
                @else
                    <div class="flex items-center gap-4">
                        <h3 class="text-xl font-semibold text-blue-900">{{ $this->divisionName ?? 'Division' }} Reports</h3>
                        
                        <!-- Show tabs when viewing a division -->
                        @if (auth()->user()->can('view divisions'))
                            <span class="text-gray-400">|</span>
                            <h3 x-on:click="activeTab = 'sent'"
                                :class="activeTab === 'sent' ? 'text-blue-900' : 'text-gray-300'"
                                class="cursor-pointer text-xl">Sent Reports</h3>
                            <span class="text-gray-400">|</span>
                            <h3 x-on:click="activeTab = 'received'"
                                :class="activeTab === 'received' ? 'text-blue-900' : 'text-gray-300'"
                                class="cursor-pointer text-xl">Received Reports</h3>
                        @endif
                    </div>
                @endif
=======
                <div class="flex items-center gap-4">
                    <!-- All Tab - Always visible -->
                    <h3 x-on:click="activeTab = 'all'"
                        :class="activeTab === 'all' ? 'text-blue-900' : 'text-gray-300'"
                        class="cursor-pointer text-xl">All Reports</h3>

                    @if (auth()->user()->can('create report') || auth()->user()->can('view reports'))
                        <span class="text-gray-400">|</span>
                    @endif

                    @if (auth()->user()->can('create report'))
                        <h3 x-on:click="activeTab = 'sent'"
                            :class="activeTab === 'sent' ? 'text-blue-900' : 'text-gray-300'"
                            class="cursor-pointer text-xl">Sent Reports</h3>
                    @endif
                    @if (auth()->user()->can('view reports'))
                        @if (auth()->user()->cannot('create report'))
                            <span x-intersect.once="activeTab = 'received'"></span>
                        @else
                            <span class="text-gray-400">|</span>
                        @endif
                        <h3 x-on:click="activeTab = 'received'"
                            :class="activeTab === 'received' ? 'text-blue-900' : 'text-gray-300'"
                            class="cursor-pointer text-xl">Received Reports</h3>
                    @endif
                </div>
>>>>>>> main
            </div>
            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div class="flex w-fit flex-wrap items-center gap-4">
                    <div class="relative w-full md:w-max">
                        <input type="text"
                               wire:model.live.debounce.300ms="search"
                               class="w-full rounded-lg border-2 border-gray-300 px-4 py-2 pr-10 focus:border-blue-900 focus:outline-none md:w-80"
                               placeholder="Search Reports..."
                               value="">
                        <div class="absolute right-3 top-0 flex h-full items-center">
                            <div wire:loading
                                 wire:target="search,startDate,endDate"
                                 class="animate-spin">
                                <svg class="h-5 w-5 text-blue-500"
                                     xmlns="http://www.w3.org/2000/svg"
                                     fill="none"
                                     viewBox="0 0 24 24">
                                    <circle class="opacity-25"
                                            cx="12"
                                            cy="12"
                                            r="10"
                                            stroke="currentColor"
                                            stroke-width="4"></circle>
                                    <path class="opacity-75"
                                          fill="currentColor"
                                          d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                    </path>
                                </svg>
                            </div>
                            <svg wire:loading.remove
                                 wire:target="search,startDate,endDate"
                                 xmlns="http://www.w3.org/2000/svg"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke-width="1.5"
                                 stroke="currentColor"
                                 aria-hidden="true"
                                 data-slot="icon"
                                 class="h-5 w-5 text-gray-400">
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z">
                                </path>
                            </svg>
                        </div>
                    </div>
                    {{-- <div data-headlessui-state=""><button
                            class="block text-sm/6 font-semibold p-2 rounded-lg border-2 data-active:border-blue-900 hover:border-blue-900 border-gray-300 text-gray-500 data-active:text-blue-900 hover:text-blue-900"
                            type="button" aria-expanded="false" data-headlessui-state=""
                            id="headlessui-popover-button-:r6c:"><svg xmlns="http://www.w3.org/2000/svg"
                                viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" data-slot="icon" class="h-6">
                                <path
                                    d="M18.75 12.75h1.5a.75.75 0 0 0 0-1.5h-1.5a.75.75 0 0 0 0 1.5ZM12 6a.75.75 0 0 1 .75-.75h7.5a.75.75 0 0 1 0 1.5h-7.5A.75.75 0 0 1 12 6ZM12 18a.75.75 0 0 1 .75-.75h7.5a.75.75 0 0 1 0 1.5h-7.5A.75.75 0 0 1 12 18ZM3.75 6.75h1.5a.75.75 0 1 0 0-1.5h-1.5a.75.75 0 0 0 0 1.5ZM5.25 18.75h-1.5a.75.75 0 0 1 0-1.5h1.5a.75.75 0 0 1 0 1.5ZM3 12a.75.75 0 0 1 .75-.75h7.5a.75.75 0 0 1 0 1.5h-7.5A.75.75 0 0 1 3 12ZM9 3.75a2.25 2.25 0 1 0 0 4.5 2.25 2.25 0 0 0 0-4.5ZM12.75 12a2.25 2.25 0 1 1 4.5 0 2.25 2.25 0 0 1-4.5 0ZM9 15.75a2.25 2.25 0 1 0 0 4.5 2.25 2.25 0 0 0 0-4.5Z">
                                </path>
                            </svg></button></div> --}}
                    <div x-data="{ openDate: false }"
                         class="relative">
                        <button type="button"
                                @click="openDate = !openDate"
                                class="inline-flex items-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <svg class="h-4 w-4"
                                 xmlns="http://www.w3.org/2000/svg"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke-width="2"
                                 stroke="currentColor">
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="M8.25 6.75v-1.5A1.5 1.5 0 0 1 9.75 3.75h4.5a1.5 1.5 0 0 1 1.5 1.5v1.5m3 0H5.25a1.5 1.5 0 0 0-1.5 1.5v9.75a1.5 1.5 0 0 0 1.5 1.5h13.5a1.5 1.5 0 0 0 1.5-1.5V8.25a1.5 1.5 0 0 0-1.5-1.5zm-3 5.25h.008v.008H15.75v-.008zm-3 0h.008v.008H12.75v-.008zm-3 0h.008v.008H9.75v-.008z" />
                            </svg>
                            Date Range
                            <svg class="h-4 w-4 transition-transform"
                                 :class="{ 'rotate-180': openDate }"
                                 xmlns="http://www.w3.org/2000/svg"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke-width="2"
                                 stroke="currentColor">
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                            </svg>
                            @if ($startDate || $endDate)
                                <span class="inline-flex h-2 w-2 rounded-full bg-blue-600"></span>
                            @endif
                        </button>

                        <div x-show="openDate"
                             x-transition:enter="transition ease-out duration-100"
                             x-transition:enter-start="transform opacity-0 scale-95"
                             x-transition:enter-end="transform opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-75"
                             x-transition:leave-start="transform opacity-100 scale-100"
                             x-transition:leave-end="transform opacity-0 scale-95"
                             @click.away="openDate = false"
                             class="absolute right-0 z-20 mt-2 w-72 origin-top-right rounded-lg bg-white p-4 shadow-lg ring-1 ring-black/10"
                             style="display: none;">
                            <div class="flex flex-col gap-3 text-sm text-gray-500">
                                <div class="flex flex-col gap-1">
                                    <span class="text-xs font-semibold uppercase tracking-wide">Start Date</span>
                                    <input type="date"
                                           wire:model.live="startDate"
                                           class="rounded border px-3 py-2 focus:border-blue-900 focus:outline-none"
                                           max="{{ $endDate ?? now()->toDateString() }}">
                                </div>
                                <div class="flex flex-col gap-1">
                                    <span class="text-xs font-semibold uppercase tracking-wide">End Date</span>
                                    <input type="date"
                                           wire:model.live="endDate"
                                           class="rounded border px-3 py-2 focus:border-blue-900 focus:outline-none"
                                           min="{{ $startDate ?? '' }}">
                                </div>
                                <div class="flex items-center justify-between pt-2">
                                    <button type="button"
                                            wire:click="clearDateFilters"
                                            class="text-sm font-medium text-gray-600 hover:text-blue-900">
                                        Clear
                                    </button>
                                    <button type="button"
                                            @click="openDate = false"
                                            class="text-sm font-medium text-blue-600 hover:text-blue-800">
                                        Close
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
<<<<<<< HEAD
                @if (auth()->user()->can('create report') && !$division)
=======
                @if (auth()->user()->can('create report'))
>>>>>>> main
                    <button x-data
                            x-on:click="$dispatch('show-create-report')"
                            class="flex h-max w-fit items-center justify-center gap-3 rounded-full bg-blue-950 p-2 font-semibold text-white md:h-auto md:pl-4 md:pr-8">
                        <svg xmlns="http://www.w3.org/2000/svg"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke-width="1.5"
                             stroke="currentColor"
                             aria-hidden="true"
                             data-slot="icon"
                             class="h-6">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m3.75 9v6m3-3H9m1.5-12H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z">
                            </path>
                        </svg>
                        <span class="block">Create New Report</span>
                    </button>
                @endif
                @can('generate reports')
                    <a href="{{ route('reports.report') }}"
                       wire:navigate
                       class="flex h-max w-fit items-center justify-center gap-3 rounded-full bg-blue-950 p-2 font-semibold text-white md:h-auto md:pl-4 md:pr-8">
                        <svg xmlns="http://www.w3.org/2000/svg"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke-width="1.5"
                             stroke="currentColor"
                             aria-hidden="true"
                             data-slot="icon"
                             class="h-6">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m3.75 9v6m3-3H9m1.5-12H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z">
                            </path>
                        </svg>
                        <span class="block">Generate Report</span>
                    </a>
                @endcan
            </div>
        </div>
        <div class="relative w-full overflow-x-auto">
            <!-- Loading overlay -->
            <div wire:loading
                 wire:target="search,startDate,endDate"
                 class="z-4 absolute inset-0 flex items-center justify-center bg-white bg-opacity-75">
                <div class="flex items-center space-x-2">
                    <div class="h-6 w-6 animate-spin rounded-full border-b-2 border-blue-500"></div>
                    <span class="font-medium text-blue-500">Loading...</span>
                </div>
            </div>

            <!-- All Reports Table -->
            <table x-cloak
                   x-show="activeTab === 'all'"
                   class="min-w-full divide-y divide-gray-200 text-sm"
                   wire:loading.class="opacity-50"
                   wire:target="search,startDate,endDate">
                <thead class="">
                    <tr>
                        <th class="w-12 whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700">S/N</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700"></th>
                        <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700">Report Type
                        </th>
                        <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700">Report Title
                        </th>
                        <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700">Date Sent</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700">Status</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700">Period Covered
                        </th>
                        <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700">Receiving Agency
                        </th>
                        <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white">
                    @forelse ($this->allReports as $report)
<<<<<<< HEAD
                        <x-reports.all-report-item :report="$report" :iteration="$loop->iteration" />
=======
                        <x-reports.all-report-item :report="$report" />
>>>>>>> main
                    @empty
                        <tr>
                            <td colspan="9"
                                class="px-4 py-8 text-center text-gray-500">
                                @if ($search)
                                    No reports found matching "{{ $search }}"
                                @else
                                    No reports found
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <!-- All Reports Pagination -->
            <div x-cloak
                 x-show="activeTab === 'all'"
                 class="border-t border-gray-200 px-4 py-3">
                {{ $this->allReports->links() }}
            </div>

            <table x-cloak
                   x-show="activeTab === 'sent'"
                   class="min-w-full divide-y divide-gray-200 text-sm"
                   wire:loading.class="opacity-50"
                   wire:target="search,startDate,endDate">
                <thead class="">
                    <tr>
                        <th class="w-12 whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700">S/N</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700"></th>
                        <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700">Report Type
                        </th>
                        <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700">Report Title
                        </th>
                        <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700">Date Sent</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700">Status</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700">Sent To</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700"></th>
                    </tr>
                </thead>
<<<<<<< HEAD
                @if (auth()->user()->can('create report') || $division)
                    <tbody class="divide-y divide-gray-100 bg-white">
                        @forelse ($this->sentReports as $report)
                            <x-reports.report-item :report="$report"
                                                   :received="false"
                                                   :iteration="$loop->iteration" />
=======
                @if (auth()->user()->can('create report'))
                    <tbody class="divide-y divide-gray-100 bg-white">
                        @forelse ($this->sentReports as $report)
                            <x-reports.report-item :report="$report"
                                                   :received="false" />
>>>>>>> main
                        @empty
                            <tr>
                                <td colspan="8"
                                    class="px-4 py-8 text-center text-gray-500">
                                    @if ($search)
                                        No sent reports found matching "{{ $search }}"
                                    @else
                                        No sent reports found
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                @endif
            </table>

            <!-- Sent Reports Pagination -->
<<<<<<< HEAD
            @if (auth()->user()->can('create report') || $division)
=======
            @if (auth()->user()->can('create report'))
>>>>>>> main
                <div x-cloak
                     x-show="activeTab === 'sent'"
                     class="border-t border-gray-200 px-4 py-3">
                    {{ $this->sentReports->links() }}
                </div>
            @endif

            <table x-cloak
                   x-show="activeTab === 'received'"
                   class="min-w-full divide-y divide-gray-200 text-sm"
                   wire:loading.class="opacity-50"
                   wire:target="search,startDate,endDate">
                <thead class="">
                    <tr>
                        <th class="w-12 whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700">S/N</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700"></th>
                        <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700">Report Type
                        </th>
                        <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700">Report Title
                        </th>
                        <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700">Date Sent</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700">Status</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700">Received From
                        </th>
                        <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700"></th>
                    </tr>
                </thead>
<<<<<<< HEAD
                @if (auth()->user()->can('view reports') || $division)
                    <tbody class="divide-y divide-gray-100 bg-white">
                        @forelse ($this->receivedReports as $report)
                            <x-reports.report-item :report="$report"
                                                   :received="true"
                                                   :iteration="$loop->iteration" />
=======
                @if (auth()->user()->can('view reports'))
                    <tbody class="divide-y divide-gray-100 bg-white">
                        @forelse ($this->receivedReports as $report)
                            <x-reports.report-item :report="$report"
                                                   :received="true" />
>>>>>>> main
                        @empty
                            <tr>
                                <td colspan="8"
                                    class="px-4 py-8 text-center text-gray-500">
                                    @if ($search)
                                        No received reports found matching "{{ $search }}"
                                    @else
                                        No received reports found
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                @endif
            </table>

            <!-- Received Reports Pagination -->
<<<<<<< HEAD
            @if (auth()->user()->can('view reports') || $division)
=======
            @if (auth()->user()->can('view reports'))
>>>>>>> main
                <div x-cloak
                     x-show="activeTab === 'received'"
                     class="border-t border-gray-200 px-4 py-3">
                    {{ $this->receivedReports->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
