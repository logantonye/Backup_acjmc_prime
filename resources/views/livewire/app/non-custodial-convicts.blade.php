<div class="flex h-full flex-col gap-4 p-4 md:gap-6 md:p-6">
    <div class="flex flex-col gap-6">
        <div class="relative h-max bg-white shadow md:col-span-2">
            <div class="border-b-2 border-gray-300 p-4">
                <div class="flex items-center justify-between">
                    <h3>Non Custodial Convicts</h3>
                    @can('create non custodial convict')
                        <button x-on:click="$dispatch('show-create-non-custodial-convict')"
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
                                <!-- Loading spinner for search -->
                                <div wire:loading
                                     wire:target="search"
                                     class="h-4 w-4 animate-spin rounded-full border-2 border-blue-600 border-t-transparent">
                                </div>
                                <!-- Search icon -->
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
                                @if (
                                    $statusFilter !== 'all' ||
                                        $categoryFilter !== 'all' ||
                                        $genderFilter !== 'all' ||
                                        $releaseFilter !== 'all' ||
                                        $startDate ||
                                        $endDate)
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

                                    <!-- Gender and Release Filters in Grid -->
                                    <div class="grid grid-cols-2 gap-3">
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

                                        <div>
                                            <label class="mb-1 block text-sm font-medium text-gray-700">Release
                                                Status</label>
                                            <select wire:model.live="releaseFilter"
                                                    class="w-full rounded border border-gray-300 px-3 py-2 text-sm focus:border-blue-500 focus:ring-1 focus:ring-blue-500"
                                                    wire:loading.class="border-blue-300"
                                                    wire:target="releaseFilter">
                                                <option value="all">All</option>
                                                <option value="released">Released</option>
                                                <option value="not_released">Still Incarcerated</option>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Clear Filters Button -->
                                    @if (
                                        $search ||
                                            $statusFilter !== 'all' ||
                                            $categoryFilter !== 'all' ||
                                            $genderFilter !== 'all' ||
                                            $releaseFilter !== 'all' ||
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
                    @if (auth()->user()->can('create non custodial convict'))
                        <button x-on:click="$dispatch('show-create-non-custodial-convict')"
                                class="hidden items-center gap-3 rounded-full bg-blue-950 p-2 pl-4 pr-8 font-semibold text-white md:flex"><svg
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
                            </svg>Add New Convict
                        </button>
                    @endif
                    @can('generate non custodial convicts report')
                        <a href="{{ route('non-custodial-convicts.report') }}"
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

                <!-- Results Counter -->
                {{-- @if ($this->convicts->total() > 0)
                    <div class="mt-4 px-4 py-2">
                        <p class="text-sm text-gray-600">
                            Showing {{ $this->convicts->firstItem() }} to {{ $this->convicts->lastItem() }}
                            of {{ $this->convicts->total() }} inmates
                        </p>
                    </div>
                @endif --}}
            </div>
            <ul class="">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="">
                            <tr>
                                <th class="w-12 whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700">S/N
                                </th>
                                <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700"></th>
                                <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700">Full Name
                                </th>
                                <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700">Gender
                                </th>
                                <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700">Date of
                                    Conviction</th>
                                <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700">
                                    Offence(s)
                                </th>
                                <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700">Date of
                                    Completion of Sentence</th>
                                <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700">Category
                                </th>
                                <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700">Status
                                </th>
                                <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 bg-white"
                               wire:loading.class="opacity-50"
                               wire:target="search,statusFilter,categoryFilter,genderFilter,releaseFilter,startDate,endDate">
                            @forelse ($this->convicts as $convict)
                                <tr class="transition-colors hover:bg-gray-50">
                                    <td class="whitespace-nowrap px-4 py-3">{{ $convict->id }}
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3">
                                        <a class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-blue-100 text-blue-900"
                                           wire:navigate
                                           href="{{ route('non-custodial-convicts.detail', ['id' => $convict->id]) }}">
                                            @if ($convict->image)
                                                <x-avatar sm
                                                          primary
                                                          :src="$convict->image->file()" />
                                            @else
                                                <x-avatar sm
                                                          :label="$convict->initials()" />
                                            @endif
                                        </a>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3">
                                        <div class="font-medium">{{ $convict->name }}</div>
                                        <div class="text-xs text-gray-500">{{ $convict->custody_number }}</div>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3">{{ ucfirst($convict->gender ?? 'N/A') }}
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3">
                                        {{ $convict->admitted_at?->format('M j, Y') ?? 'N/A' }}
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3">
                                        @if ($convict->offences->count() > 0)
                                            <div class="max-w-xs truncate"
                                                 title="{{ $convict->offences->pluck('name')->implode(', ') }}">
                                                {{ substr($convict->offences->pluck('name')->implode(', '), 0, 30) }}
                                                @if (strlen($convict->offences->pluck('name')->implode(', ')) > 30)
                                                    ...
                                                @endif
                                            </div>
                                        @else
                                            <span class="text-gray-500">No offences</span>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3">
                                        @if ($convict->released_at)
                                            <span
                                                  class="inline-flex rounded-full bg-green-100 px-2 py-1 text-xs font-medium text-green-800">
                                                {{ $convict->released_at->format('M j, Y') }}
                                            </span>
                                        @else
                                            <span
                                                  class="inline-flex rounded-full bg-orange-100 px-2 py-1 text-xs font-medium text-orange-800">
                                                Still Incarcerated
                                            </span>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3">
                                        <span
                                              class="inline-flex rounded-full bg-blue-100 px-2 py-1 text-xs font-medium text-blue-800">
                                            {{ $convict->category->name }}
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3">
                                        <span
                                              class="inline-flex rounded-full bg-gray-100 px-2 py-1 text-xs font-medium text-gray-800">
                                            {{ $convict->status->name }}
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3">
                                        <x-dropdown>
                                            <x-slot name="trigger">
                                                <x-icon name="ellipsis-vertical"
                                                        size="10" />
                                            </x-slot>
                                            <x-dropdown.item wire:navigate
                                                             href="{{ route('non-custodial-convicts.detail', ['id' => $convict->id]) }}"
                                                             icon="eye"
                                                             label="View Details" />
                                        </x-dropdown>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8"
                                        class="px-4 py-8 text-center text-gray-500">
                                        @if (
                                            $search ||
                                                $statusFilter !== 'all' ||
                                                $categoryFilter !== 'all' ||
                                                $genderFilter !== 'all' ||
                                                $releaseFilter !== 'all' ||
                                                $startDate ||
                                                $endDate)
                                            No convicts found matching your filters.
                                        @else
                                            No convicts found.
                                        @endif
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </ul>

            <!-- Pagination -->
            @if ($this->convicts->hasPages())
                <div class="border-t border-gray-200 px-4 py-3">
                    {{ $this->convicts->links() }}
                </div>
            @endif
        </div>
    </div>

    <!-- Loading indicator -->
    <div wire:loading
         wire:target="search,statusFilter,categoryFilter,genderFilter,releaseFilter,startDate,endDate"
         class="z-4 absolute inset-x-0 top-0 flex items-center justify-center bg-blue-50 bg-opacity-90 py-2">
        <div class="flex items-center space-x-2 rounded-md bg-white px-3 py-2 shadow-sm">
            <div class="h-4 w-4 animate-spin rounded-full border-2 border-blue-600 border-t-transparent"></div>
            <span class="text-sm font-medium text-blue-600">Filtering inmates...</span>
        </div>
    </div>
</div>
