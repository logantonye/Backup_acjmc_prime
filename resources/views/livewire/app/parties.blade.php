<div class="flex h-full flex-col gap-4 p-4 md:gap-6 md:p-6">
    <div class="flex flex-col gap-6">
        <div class="h-max bg-white shadow md:col-span-2">
            <div class="border-b-2 border-gray-300 p-4">
                <div class="flex items-center justify-between">
                    <h3>All Parties</h3>
                    <button
                            class="flex items-center gap-2 rounded-full bg-blue-950 py-2 pl-2 pr-2 text-white md:hidden md:gap-3 md:rounded-none md:pl-4 md:pr-8 md:font-semibold">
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
                                  d="M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM3 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109A12.318 12.318 0 0 1 9.374 21c-2.331 0-4.512-.645-6.374-1.766Z">
                            </path>
                        </svg>
                    </button>
                </div>
                <div class="mt-4 flex justify-between">
                    <div class="flex items-center gap-4">
                        <div class="relative w-full md:w-max">
                            <input type="text"
                                   wire:model.live.debounce.300ms="search"
                                   class="w-full rounded border-2 p-2 pr-10 md:w-80"
                                   placeholder="Search by prosecutor, name, or offence..."
                                   value="" />
                            <div class="absolute right-0 top-0 flex h-full items-center pr-3">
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
                                     class="h-6 text-gray-400">
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z">
                                    </path>
                                </svg>
                            </div>
                        </div>

                        <!-- Filter Controls Dropdown -->
                        <div x-data="{ showFilters: false }"
                             class="relative">
                            <button @click="showFilters = !showFilters"
                                    class="inline-flex items-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <svg class="h-4 w-4"
                                     fill="none"
                                     stroke="currentColor"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          stroke-width="2"
                                          d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z">
                                    </path>
                                </svg>
                                Filters
                                <svg class="h-4 w-4 transition-transform"
                                     :class="{ 'rotate-180': showFilters }"
                                     fill="none"
                                     stroke="currentColor"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          stroke-width="2"
                                          d="M19 9l-7 7-7-7"></path>
                                </svg>
                                @if ($selectedGender !== 'all' || $startDate || $endDate)
                                    <span class="inline-flex h-2 w-2 rounded-full bg-blue-600"></span>
                                @endif
                            </button>

                            <div x-show="showFilters"
                                 x-transition:enter="transition ease-out duration-100"
                                 x-transition:enter-start="transform opacity-0 scale-95"
                                 x-transition:enter-end="transform opacity-100 scale-100"
                                 x-transition:leave="transition ease-in duration-75"
                                 x-transition:leave-start="transform opacity-100 scale-100"
                                 x-transition:leave-end="transform opacity-0 scale-95"
                                 @click.away="showFilters = false"
                                 class="absolute left-0 top-full z-10 mt-2 w-80 rounded-lg border border-gray-200 bg-white p-4 shadow-lg">

                                <div class="space-y-4">
                                    <!-- Gender Filter -->
                                    <div>
                                        <label class="mb-1 block text-sm font-medium text-gray-700">Gender</label>
                                        <select wire:model.live="selectedGender"
                                                class="w-full rounded border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                                            <option value="all">All Genders</option>
                                            @foreach ($this->genders as $gender)
                                                <option value="{{ $gender['value'] }}">{{ $gender['label'] }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <!-- Date Range Filters -->
                                    <div class="grid grid-cols-2 gap-3">
                                        <div>
                                            <label class="mb-1 block text-sm font-medium text-gray-700">From
                                                Date</label>
                                            <input type="date"
                                                   wire:model.live="startDate"
                                                   class="w-full rounded border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                                        </div>
                                        <div>
                                            <label class="mb-1 block text-sm font-medium text-gray-700">To Date</label>
                                            <input type="date"
                                                   wire:model.live="endDate"
                                                   class="w-full rounded border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                                        </div>
                                    </div>

                                    <!-- Clear Filters Button -->
                                    <div class="border-t border-gray-200 pt-3">
                                        <button wire:click="clearFilters"
                                                @click="showFilters = false"
                                                class="w-full rounded bg-gray-500 px-3 py-2 text-sm text-white hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-500">
                                            Clear All Filters
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- @if (auth()->user()->can('create party'))
                        <button x-on:click="$dispatch('show-create-party')"
                                class="hidden items-center gap-3 rounded-full bg-blue-950 pl-4 pr-8 font-semibold text-white md:flex">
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
                                      d="M12 4.5v15m7.5-7.5h-15"></path>
                            </svg>
                            Add New Party
                        </button>
                    @endif --}}
                </div>
                <div class="mt-4 flex flex-col gap-4">
                    <!-- Results Summary -->
                    <div class="text-sm text-gray-600">
                        Showing {{ $this->parties->count() }} of {{ $this->parties->total() }} parties
                        @if ($this->search)
                            (filtered by: "{{ $this->search }}")
                        @endif
                    </div>
                </div>
            </div>
            <div class="relative">
                <!-- Desktop Table View (hidden on mobile) -->
                <div class="hidden md:block">
                    <!-- Header Row -->
                    <div class="grid grid-cols-7 gap-4 bg-gray-50 px-4 py-3 text-sm font-semibold text-gray-700">
                        <div class="flex items-center justify-center">
                            <!-- Icon column -->
                        </div>
                        <div class="flex items-center">
                            <button wire:click="sortBy('prosecutor')"
                                    class="flex items-center gap-1 hover:text-blue-600">
                                Party Name / Prosecutor
                                @if ($sortBy === 'prosecutor')
                                    <svg class="h-4 w-4"
                                         fill="none"
                                         stroke="currentColor"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round"
                                              stroke-linejoin="round"
                                              stroke-width="2"
                                              d="M{{ $sortDirection === 'asc' ? '5 12l7-7 7 7' : '5 12l7 7 7-7' }}">
                                        </path>
                                    </svg>
                                @endif
                            </button>
                        </div>
                        <div class="flex items-center">
                            <button wire:click="sortBy('division')"
                                    class="flex items-center gap-1 hover:text-blue-600">
                                Division
                                @if ($sortBy === 'division')
                                    <svg class="h-4 w-4"
                                         fill="none"
                                         stroke="currentColor"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round"
                                              stroke-linejoin="round"
                                              stroke-width="2"
                                              d="M{{ $sortDirection === 'asc' ? '5 12l7-7 7 7' : '5 12l7 7 7-7' }}">
                                        </path>
                                    </svg>
                                @endif
                            </button>
                        </div>
                        <div class="flex items-center">
                            <button wire:click="sortBy('gender')"
                                    class="flex items-center gap-1 hover:text-blue-600">
                                Gender
                                @if ($sortBy === 'gender')
                                    <svg class="h-4 w-4"
                                         fill="none"
                                         stroke="currentColor"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round"
                                              stroke-linejoin="round"
                                              stroke-width="2"
                                              d="M{{ $sortDirection === 'asc' ? '5 12l7-7 7 7' : '5 12l7 7 7-7' }}">
                                        </path>
                                    </svg>
                                @endif
                            </button>
                        </div>
                        <div class="flex items-center">
                            <button wire:click="sortBy('dob')"
                                    class="flex items-center gap-1 hover:text-blue-600">
                                Date of Birth
                                @if ($sortBy === 'dob')
                                    <svg class="h-4 w-4"
                                         fill="none"
                                         stroke="currentColor"
                                         viewBox="0 0 24 24">
                                        <path stroke-linecap="round"
                                              stroke-linejoin="round"
                                              stroke-width="2"
                                              d="M{{ $sortDirection === 'asc' ? '5 12l7-7 7 7' : '5 12l7 7 7-7' }}">
                                        </path>
                                    </svg>
                                @endif
                            </button>
                        </div>
                        <div>Offence(s)</div>
                        <div class="flex items-center justify-center">
                            <!-- Actions column -->
                        </div>
                    </div>

                    <!-- Data Rows -->
                    <div class="divide-y divide-gray-100 bg-white">
                        @foreach ($this->parties as $party)
                            <div class="grid grid-cols-7 gap-4 px-4 py-3 text-sm transition-colors hover:bg-gray-50">
                                <div class="flex items-center justify-center">
                                    <a class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-100 text-blue-900"
                                       wire:navigate
                                       href="{{ route('parties.detail', ['id' => $party->id]) }}">
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                             viewBox="0 0 24 24"
                                             fill="currentColor"
                                             aria-hidden="true"
                                             data-slot="icon"
                                             class="h-5">
                                            <path fill-rule="evenodd"
                                                  d="M7.5 6a4.5 4.5 0 1 1 9 0 4.5 4.5 0 0 1-9 0ZM3.751 20.105a8.25 8.25 0 0 1 16.498 0 .75.75 0 0 1-.437.695A18.683 18.683 0 0 1 12 22.5c-2.786 0-5.433-.608-7.812-1.7a.75.75 0 0 1-.437-.695Z"
                                                  clip-rule="evenodd"></path>
                                        </svg>
                                    </a>
                                </div>
                                @php
                                    $fullName = trim($party->fullName());
                                    $division = $party->division ?: 'N/A';
                                    $gender = $party->gender ? \Illuminate\Support\Str::title($party->gender) : 'N/A';
                                    $offencesList = $party->offences->pluck('name')->implode(', ');
                                @endphp
                                <div class="flex items-center">{{ $fullName !== '' ? $fullName : 'N/A' }}</div>
                                <div class="flex items-center">{{ $division }}</div>
                                <div class="flex items-center">{{ $gender }}</div>
                                <div class="flex items-center">
                                    {{ $party->dob?->format('F jS, Y') ?? 'N/A' }}
                                </div>
                                <div class="flex items-center">
                                    @if ($party->offences->count() > 0)
                                        {{ \Illuminate\Support\Str::of($offencesList)->limit(30) }}
                                    @else
                                        -
                                    @endif
                                </div>
                                <div class="flex items-center justify-center">
                                    <x-dropdown>
                                        <x-slot name="trigger">
                                            <x-icon name="ellipsis-vertical"
                                                    size="10" />
                                        </x-slot>
                                        <x-dropdown.item wire:navigate
                                                         href="{{ route('parties.detail', ['id' => $party->id]) }}"
                                                         icon="eye"
                                                         label="View" />
                                        {{-- @can('create party')
                                            <x-dropdown.item x-on:click="$dispatch('show-edit-party', { partyId: {{ $party->id }} })"
                                                             icon="pencil"
                                                             label="Edit" />
                                        @endcan --}}
                                    </x-dropdown>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Mobile Card View (visible on mobile) -->
                <div class="divide-y divide-gray-200 md:hidden">
                    @foreach ($this->parties as $party)
                        <div class="p-4 transition-colors hover:bg-gray-50">
                            <div class="flex items-start justify-between">
                                <div class="flex items-start space-x-3">
                                    <!-- Avatar -->
                                    <a class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-blue-100 text-blue-900"
                                       wire:navigate
                                       href="{{ route('parties.detail', ['id' => $party->id]) }}">
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                             viewBox="0 0 24 24"
                                             fill="currentColor"
                                             aria-hidden="true"
                                             data-slot="icon"
                                             class="h-6">
                                            <path fill-rule="evenodd"
                                                  d="M7.5 6a4.5 4.5 0 1 1 9 0 4.5 4.5 0 0 1-9 0ZM3.751 20.105a8.25 8.25 0 0 1 16.498 0 .75.75 0 0 1-.437.695A18.683 18.683 0 0 1 12 22.5c-2.786 0-5.433-.608-7.812-1.7a.75.75 0 0 1-.437-.695Z"
                                                  clip-rule="evenodd"></path>
                                        </svg>
                                    </a>

                                    <!-- Main Info -->
                                    <div class="min-w-0 flex-1">
                                        @php
                                            $fullName = trim($party->fullName());
                                            $division = $party->division ?: 'N/A';
                                            $gender = $party->gender
                                                ? \Illuminate\Support\Str::title($party->gender)
                                                : 'N/A';
                                            $offencesList = $party->offences->pluck('name')->implode(', ');
                                        @endphp
                                        <p class="text-sm font-semibold text-gray-900">
                                            {{ $fullName !== '' ? $fullName : 'N/A' }}
                                        </p>

                                        <div class="mt-2 space-y-1">
                                            <div class="flex items-center text-xs text-gray-500">
                                                <svg class="mr-1.5 h-3.5 w-3.5 flex-shrink-0 text-gray-400"
                                                     fill="none"
                                                     stroke="currentColor"
                                                     viewBox="0 0 24 24">
                                                    <path stroke-linecap="round"
                                                          stroke-linejoin="round"
                                                          stroke-width="2"
                                                          d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                                </svg>
                                                {{ $gender }}
                                            </div>

                                            <div class="flex items-center text-xs text-gray-500">
                                                <svg class="mr-1.5 h-3.5 w-3.5 flex-shrink-0 text-gray-400"
                                                     fill="none"
                                                     stroke="currentColor"
                                                     viewBox="0 0 24 24">
                                                    <path stroke-linecap="round"
                                                          stroke-linejoin="round"
                                                          stroke-width="2"
                                                          d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2z" />
                                                </svg>
                                                {{ $party->dob?->format('M j, Y') ?? 'N/A' }}
                                            </div>

                                            <div class="flex items-center text-xs text-gray-500">
                                                <svg class="mr-1.5 h-3.5 w-3.5 flex-shrink-0 text-gray-400"
                                                     fill="none"
                                                     stroke="currentColor"
                                                     viewBox="0 0 24 24">
                                                    <path stroke-linecap="round"
                                                          stroke-linejoin="round"
                                                          stroke-width="2"
                                                          d="M3 7h6v10H3zM15 7h6v10h-6z" />
                                                </svg>
                                                {{ $division }}
                                            </div>

                                            @if ($party->offences->count() > 0)
                                                <div class="mt-2 text-xs text-gray-600">
                                                    <span class="font-medium">Offences:</span>
                                                    {{ \Illuminate\Support\Str::of($offencesList)->limit(50) }}
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <!-- Actions -->
                                <div class="ml-2">
                                    <x-dropdown>
                                        <x-slot name="trigger">
                                            <button class="p-1 text-gray-400 hover:text-gray-600 focus:outline-none">
                                                <x-icon name="ellipsis-vertical"
                                                        size="5" />
                                            </button>
                                        </x-slot>
                                        <x-dropdown.item wire:navigate
                                                         href="{{ route('parties.detail', ['id' => $party->id]) }}"
                                                         icon="eye"
                                                         label="View" />
                                        {{-- @can('create party')
                                            <x-dropdown.item x-on:click="$dispatch('show-edit-party', { partyId: {{ $party->id }} })"
                                                             icon="pencil"
                                                             label="Edit" />
                                        @endcan --}}
                                    </x-dropdown>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                @if ($this->parties->hasPages())
                    <div class="border-t border-gray-200 px-4 py-3">
                        {{ $this->parties->links() }}
                    </div>
                @endif
                </ul>
            </div>
        </div>
    </div>
