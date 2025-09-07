<div>
    <div class="md:p-6 p-4 flex flex-col gap-4 md:gap-6 h-full">
        <div class="flex lex-col gap-6">
            <div class="flex flox-col gap-6 w-full">
                <div class="bg-white shadow h-max w-full ">
                    <div class="border-b-2 border-gray-300 p-4">
                        <div class="flex flex-wrap gap-4 items-center justify-between mb-4">
                            <div class="flex justify-between items-center">
                                <h3 class="text-xl">All Complaints</h3>
                            </div>
                        </div>
                        <div class="flex gap-4 justify-between">
                            <div class="flex gap-4 items-center">
                                <div class="relative w-full md:w-max">
                                    <input type="text" wire:model.live.debounce.300ms="search"
                                        class="md:w-80 w-full border-2 border-gray-300 rounded-lg px-4 py-2 pr-10 focus:outline-none focus:border-blue-900"
                                        placeholder="Search Complaints..." value="">
                                    <div class="absolute top-0 right-3 h-full flex items-center">
                                        <div wire:loading wire:target="search" class="animate-spin">
                                            <svg class="h-5 w-5 text-blue-500" xmlns="http://www.w3.org/2000/svg"
                                                fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                                    stroke-width="4"></circle>
                                                <path class="opacity-75" fill="currentColor"
                                                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                                </path>
                                            </svg>
                                        </div>
                                        <svg wire:loading.remove wire:target="search" xmlns="http://www.w3.org/2000/svg"
                                            fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                            aria-hidden="true" data-slot="icon" class="h-5 w-5 text-gray-400">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z">
                                            </path>
                                        </svg>
                                    </div>
                                </div>
                                {{-- <div data-headlessui-state="">
                                    <button
                                        class="block text-sm/6 font-semibold p-2 rounded-lg border-2 data-active:border-blue-900 hover:border-blue-900 border-gray-300 text-gray-500 data-active:text-blue-900 hover:text-blue-900"
                                        type="button" aria-expanded="false" data-headlessui-state=""
                                        id="headlessui-popover-button-:r3o:">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon"
                                            class="h-6">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M10.5 6h9.75M10.5 6a1.5 1.5 0 1 1-3 0m3 0a1.5 1.5 0 1 0-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-9.75 0h9.75">
                                            </path>
                                        </svg>
                                    </button>
                                </div> --}}
                            </div>
                            @if (auth()->user()->can('file complaints'))
                            <a class="bg-blue-950 md:pr-8 md:pl-4 pl-2 pr-2 py-2 rounded-full md:rounded-none text-white md:font-semibold flex gap-2 md:gap-3 items-center"
                                wire:navigate href="{{ route('complaints.create') }}">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon"
                                    class="h-6">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m3.75 9v6m3-3H9m1.5-12H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z">
                                    </path>
                                </svg>
                                <span class="hidden md:inline">Create New Complaint</span>
                            </a>
                            @endif
                        </div>
                        <div class="flex gap-4 items-center w-full mt-4 overflow-x-auto">
                            <h4 wire:click="setFilter('all')"
                                class="cursor-pointer whitespace-nowrap {{ $filter === 'all' ? 'text-black font-semibold' : 'text-gray-400 hover:text-gray-600' }}">
                                All</h4><span class="text-gray-400">|</span>
                            <h4 wire:click="setFilter('under_investigation')"
                                class="cursor-pointer whitespace-nowrap {{ $filter === 'under_investigation' ? 'text-black font-semibold' : 'text-gray-400 hover:text-gray-600' }}">
                                Under
                                Investigation</h4><span class="text-gray-400">|</span>
                            <h4 wire:click="setFilter('concluded_investigation')"
                                class="cursor-pointer whitespace-nowrap {{ $filter === 'concluded_investigation' ? 'text-black font-semibold' : 'text-gray-400 hover:text-gray-600' }}">
                                Concluded
                                Investigation</h4><span class="text-gray-400">|</span>
                            <h4 wire:click="setFilter('charged_to_court')"
                                class="cursor-pointer whitespace-nowrap {{ $filter === 'charged_to_court' ? 'text-black font-semibold' : 'text-gray-400 hover:text-gray-600' }}">
                                Charged To
                                Court
                            </h4><span class="text-gray-400">|</span>
                            <h4 wire:click="setFilter('open')"
                                class="cursor-pointer whitespace-nowrap {{ $filter === 'open' ? 'text-black font-semibold' : 'text-gray-400 hover:text-gray-600' }}">
                                Open</h4>
                            <span class="text-gray-400">|</span>
                            <h4 wire:click="setFilter('closed')"
                                class="cursor-pointer whitespace-nowrap {{ $filter === 'closed' ? 'text-black font-semibold' : 'text-gray-400 hover:text-gray-600' }}">
                                Closed</h4>
                        </div>
                    </div>
                    <div class="overflow-x-auto relative">
                        <!-- Loading overlay -->
                        <div wire:loading wire:target="search,setFilter"
                            class="absolute inset-0 bg-white bg-opacity-75 flex items-center justify-center z-10">
                            <div class="flex items-center space-x-2">
                                <div class="animate-spin rounded-full h-6 w-6 border-b-2 border-blue-500"></div>
                                <span class="text-blue-500 font-medium">Loading...</span>
                            </div>
                        </div>

                        <table class="min-w-full divide-y divide-gray-200 text-sm" wire:loading.class="opacity-50"
                            wire:target="search,setFilter">
                            <thead class="">
                                <tr>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-700 whitespace-nowrap w-12">
                                        S/N
                                    </th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-700 whitespace-nowrap"></th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-700 whitespace-nowrap">Title
                                    </th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-700 whitespace-nowrap">Case
                                        Summary</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-700 whitespace-nowrap">
                                        Alleged
                                        Offence(s)</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-700 whitespace-nowrap">Date
                                        of
                                        Filing</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-700 whitespace-nowrap">
                                        Category
                                    </th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-700 whitespace-nowrap">Case
                                        Status</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-700 whitespace-nowrap">Bail
                                        Status</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-700 whitespace-nowrap"></th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-100">
                                @forelse ($this->complaints as $index => $complaint)
                                <x-complaint.complaint-list :complaint="$complaint" :index="$index + 1" />
                                @empty
                                <tr>
                                    <td colspan="10" class="px-4 py-8 text-center text-gray-500">
                                        @if($search)
                                        No complaints found matching "{{ $search }}"
                                        @else
                                        No complaints found
                                        @endif
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="px-4 py-3 border-t border-gray-200">
                        {{ $this->complaints->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>