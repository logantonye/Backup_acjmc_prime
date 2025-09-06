<div>
    <div class="md:p-6 p-4 flex flex-col gap-4 md:gap-6 h-full">
        <div class="flex flox-col gap-6">
            <div class="bg-white shadow h-max w-full ">
                <div class="border-b-2 p-4">
                    <div class="flex flex-wrap gap-4 items-center justify-between mb-4">
                        <div class="flex justify-between items-center w-full md:w-max">
                            <h3 class="text-xl">All Suspects</h3><button
                                class="bg-blue-950 md:pr-8 md:pl-4 pl-2 pr-2 py-2 rounded-full md:rounded-none text-white md:font-semibold flex gap-2 md:gap-3 items-center md:hidden"><svg
                                    xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon"
                                    class="h-6">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM3 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109A12.318 12.318 0 0 1 9.374 21c-2.331 0-4.512-.645-6.374-1.766Z">
                                    </path>
                                </svg></button>
                        </div>
                        <div class="flex gap-3"></div>
                    </div>
                    <div class="flex gap-4 flex-col md:flex-row justify-between">
                        <div class="flex gap-4 items-center">
                            <div class="relative w-full md:w-max">
                                <input type="text" wire:model.live.debounce.300ms="search"
                                    class="md:w-80 w-full border-2 border-gray-300 rounded-lg px-4 py-2 pr-10 focus:outline-none focus:border-blue-900"
                                    placeholder="Enter Suspect Name" value="">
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
                                    id="headlessui-popover-button-:r6i:">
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
                        <div class="flex gap-4 items-center overflow-x-auto">
                            <div class="flex items-center">
                                <h4 wire:click="setFilter('all')"
                                    class="cursor-pointer whitespace-nowrap {{ $filter === 'all' ? 'text-black' : 'text-gray-400' }}">
                                    All</h4><span class="mx-2 text-gray-400">|</span>
                            </div>
                            {{-- <div class="flex items-center">
                                <h4 wire:click="setFilter('defendant')"
                                    class="cursor-pointer whitespace-nowrap {{ $filter === 'defendant' ? 'text-black' : 'text-gray-400' }}">
                                    Defendant</h4><span class="mx-2 text-gray-400">|</span>
                            </div> --}}
                            <div class="flex items-center">
                                <h4 wire:click="setFilter('with_warrant')"
                                    class="cursor-pointer whitespace-nowrap {{ $filter === 'with_warrant' ? 'text-black' : 'text-gray-400' }}">
                                    With Warrant</h4><span class="mx-2 text-gray-400">|</span>
                            </div>
                            <div class="flex items-center">
                                <h4 wire:click="setFilter('without_warrant')"
                                    class="cursor-pointer whitespace-nowrap {{ $filter === 'without_warrant' ? 'text-black' : 'text-gray-400' }}">
                                    Without Warrant</h4>
                            </div>
                        </div>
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
                                <th class="px-4 py-3 text-left font-semibold text-gray-700 whitespace-nowrap w-12">S/N
                                </th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700 whitespace-nowrap"></th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700 whitespace-nowrap">First Name
                                </th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700 whitespace-nowrap">Last Name
                                </th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700 whitespace-nowrap">Other
                                    Name(s)
                                </th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700 whitespace-nowrap">Gender
                                </th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700 whitespace-nowrap">Date of
                                    Birth
                                </th>
                                {{-- <th class="px-4 py-3 text-left font-semibold text-gray-700 whitespace-nowrap">
                                    Offence(s)
                                </th> --}}
                                <th class="px-4 py-3 text-left font-semibold text-gray-700 whitespace-nowrap">Date of
                                    Arrest
                                </th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700 whitespace-nowrap">Status
                                </th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-700 whitespace-nowrap"></th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            @forelse ($this->suspects as $index => $suspect)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-4 py-3 whitespace-nowrap text-gray-700">{{ $this->suspects->firstItem() +
                                    $index }}</td>
                                <td class="px-4 py-3 whitespace-nowrap"><a
                                        class="h-10 w-10 rounded-full bg-blue-100 text-blue-900 flex items-center justify-center"
                                        wire:navigate href="{{ route('suspects.detail', ['id' => $suspect->id]) }}">
                                        @if ($suspect->images->isNotEmpty())
                                        <x-avatar md primary :src="$suspect->images->first()->file()" />
                                        @else
                                        <x-avatar md :label="$suspect->initials()" />
                                        @endif</td>
                                <td class="px-4 py-3 whitespace-nowrap">{{ $suspect->fname }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">{{ $suspect->lname }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">{{ $suspect->mname }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">{{ $suspect->gender }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">{{ $suspect->dob?->format('F jS, Y') }}
                                </td>
                                {{-- <td class="px-4 py-3 whitespace-nowrap">N/A</td> --}}
                                <td class="px-4 py-3 whitespace-nowrap">{{ $suspect->arrested_at?->format('F jS, Y') }}
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">{{ $suspect->status->name }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <x-dropdown>
                                        <x-slot name="trigger">
                                            <x-icon name="ellipsis-vertical" size="10" />
                                        </x-slot>
                                        <x-dropdown.item wire:navigate
                                            href="{{ route('suspects.detail', ['id' => $suspect->id]) }}" icon="eye"
                                            label="View" />
                                        <x-dropdown.item icon="pencil-square" label="Edit" />
                                    </x-dropdown>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="10" class="px-4 py-8 text-center text-gray-500">
                                    @if($search)
                                    No suspects found matching "{{ $search }}"
                                    @else
                                    No suspects found
                                    @endif
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="px-4 py-3 border-t border-gray-200">
                    {{ $this->suspects->links() }}
                </div>
            </div>
        </div>
    </div>
</div>