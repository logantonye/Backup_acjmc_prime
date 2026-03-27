<div class="flex h-full flex-col gap-4 p-4 md:gap-6 md:p-6">
    <div class="flex flex-col gap-6">
        <div class="relative h-max bg-white shadow md:col-span-2">
            <div class="border-b-2 border-gray-300 p-4">
                <div class="flex items-center justify-between">
                    <h3>All Inmates</h3>
                    @can('create inmate')
                        <button x-on:click="$dispatch('show-create-inmate')"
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
                    @endcan
                </div>
                <div class="mt-4 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                    <div class="flex flex-col gap-4 md:flex-row md:items-center">
                        <div class="relative w-full md:w-max">
                            <input type="text"
                                   wire:model.live="search"
                                   class="w-full rounded border-2 p-2 pr-10 md:w-80"
                                   wire:loading.class="border-blue-300"
                                   wire:target="search"
                                   placeholder="Search by name, custody number, or charge number...">
                            <div class="absolute right-0 top-0 flex h-full items-center pr-3">
                                <div wire:loading
                                     wire:target="search"
                                     class="h-4 w-4 animate-spin rounded-full border-2 border-blue-600 border-t-transparent">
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
                                @if ($statusFilter !== 'all' || $categoryFilter !== 'all' || $genderFilter !== 'all' || $startDate || $endDate)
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
                                    <!-- Status Filter -->
                                    <div>
                                        <label class="mb-1 block text-sm font-medium text-gray-700">Status</label>
                                        <select wire:model.live="statusFilter"
                                                class="w-full rounded border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500"
                                                wire:loading.class="border-blue-300"
                                                wire:target="statusFilter">
                                            <option value="all">All Statuses</option>
                                            @foreach ($this->statuses as $status)
                                                <option value="{{ $status->id }}">{{ $status->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <!-- Category Filter -->
                                    <div>
                                        <label class="mb-1 block text-sm font-medium text-gray-700">Category</label>
                                        <select wire:model.live="categoryFilter"
                                                class="w-full rounded border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500"
                                                wire:loading.class="border-blue-300"
                                                wire:target="categoryFilter">
                                            <option value="all">All Categories</option>
                                            @foreach ($this->categories as $category)
                                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div>
                                        <label class="mb-1 block text-sm font-medium text-gray-700">Gender</label>
                                        <select wire:model.live="genderFilter"
                                                class="w-full rounded border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500"
                                                wire:loading.class="border-blue-300"
                                                wire:target="genderFilter">
                                            <option value="all">All Genders</option>
                                            @foreach ($this->genders as $gender)
                                                <option value="{{ $gender }}">{{ ucfirst($gender) }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <!-- Clear Filters Button -->
                                    @if (
                                        $search ||
                                            $statusFilter !== 'all' ||
                                            $categoryFilter !== 'all' ||
                                            $genderFilter !== 'all' ||
                                            $startDate ||
                                            $endDate)
                                        <div class="border-t border-gray-200 pt-3">
                                            <button wire:click="clearFilters"
                                                    @click="showFilters = false"
                                                    class="w-full rounded bg-gray-500 px-3 py-2 text-sm text-white hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-500">
                                                Clear All Filters
                                            </button>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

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
                                 class="absolute left-0 top-full z-10 mt-2 w-72 rounded-lg border border-gray-200 bg-white p-4 shadow-lg"
                                 style="display: none;">
                                <div class="space-y-3 text-sm text-gray-600">
                                    <div class="flex flex-col gap-1">
                                        <span class="text-xs font-semibold uppercase tracking-wide">Start Date</span>
                                        <input type="date"
                                               wire:model.live="startDate"
                                               class="rounded border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none"
                                               max="{{ $endDate ?? now()->toDateString() }}">
                                    </div>
                                    <div class="flex flex-col gap-1">
                                        <span class="text-xs font-semibold uppercase tracking-wide">End Date</span>
                                        <input type="date"
                                               wire:model.live="endDate"
                                               class="rounded border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none"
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
                    @if (auth()->user()->can('create inmate'))
                        <button x-on:click="$dispatch('show-create-inmate')"
                                class="hidden items-center gap-3 rounded-full bg-blue-950 p-3 pl-4 pr-8 font-semibold text-white md:flex">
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
                            Add Inmate
                        </button>
                    @endif
                    @can('generate inmates report')
                        <a href="{{ route('inmates.report') }}"
                           wire:navigate
                           class="flex h-max items-center gap-3 rounded-full bg-blue-950 p-2 font-semibold text-white md:h-auto md:pl-4 md:pr-8">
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
                            <span class="hidden md:block">Generate Report</span>
                        </a>
                    @endcan
                </div>
            </div>

            <!-- Desktop Table View (hidden on mobile) -->
            <div class="hidden md:block">
                <!-- Table Header (Fixed) -->
                <div class="border-b border-gray-200 bg-gray-50">
                    <div class="grid grid-cols-12 gap-4 px-4 py-3 text-left text-sm font-semibold text-gray-700">
                        <div class="col-span-1">S/N</div>
                        <div class="col-span-1">Photo</div>
                        <div class="col-span-2">Full Name</div>
                        <div class="col-span-1">Gender</div>
                        <div class="col-span-1">Admission</div>
                        <div class="col-span-2">Offence(s)</div>
                        <div class="col-span-1">Release</div>
                        <div class="col-span-1">Category</div>
                        <div class="col-span-1">Status</div>
                        <div class="col-span-1">Actions</div>
                    </div>
                </div>

                <!-- Table Body (Card-based but looks like table) -->
                <div class="divide-y divide-gray-100"
                     wire:loading.class="opacity-50"
                     wire:target="search,statusFilter,categoryFilter,genderFilter,startDate,endDate">
                    @forelse ($this->inmates as $inmate)
                        <div class="grid grid-cols-12 gap-4 px-4 py-3 transition-colors hover:bg-gray-50">
                            <!-- S/N -->
                            <div class="col-span-1 flex items-center text-sm">
                                {{ $inmate->id }}
                            </div>

                            <!-- Photo -->
                            <div class="col-span-1 flex items-center">
                                <a class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-blue-100 text-blue-900"
                                   wire:navigate
                                   href="{{ route('inmates.detail', ['id' => $inmate->id]) }}">
                                    @if ($inmate->image)
                                        <x-avatar sm
                                                  primary
                                                  :src="$inmate->image->file()" />
                                    @else
                                        <x-avatar sm
                                                  :label="$inmate->initials()" />
                                    @endif
                                </a>
                            </div>

                            <!-- Full Name -->
                            <div class="col-span-2 flex flex-col justify-center">
                                <div class="text-sm font-medium text-gray-900">{{ $inmate->name }}</div>
                                <div class="text-xs text-gray-500">{{ $inmate->custody_number }}</div>
                            </div>

                            <!-- Gender -->
                            <div class="col-span-1 flex items-center text-sm text-gray-700">
                                {{ ucfirst($inmate->gender ?? 'N/A') }}
                            </div>

                            <!-- Admission Date -->
                            <div class="col-span-1 flex items-center text-sm text-gray-700">
                                {{ $inmate->admitted_at?->format('M j, Y') ?? 'N/A' }}
                            </div>

                            <!-- Offences -->
                            <div class="col-span-2 flex items-center">
                                @if ($inmate->offences->count() > 0)
                                    <div class="max-w-full truncate text-sm text-gray-700"
                                         title="{{ $inmate->offences->pluck('name')->implode(', ') }}">
                                        {{ substr($inmate->offences->pluck('name')->implode(', '), 0, 40) }}
                                        @if (strlen($inmate->offences->pluck('name')->implode(', ')) > 40)
                                            ...
                                        @endif
                                    </div>
                                @else
                                    <span class="text-sm text-gray-500">No offences</span>
                                @endif
                            </div>

                            <!-- Release Date -->
                            <div class="col-span-1 flex items-center">
                                @if ($inmate->released_at)
                                    <span
                                          class="inline-flex rounded-full bg-green-100 px-2 py-1 text-xs font-medium text-green-800">
                                        {{ $inmate->released_at->format('M j, Y') }}
                                    </span>
                                @else
                                    <span
                                          class="inline-flex rounded-full bg-orange-100 px-2 py-1 text-xs font-medium text-orange-800">
                                        Still Incarcerated
                                    </span>
                                @endif
                            </div>

                            <!-- Category -->
                            <div class="col-span-1 flex items-center">
                                <span
                                      class="inline-flex rounded-full bg-blue-100 px-2 py-1 text-xs font-medium text-blue-800">
                                    {{ $inmate->category->name }}
                                </span>
                            </div>

                            <!-- Status -->
                            <div class="col-span-1 flex items-center">
                                <span
                                      class="inline-flex rounded-full bg-gray-100 px-2 py-1 text-xs font-medium text-gray-800">
                                    {{ $inmate->status->name }}
                                </span>
                            </div>

                            <!-- Actions Dropdown -->
                            <div class="col-span-1 flex items-center">
                                <x-dropdown>
                                    <x-slot name="trigger">
                                        <x-icon name="ellipsis-vertical"
                                                size="10" />
                                    </x-slot>
                                    <x-dropdown.item wire:navigate
                                                     href="{{ route('inmates.detail', ['id' => $inmate->id]) }}"
                                                     icon="eye"
                                                     label="View Details" />
                                    @if (auth()->user()->can('create inmate'))
                                        <x-dropdown.item wire:click="$dispatch('edit-inmate', {inmateId: {{ $inmate->id }}})"
                                                         icon="pencil-square"
                                                         label="Edit Inmate" />
                                    @endif
                                </x-dropdown>
                            </div>
                        </div>
                    @empty
                        <div class="px-4 py-8 text-center text-gray-500">
                            @if (
                                $search ||
                                    $statusFilter !== 'all' ||
                                    $categoryFilter !== 'all' ||
                                    $genderFilter !== 'all' ||
                                    $startDate ||
                                    $endDate)
                                No inmates found matching your filters.
                            @else
                                No inmates found.
                            @endif
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Mobile Card View (visible on mobile) -->
            <div class="divide-y divide-gray-200 md:hidden"
                 wire:loading.class="opacity-50"
                 wire:target="search,statusFilter,categoryFilter,genderFilter,startDate,endDate">
                @forelse ($this->inmates as $inmate)
                    <div class="p-4 transition-colors hover:bg-gray-50">
                        <div class="flex items-start justify-between">
                            <div class="flex items-start space-x-3">
                                <!-- Avatar -->
                                <a class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-blue-100 text-blue-900"
                                   wire:navigate
                                   href="{{ route('inmates.detail', ['id' => $inmate->id]) }}">
                                    @if ($inmate->image)
                                        <x-avatar md
                                                  primary
                                                  :src="$inmate->image->file()" />
                                    @else
                                        <x-avatar md
                                                  :label="$inmate->initials()" />
                                    @endif
                                </a>

                                <!-- Main Info -->
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center space-x-2">
                                        <p class="text-sm font-semibold text-gray-900">
                                            {{ $inmate->name }}
                                        </p>
                                    </div>

                                    <p class="mt-1 text-xs text-gray-500">{{ $inmate->custody_number }}</p>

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
                                            {{ ucfirst($inmate->gender ?? 'N/A') }}
                                        </div>

                                        @if ($inmate->admitted_at)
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
                                                Admitted {{ $inmate->admitted_at->format('M j, Y') }}
                                            </div>
                                        @endif
                                    </div>

                                    <div class="mt-2 flex flex-wrap gap-1">
                                        <span
                                              class="inline-flex items-center rounded-full bg-blue-100 px-2 py-0.5 text-xs font-medium text-blue-800">
                                            {{ $inmate->category->name }}
                                        </span>
                                        <span
                                              class="inline-flex items-center rounded-full bg-gray-100 px-2 py-0.5 text-xs font-medium text-gray-800">
                                            {{ $inmate->status->name }}
                                        </span>
                                        @if ($inmate->released_at)
                                            <span
                                                  class="inline-flex items-center rounded-full bg-green-100 px-2 py-0.5 text-xs font-medium text-green-800">
                                                Released {{ $inmate->released_at->format('M j, Y') }}
                                            </span>
                                        @else
                                            <span
                                                  class="inline-flex items-center rounded-full bg-orange-100 px-2 py-0.5 text-xs font-medium text-orange-800">
                                                Incarcerated
                                            </span>
                                        @endif
                                    </div>

                                    @if ($inmate->offences->count() > 0)
                                        <div class="mt-2 text-xs text-gray-600">
                                            <span class="font-medium">Offences:</span>
                                            {{ substr($inmate->offences->pluck('name')->implode(', '), 0, 50) }}
                                            @if (strlen($inmate->offences->pluck('name')->implode(', ')) > 50)
                                                ...
                                            @endif
                                        </div>
                                    @endif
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
                                                     href="{{ route('inmates.detail', ['id' => $inmate->id]) }}"
                                                     icon="eye"
                                                     label="View Details" />
                                    @if (auth()->user()->can('create inmate'))
                                        <x-dropdown.item wire:click="$dispatch('edit-inmate', {inmateId: {{ $inmate->id }}})"
                                                         icon="pencil-square"
                                                         label="Edit Inmate" />
                                    @endif
                                </x-dropdown>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-gray-500">
                        @if (
                            $search ||
                                $statusFilter !== 'all' ||
                                $categoryFilter !== 'all' ||
                                $genderFilter !== 'all' ||
                                $startDate ||
                                $endDate)
                            No inmates found matching your filters.
                        @else
                            No inmates found.
                        @endif
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            @if ($this->inmates->hasPages())
                <div class="border-t border-gray-200 px-4 py-3">
                    {{ $this->inmates->links() }}
                </div>
            @endif
        </div>
    </div>

    <!-- Loading indicator -->
    <div wire:loading
         wire:target="search,statusFilter,categoryFilter,genderFilter,startDate,endDate"
         class="z-4 absolute inset-x-0 top-0 flex items-center justify-center bg-blue-50 bg-opacity-90 py-2">
        <div class="flex items-center space-x-2 rounded-md bg-white px-3 py-2 shadow-sm">
            <div class="h-4 w-4 animate-spin rounded-full border-2 border-blue-600 border-t-transparent"></div>
            <span class="text-sm font-medium text-blue-600">Filtering inmates...</span>
        </div>
    </div>

    <!-- Edit Inmate Modal -->
    @if (auth()->user()->can('create inmate'))
        <livewire:app.inmates.edit />
    @endif
</div>
