<div class="flex h-full flex-col gap-4 p-4 md:gap-6 md:p-6">
    <div class="grid gap-6 md:grid-cols-3">
        <div class="h-max bg-white shadow md:col-span-2">
            <div class="border-b-2 border-gray-300 p-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-4 text-gray-500">
<<<<<<< HEAD
                        @php
                            $label = match(auth()->user()->roles->first()->name) {
                                'chief-judge' => 'All Court',
                                'chief-registrar' => 'Courts/Magisterial Districts',
                                'attorney-general' => 'Departments',
                                'commissioner' => 'Divisions / Teams',
                                default => 'Divisions / Department',
                            };
                        @endphp
                        <h3 class="cursor-pointer">{{ $label }}</h3>
=======
                        <h3 class="cursor-pointer">Divisions / Departments</h3>
>>>>>>> main
                    </div>
                    <div class="text-sm text-gray-500">
                        @if ($search || $roleFilter)
                            <span wire:loading.remove
                                  wire:target="search,roleFilter">
                                {{ $this->divisions->total() }} result(s) found
                            </span>
                            <span wire:loading
                                  wire:target="search,roleFilter"
                                  class="flex items-center gap-2">
                                <svg class="h-4 w-4 animate-spin text-gray-400"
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
                                Searching...
                            </span>
                        @else
                            Total: {{ $this->divisions->total() }} divisions
                        @endif
                    </div>
                </div>
                <div class="mt-4 flex justify-between">
                    <div class="relative w-full md:w-max">
                        <input type="text"
                               wire:model.live.debounce.300ms="search"
                               wire:keydown.escape="$set('search', '')"
                               class="w-full rounded-lg border-2 py-2 pl-4 pr-20 focus:border-blue-500 focus:ring-2 focus:ring-blue-500 md:w-80"
                               placeholder="Search by Name, Division, Phone, Email..."
                               value="">

                        <!-- Clear search button -->
                        @if ($search)
                            <button wire:click="$set('search', '')"
                                    class="absolute right-10 top-1/2 -translate-y-1/2 transform text-gray-400 hover:text-gray-600">
                                <svg class="h-4 w-4"
                                     fill="currentColor"
                                     viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                          d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                          clip-rule="evenodd"></path>
                                </svg>
                            </button>
                        @endif

                        <!-- Search icon -->
                        <div class="absolute right-0 top-0 flex aspect-square h-full items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 viewBox="0 0 24 24"
                                 fill="currentColor"
                                 aria-hidden="true"
                                 data-slot="icon"
                                 class="h-6 bg-white text-gray-400">
                                <path fill-rule="evenodd"
                                      d="M10.5 3.75a6.75 6.75 0 1 0 0 13.5 6.75 6.75 0 0 0 0-13.5ZM2.25 10.5a8.25 8.25 0 1 1 14.59 5.28l4.69 4.69a.75.75 0 1 1-1.06 1.06l-4.69-4.69A8.25 8.25 0 0 1 2.25 10.5Z"
                                      clip-rule="evenodd"></path>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
            <div class="flex w-full flex-col divide-y divide-gray-300 p-4">
                @forelse ($this->divisions as $division)
                    <x-division.division-list :division="$division" />
                @empty
                    <div class="flex flex-col items-center justify-center py-12 text-gray-500">
                        <svg class="mb-4 h-16 w-16 text-gray-300"
                             fill="none"
                             stroke="currentColor"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                            </path>
                        </svg>
                        @if ($search || $roleFilter)
                            <h3 class="mb-2 text-lg font-medium">No divisions found</h3>
                            <p class="max-w-md text-center text-sm">
                                No divisions match your current search criteria. Try adjusting your search terms or
                                filters.
                            </p>
                            <button wire:click="$set('search', ''); $set('roleFilter', '')"
                                    class="mt-4 rounded-lg bg-blue-600 px-4 py-2 text-white transition-colors hover:bg-blue-700">
                                Clear filters
                            </button>
                        @else
                            <h3 class="mb-2 text-lg font-medium">No divisions available</h3>
                            <p class="text-sm">There are no divisions in the system yet.</p>
                        @endif
                    </div>
                @endforelse
            </div>
            <div class="px-4 py-2">
                {{ $this->divisions->links() }}
            </div>
        </div>
        <div class="sticky top-28 flex h-max flex-col bg-white shadow">
            <div class="border-b-2 p-4">
                <h3>Filter</h3>
            </div>
            <div class="flex h-full flex-col gap-6 p-4">
                <div class="flex flex-col gap-2">
                    <label for="filterType">Role</label>
                    <select id="filterType"
                            wire:model.live="roleFilter"
                            class="rounded border-2 border-gray-300 p-2">
                        <option value="">All</option>
                        @foreach ($this->profiles as $profile)
<<<<<<< HEAD
                            @php
                                $profileName = split_by_capitals(Str::of($profile)->explode('\\')->last());
                                // Custom display names
                                $profileName = match($profileName) {
                                    'Police' => 'Police Division',
                                    'Tactical Division' => 'Tactical Teams',
                                    default => $profileName,
                                };
                            @endphp
                            <option value="{{ $profile }}">
                                {{ $profileName }}</option>
=======
                            <option value="{{ $profile }}">
                                {{ split_by_capitals(Str::of($profile)->explode('\\')->last()) }}</option>
>>>>>>> main
                        @endforeach
                    </select>
                </div>

                @if ($search || $roleFilter)
                    <div class="flex flex-col gap-2">
                        <label class="text-sm font-medium text-gray-700">Active Filters:</label>
                        <div class="flex flex-wrap gap-2">
                            @if ($search)
                                <span
                                      class="inline-flex items-center rounded-full bg-blue-100 px-2 py-1 text-xs font-medium text-blue-800">
                                    Search: "{{ $search }}"
                                    <button wire:click="$set('search', '')"
                                            class="ml-1 text-blue-600 hover:text-blue-800">
                                        <svg class="h-3 w-3"
                                             fill="currentColor"
                                             viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                  d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                                  clip-rule="evenodd"></path>
                                        </svg>
                                    </button>
                                </span>
                            @endif
                            @if ($roleFilter)
<<<<<<< HEAD
                                @php
                                    $activeFilterName = split_by_capitals(Str::of($roleFilter)->explode('\\')->last());
                                    // Custom display names for active filters
                                    $activeFilterName = match($activeFilterName) {
                                        'Police' => 'Police Division',
                                        'Tactical Division' => 'Tactical Teams',
                                        default => $activeFilterName,
                                    };
                                @endphp
                                <span
                                      class="inline-flex items-center rounded-full bg-green-100 px-2 py-1 text-xs font-medium text-green-800">
                                    Role: {{ $activeFilterName }}
=======
                                <span
                                      class="inline-flex items-center rounded-full bg-green-100 px-2 py-1 text-xs font-medium text-green-800">
                                    Role: {{ split_by_capitals(Str::of($roleFilter)->explode('\\')->last()) }}
>>>>>>> main
                                    <button wire:click="$set('roleFilter', '')"
                                            class="ml-1 text-green-600 hover:text-green-800">
                                        <svg class="h-3 w-3"
                                             fill="currentColor"
                                             viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                  d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                                  clip-rule="evenodd"></path>
                                        </svg>
                                    </button>
                                </span>
                            @endif
                        </div>
                        <button wire:click="$set('search', ''); $set('roleFilter', '')"
                                class="text-left text-sm text-red-600 hover:text-red-800">
                            Clear all filters
                        </button>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
