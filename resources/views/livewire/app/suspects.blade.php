<div>
    <div class="flex h-full flex-col gap-4 p-4 md:gap-6 md:p-6">
        <div class="flox-col flex gap-6">
            <div class="h-max w-full bg-white shadow">
                <div class="border-b-2 p-4">
                    <div class="mb-4 flex flex-wrap items-center justify-between gap-4">
                        <div class="flex w-full items-center justify-between md:w-max">
                            <h3 class="text-xl">All Suspects</h3><button
                                    class="flex items-center gap-2 rounded-full bg-blue-950 py-2 pl-2 pr-2 text-white md:hidden md:gap-3 md:rounded-none md:pl-4 md:pr-8 md:font-semibold"><svg
                                     xmlns="http://www.w3.org/2000/svg"
                                     fill="none"
                                     viewBox="0 0 24 24"
                                     stroke-width="1.5"
                                     stroke="currentColor"
                                     aria-hidden="true"
                                     data-slot="icon"
                                     class="h-6">
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM3 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109A12.318 12.318 0 0 1 9.374 21c-2.331 0-4.512-.645-6.374-1.766Z">
                                    </path>
                                </svg></button>
                        </div>
                        <div class="flex gap-3"></div>
                    </div>
                    <div class="flex flex-col justify-between gap-4 md:flex-row">
                        <div class="flex items-center gap-4">
                            <div class="relative w-full md:w-max">
                                <input type="text"
                                       wire:model.live.debounce.300ms="search"
                                       class="w-full rounded-lg border-2 border-gray-300 px-4 py-2 pr-10 focus:border-blue-900 focus:outline-none md:w-80"
                                       placeholder="Enter Suspect Name"
                                       value="">
                                <div class="absolute right-3 top-0 flex h-full items-center">
                                    <div wire:loading
                                         wire:target="search"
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
                                         wire:target="search"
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
                        <div class="flex items-center gap-4 overflow-x-auto">
                            <div class="flex items-center">
                                <h4 wire:click="setFilter('all')"
                                    class="{{ $filter === 'all' ? 'text-black' : 'text-gray-400' }} cursor-pointer whitespace-nowrap">
                                    All</h4><span class="mx-2 text-gray-400">|</span>
                            </div>
                            {{-- <div class="flex items-center">
                                <h4 wire:click="setFilter('defendant')"
                                    class="cursor-pointer whitespace-nowrap {{ $filter === 'defendant' ? 'text-black' : 'text-gray-400' }}">
                                    Defendant</h4><span class="mx-2 text-gray-400">|</span>
                            </div> --}}
                            <div class="flex items-center">
                                <h4 wire:click="setFilter('with_warrant')"
                                    class="{{ $filter === 'with_warrant' ? 'text-black' : 'text-gray-400' }} cursor-pointer whitespace-nowrap">
                                    With Warrant</h4><span class="mx-2 text-gray-400">|</span>
                            </div>
                            <div class="flex items-center">
                                <h4 wire:click="setFilter('without_warrant')"
                                    class="{{ $filter === 'without_warrant' ? 'text-black' : 'text-gray-400' }} cursor-pointer whitespace-nowrap">
                                    Without Warrant</h4>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="relative overflow-x-auto">
                    <!-- Loading overlay -->
                    <div wire:loading
                         wire:target="search,setFilter"
                         class="z-4 absolute inset-0 flex items-center justify-center bg-white bg-opacity-75">
                        <div class="flex items-center space-x-2">
                            <div class="h-6 w-6 animate-spin rounded-full border-b-2 border-blue-500"></div>
                            <span class="font-medium text-blue-500">Loading...</span>
                        </div>
                    </div>

                    <table class="min-w-full divide-y divide-gray-200 text-sm"
                           wire:loading.class="opacity-50"
                           wire:target="search,setFilter">
                        <thead class="">
                            <tr>
                                <th class="w-12 whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700">S/N
                                </th>
                                <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700"></th>
                                <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700">First Name
                                </th>
                                <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700">Last Name
                                </th>
                                <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700">Other
                                    Name(s)
                                </th>
                                <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700">Gender
                                </th>
                                <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700">Date of
                                    Birth
                                </th>
                                {{-- <th class="px-4 py-3 text-left font-semibold text-gray-700 whitespace-nowrap">
                                    Offence(s)
                                </th> --}}
                                <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700">Date of
                                    Arrest
                                </th>
                                <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700">Status
                                </th>
                                <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 bg-white">
                            @forelse ($this->suspects as $index => $suspect)
                                <tr class="transition-colors hover:bg-gray-50">
                                    <td class="whitespace-nowrap px-4 py-3 text-gray-700">
                                        {{ $this->suspects->firstItem() + $index }}
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3"><a
                                           class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-100 text-blue-900"
                                           wire:navigate
                                           href="{{ route('suspects.detail', ['id' => $suspect->id]) }}">
                                            @if ($suspect->images->isNotEmpty())
                                                <x-avatar md
                                                          primary
                                                          :src="$suspect->images->first()->file()" />
                                            @else
                                                <x-avatar md
                                                          :label="$suspect->initials()" />
                                            @endif
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3">{{ $suspect->fname }}</td>
                                    <td class="whitespace-nowrap px-4 py-3">{{ $suspect->lname }}</td>
                                    <td class="whitespace-nowrap px-4 py-3">{{ $suspect->mname }}</td>
                                    <td class="whitespace-nowrap px-4 py-3">{{ $suspect->gender }}</td>
                                    <td class="whitespace-nowrap px-4 py-3">{{ $suspect->dob?->format('F jS, Y') }}
                                    </td>
                                    {{-- <td class="px-4 py-3 whitespace-nowrap">N/A</td> --}}
                                    <td class="whitespace-nowrap px-4 py-3">
                                        {{ $suspect->arrested_at?->format('F jS, Y') }}
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3">{{ $suspect->status->name }}</td>
                                    <td class="whitespace-nowrap px-4 py-3">
                                        <x-dropdown>
                                            <x-slot name="trigger">
                                                <x-icon name="ellipsis-vertical"
                                                        size="10" />
                                            </x-slot>
                                            <x-dropdown.item wire:navigate
                                                             href="{{ route('suspects.detail', ['id' => $suspect->id]) }}"
                                                             icon="eye"
                                                             label="View" />
                                            <x-dropdown.item icon="pencil-square"
                                                             label="Edit" />
                                        </x-dropdown>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10"
                                        class="px-4 py-8 text-center text-gray-500">
                                        @if ($search)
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
                <div class="border-t border-gray-200 px-4 py-3">
                    {{ $this->suspects->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
