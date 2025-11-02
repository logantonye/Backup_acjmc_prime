<div class="flex h-full flex-col gap-4 p-4 md:gap-6 md:p-6">
    <div class="lex-col flex gap-6">
        <div class="flox-col flex w-full gap-6">
            <div class="h-max w-full bg-white shadow">
                <div class="border-b-2 border-gray-300 p-4">
                    <div class="mb-4 flex flex-wrap items-center justify-between gap-4">
                        <div class="flex items-center justify-between">
                            <h3 class="text-xl">All Cases</h3>
                        </div>
                    </div>
                    <div class="flex justify-between gap-4">
                        <div class="flex items-center gap-4">
                            <div class="relative w-full md:w-max">
                                <input type="text"
                                       wire:model.live.debounce.300ms="search"
                                       class="w-full rounded-lg border-2 border-gray-300 px-4 py-2 pr-10 focus:border-blue-900 focus:outline-none md:w-80"
                                       placeholder="Search Cases..."
                                       value="">
                                <div class="absolute right-3 top-0 flex h-full items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg"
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
                                    @if (
                                        $selectedCategory !== 'all' ||
                                            $selectedStatus !== 'all' ||
                                            $selectedBailStatus !== 'all' ||
                                            $selectedOwner !== 'all')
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
                                        <!-- Category Filter -->
                                        <div>
                                            <label class="mb-1 block text-sm font-medium text-gray-700">Category</label>
                                            <select wire:model.live="selectedCategory"
                                                    class="w-full rounded border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                                                <option value="all">All Categories</option>
                                                @foreach ($this->categories as $category)
                                                    <option value="{{ $category->name }}">{{ $category->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <!-- Status Filter -->
                                        <div>
                                            <label class="mb-1 block text-sm font-medium text-gray-700">Case
                                                Status</label>
                                            <select wire:model.live="selectedStatus"
                                                    class="w-full rounded border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                                                <option value="all">All Statuses</option>
                                                @foreach ($this->statuses as $status)
                                                    <option value="{{ $status->name }}">{{ $status->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <!-- Bail Status Filter -->
                                        <div>
                                            <label class="mb-1 block text-sm font-medium text-gray-700">Bail
                                                Status</label>
                                            <select wire:model.live="selectedBailStatus"
                                                    class="w-full rounded border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                                                <option value="all">All Bail Statuses</option>
                                                @foreach ($this->bailStatuses as $bailStatus)
                                                    <option value="{{ $bailStatus->name }}">{{ $bailStatus->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <!-- Owner Filter -->
                                        <div>
                                            <label class="mb-1 block text-sm font-medium text-gray-700">Court
                                                Name</label>
                                            <select wire:model.live="selectedOwner"
                                                    class="w-full rounded border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500">
                                                <option value="all">All Courts</option>
                                                @foreach ($this->owners as $owner)
                                                    <option value="{{ $owner['value'] }}">{{ $owner['label'] }}</option>
                                                @endforeach
                                            </select>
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
                        @if (auth()->user()->can('create case'))
                            <a class="flex items-center gap-2 rounded-full bg-blue-950 py-2 pl-2 pr-2 text-white md:gap-3 md:rounded-lg md:pl-4 md:pr-8 md:font-semibold"
                               wire:navigate
                               href="{{ route('cases.create') }}">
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
                                <span class="hidden md:inline">Create New Case</span>
                            </a>
                        @endif
                    </div>
                    {{-- <div class="mt-4 flex flex-col gap-4">
                        <!-- Results Summary -->
                        <div class="text-sm text-gray-600">
                            Showing {{ $this->cases->count() }} of {{ $this->cases->total() }} cases
                            @if ($this->search)
                                (filtered by: "{{ $this->search }}")
                            @endif
                        </div>
                    </div> --}}
                </div>
                <div class="relative">
                    <!-- Desktop Table View (hidden on mobile) -->
                    <div class="hidden md:block">
                        <!-- Header Row -->
                        <div class="grid grid-cols-9 gap-4 bg-gray-50 px-4 py-3 text-sm font-semibold text-gray-700">
                            <div class="flex items-center justify-center">
                                <!-- Icon column -->
                            </div>
                            <div class="flex items-center">
                                <button wire:click="sortBy('magistrate_name')"
                                        class="flex items-center gap-1 hover:text-blue-600">
                                    Charge Number
                                    @if ($sortBy === 'magistrate_name')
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
                            <div>Parties(s)</div>
                            <div class="flex items-center">
                                <button wire:click="sortBy('filled_at')"
                                        class="flex items-center gap-1 hover:text-blue-600">
                                    Alleged Offences
                                    @if ($sortBy === 'filled_at')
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
                            <div>Category</div>
                            <div>Case Status</div>
                            <div>Bail Status</div>
                            <div>Quarter Covered</div>
                            <div class="flex items-center justify-center">
                                <!-- Actions column -->
                            </div>
                        </div>

                        <!-- Data Rows -->
                        <div class="divide-y divide-gray-100 bg-white">
                            @foreach ($this->cases as $case)
                                <div
                                     class="grid grid-cols-9 gap-4 px-4 py-3 text-sm transition-colors hover:bg-gray-50">
                                    <div class="flex items-center justify-center">
                                        <a class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-100 text-blue-900"
                                           wire:navigate
                                           href="{{ route('case.detail', ['id' => $case->id]) }}">
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                 viewBox="0 0 24 24"
                                                 fill="currentColor"
                                                 aria-hidden="true"
                                                 data-slot="icon"
                                                 class="h-5">
                                                <path
                                                      d="M5.625 1.5c-1.036 0-1.875.84-1.875 1.875v17.25c0 1.035.84 1.875 1.875 1.875h12.75c1.035 0 1.875-.84 1.875-1.875V12.75A3.75 3.75 0 0 0 16.5 9h-1.875a1.875 1.875 0 0 1-1.875-1.875V5.25A3.75 3.75 0 0 0 9 1.5H5.625Z">
                                                </path>
                                                <path
                                                      d="M12.971 1.816A5.23 5.23 0 0 1 14.25 5.25v1.875c0 .207.168.375.375.375H16.5a5.23 5.23 0 0 1 3.434 1.279 9.768 9.768 0 0 0-6.963-6.963Z">
                                                </path>
                                            </svg>
                                        </a>
                                    </div>
                                    <div class="flex items-center">{{ $case->charge_number }}</div>
                                    @php
                                        $partyNames = $case->parties->map->fullName()->filter()->implode(', ');
                                    @endphp
                                    <div class="flex items-center">
                                        {{ $partyNames !== '' ? Str::of($partyNames)->limit(30) : 'N/A' }}
                                    </div>
                                    <div class="flex items-center">
                                        {{ Str::of(implode(', ', $case->offences->pluck('name')->toArray()))->substr(0, 30) }}...
                                    </div>
                                    <div class="flex items-center">{{ $case->category?->name }}</div>
                                    <div class="flex items-center">{{ $case->status?->name }}</div>
                                    <div class="flex items-center">{{ $case->bailStatus?->name }}</div>
                                    <div class="flex items-center">
                                        {{ $case->quarter?->name }}
                                    </div>
                                    <div class="flex items-center justify-center">
                                        <x-dropdown>
                                            <x-slot name="trigger">
                                                <x-icon name="ellipsis-vertical"
                                                        size="10" />
                                            </x-slot>
                                            <x-dropdown.item wire:navigate
                                                             href="{{ route('case.detail', ['id' => $case->id]) }}"
                                                             icon="eye"
                                                             label="View" />
                                            @can('create case')
                                                <x-dropdown.item x-on:click="$dispatch('show-edit-case', { caseId: {{ $case->id }} })"
                                                                 icon="pencil"
                                                                 label="Edit" />
                                            @endcan
                                        </x-dropdown>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Mobile Card View (visible on mobile) -->
                    <div class="divide-y divide-gray-200 md:hidden">
                        @foreach ($this->cases as $case)
                            <div class="p-4 transition-colors hover:bg-gray-50">
                                <div class="flex items-start justify-between">
                                    <div class="flex items-start space-x-3">
                                        <!-- Icon -->
                                        <a class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-blue-100 text-blue-900"
                                           wire:navigate
                                           href="{{ route('case.detail', ['id' => $case->id]) }}">
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                 viewBox="0 0 24 24"
                                                 fill="currentColor"
                                                 aria-hidden="true"
                                                 data-slot="icon"
                                                 class="h-6">
                                                <path
                                                      d="M5.625 1.5c-1.036 0-1.875.84-1.875 1.875v17.25c0 1.035.84 1.875 1.875 1.875h12.75c1.035 0 1.875-.84 1.875-1.875V12.75A3.75 3.75 0 0 0 16.5 9h-1.875a1.875 1.875 0 0 1-1.875-1.875V5.25A3.75 3.75 0 0 0 9 1.5H5.625Z">
                                                </path>
                                                <path
                                                      d="M12.971 1.816A5.23 5.23 0 0 1 14.25 5.25v1.875c0 .207.168.375.375.375H16.5a5.23 5.23 0 0 1 3.434 1.279 9.768 9.768 0 0 0-6.963-6.963Z">
                                                </path>
                                            </svg>
                                        </a>

                                        <!-- Main Info -->
                                        <div class="min-w-0 flex-1">
                                            <p class="text-sm font-semibold text-gray-900">
                                                {{ $case->charge_number }}
                                            </p>

                                            <div class="mt-2 space-y-1">
                                                @if ($case->parties->count() > 0)
                                                    <div class="flex items-start text-xs text-gray-500">
                                                        <svg class="mr-1.5 h-3.5 w-3.5 flex-shrink-0 text-gray-400"
                                                             fill="none"
                                                             stroke="currentColor"
                                                             viewBox="0 0 24 24">
                                                            <path stroke-linecap="round"
                                                                  stroke-linejoin="round"
                                                                  stroke-width="2"
                                                                  d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                                        </svg>
                                                        @php
                                                            $partyNames = $case->parties->map
                                                                ->fullName()
                                                                ->filter()
                                                                ->implode(', ');
                                                        @endphp
                                                        <span
                                                              class="break-words">{{ $partyNames !== '' ? $partyNames : 'N/A' }}</span>
                                                    </div>
                                                @endif

                                                @if ($case->offences->count() > 0)
                                                    <div class="flex items-start text-xs text-gray-500">
                                                        <svg class="mr-1.5 h-3.5 w-3.5 flex-shrink-0 text-gray-400"
                                                             fill="none"
                                                             stroke="currentColor"
                                                             viewBox="0 0 24 24">
                                                            <path stroke-linecap="round"
                                                                  stroke-linejoin="round"
                                                                  stroke-width="2"
                                                                  d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                        </svg>
                                                        <span
                                                              class="break-words">{{ implode(', ', $case->offences->pluck('name')->toArray()) }}</span>
                                                    </div>
                                                @endif

                                                @if ($case->quarter?->name)
                                                    <div class="flex items-center text-xs text-gray-500">
                                                        <svg class="mr-1.5 h-3.5 w-3.5 flex-shrink-0 text-gray-400"
                                                             fill="none"
                                                             stroke="currentColor"
                                                             viewBox="0 0 24 24">
                                                            <path stroke-linecap="round"
                                                                  stroke-linejoin="round"
                                                                  stroke-width="2"
                                                                  d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                        </svg>
                                                        {{ $case->quarter->name }}
                                                    </div>
                                                @endif

                                                <div class="mt-2 flex flex-wrap gap-1">
                                                    @if ($case->category?->name)
                                                        <span
                                                              class="inline-flex items-center rounded-full bg-blue-100 px-2 py-0.5 text-xs font-medium text-blue-800">
                                                            {{ $case->category->name }}
                                                        </span>
                                                    @endif
                                                    @if ($case->status?->name)
                                                        <span
                                                              class="inline-flex items-center rounded-full bg-gray-100 px-2 py-0.5 text-xs font-medium text-gray-800">
                                                            {{ $case->status->name }}
                                                        </span>
                                                    @endif
                                                    @if ($case->bailStatus?->name)
                                                        <span
                                                              class="inline-flex items-center rounded-full bg-amber-100 px-2 py-0.5 text-xs font-medium text-amber-800">
                                                            {{ $case->bailStatus->name }}
                                                        </span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Actions -->
                                    <div class="ml-2">
                                        <x-dropdown>
                                            <x-slot name="trigger">
                                                <button
                                                        class="p-1 text-gray-400 hover:text-gray-600 focus:outline-none">
                                                    <x-icon name="ellipsis-vertical"
                                                            size="5" />
                                                </button>
                                            </x-slot>
                                            <x-dropdown.item wire:navigate
                                                             href="{{ route('case.detail', ['id' => $case->id]) }}"
                                                             icon="eye"
                                                             label="View" />
                                            @can('create case')
                                                <x-dropdown.item x-on:click="$dispatch('show-edit-case', { caseId: {{ $case->id }} })"
                                                                 icon="pencil"
                                                                 label="Edit" />
                                            @endcan
                                        </x-dropdown>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Pagination -->
                @if ($this->cases->hasPages())
                    <div class="border-t border-gray-200 px-4 py-3">
                        {{ $this->cases->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
