<div x-data="{activeTab: 'sent'}" class="md:p-6 p-4 flex flex-col gap-4 md:gap-6 h-full">
    <div class="bg-white shadow h-max w-full">
        <div class="border-b-2 p-4">
            <div class="flex flex-wrap gap-4 items-center justify-between mb-4">
                <div class="flex gap-4 items-center">
                    @if (auth()->user()->can('create report'))
                    <h3 x-on:click="activeTab = 'sent'"
                        :class="activeTab === 'sent' ? 'text-blue-900' : 'text-gray-300'"
                        class="cursor-pointer text-xl">Sent Reports</h3>
                    @endif
                    @if (auth()->user()->can('view reports'))
                    <span class="text-gray-400">|</span>
                    <h3 x-on:click="activeTab = 'received'"
                        :class="activeTab === 'received' ? 'text-blue-900' : 'text-gray-300'"
                        class="cursor-pointer text-xl">Received Reports</h3>
                    @endif
                </div>
            </div>
            <div class="flex gap-4 justify-between">
                <div class="flex gap-4 items-center">
                    <div class="relative w-full md:w-max">
                        <input type="text" wire:model.live.debounce.300ms="search"
                            class="md:w-80 w-full border-2 border-gray-300 rounded-lg px-4 py-2 pr-10 focus:outline-none focus:border-blue-900"
                            placeholder="Search Reports..." value="">
                        <div class="absolute top-0 right-3 h-full flex items-center">
                            <div wire:loading wire:target="search" class="animate-spin">
                                <svg class="h-5 w-5 text-blue-500" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                        stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor"
                                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                    </path>
                                </svg>
                            </div>
                            <svg wire:loading.remove wire:target="search" xmlns="http://www.w3.org/2000/svg" fill="none"
                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"
                                data-slot="icon" class="h-5 w-5 text-gray-400">
                                <path stroke-linecap="round" stroke-linejoin="round"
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
                </div>
                @if (auth()->user()->can('create report'))
                <button x-data x-on:click="$dispatch('show-create-report')"
                    class="bg-blue-950 h-max md:h-auto p-2 md:pr-8 md:pl-4 text-white font-semibold flex gap-3 items-center rounded-full">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" aria-hidden="true" data-slot="icon" class="h-6">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m3.75 9v6m3-3H9m1.5-12H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z">
                        </path>
                    </svg>
                    <span class="hidden md:block">Create New Report</span>
                </button>
                @endif
            </div>
        </div>
        <div class="overflow-x-auto w-full relative">
            <!-- Loading overlay -->
            <div wire:loading wire:target="search"
                class="absolute inset-0 bg-white bg-opacity-75 flex items-center justify-center z-10">
                <div class="flex items-center space-x-2">
                    <div class="animate-spin rounded-full h-6 w-6 border-b-2 border-blue-500"></div>
                    <span class="text-blue-500 font-medium">Loading...</span>
                </div>
            </div>

            <table x-cloak x-show="activeTab === 'sent'" class="min-w-full divide-y divide-gray-200 text-sm"
                wire:loading.class="opacity-50" wire:target="search">
                <thead class="">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold text-gray-700 whitespace-nowrap w-12">S/N</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-700 whitespace-nowrap"></th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-700 whitespace-nowrap">Report Type
                        </th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-700 whitespace-nowrap">Description
                        </th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-700 whitespace-nowrap">Date</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-700 whitespace-nowrap">Status</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-700 whitespace-nowrap">Sent To</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-700 whitespace-nowrap"></th>
                    </tr>
                </thead>
                @if (auth()->user()->can('create report'))
                <tbody class="bg-white divide-y divide-gray-100">
                    @forelse ($this->sentReports as $report)
                    <x-reports.report-item :report="$report" :received="false" />
                    @empty
                    <tr>
                        <td colspan="8" class="px-4 py-8 text-center text-gray-500">
                            @if($search)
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
            @if (auth()->user()->can('create report'))
            <div x-cloak x-show="activeTab === 'sent'" class="px-4 py-3 border-t border-gray-200">
                {{ $this->sentReports->links() }}
            </div>
            @endif

            <table x-cloak x-show="activeTab === 'received'" class="min-w-full divide-y divide-gray-200 text-sm"
                wire:loading.class="opacity-50" wire:target="search">
                <thead class="">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold text-gray-700 whitespace-nowrap w-12">S/N</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-700 whitespace-nowrap"></th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-700 whitespace-nowrap">Report Type
                        </th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-700 whitespace-nowrap">Description
                        </th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-700 whitespace-nowrap">Date</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-700 whitespace-nowrap">Status</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-700 whitespace-nowrap">Received From</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-700 whitespace-nowrap"></th>
                    </tr>
                </thead>
                @if (auth()->user()->can('view reports'))
                <tbody class="bg-white divide-y divide-gray-100">
                    @forelse ($this->receivedReports as $report)
                    <x-reports.report-item :report="$report" :received="true" />
                    @empty
                    <tr>
                        <td colspan="8" class="px-4 py-8 text-center text-gray-500">
                            @if($search)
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
            @if (auth()->user()->can('view reports'))
            <div x-cloak x-show="activeTab === 'received'" class="px-4 py-3 border-t border-gray-200">
                {{ $this->receivedReports->links() }}
            </div>
            @endif
        </div>
    </div>
</div>