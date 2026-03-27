<div class="flex h-full flex-col gap-4 p-4 md:gap-6 md:p-6">
    <div class="h-max w-full bg-white shadow">
        <div class="border-b-2 p-4">
            <div class="mb-4 flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <h3 class="text-xl font-semibold text-blue-950">Pre-Sentence Fast Delivery Form</h3>
                </div>
            </div>
            <div class="flex justify-between gap-4">
                <div class="flex items-center gap-4">
                    <div class="relative w-full md:w-max">
                        <input type="text"
                               wire:model.live.debounce.300ms="search"
                               class="w-full rounded-lg border-2 border-gray-300 px-4 py-2 pr-10 focus:border-blue-900 focus:outline-none md:w-80"
                               placeholder="Search Pre-Sentence Fast Delivery Forms..."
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
                </div>
                @if (auth()->user()->can('create non custodial report'))
                    <button x-data
                            x-on:click="$dispatch('show-create-pre-sentence-fast-delivery-form')"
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
                        <span class="hidden md:block">Create New Pre-Sentence (Fast Delivery)</span>
                    </button>
                @endif
            </div>
        </div>
        <div class="relative w-full overflow-x-auto">
            <!-- Loading overlay -->
            <div wire:loading
                 wire:target="search"
                 class="z-4 absolute inset-0 flex items-center justify-center bg-white bg-opacity-75">
                <div class="flex items-center space-x-2">
                    <div class="h-6 w-6 animate-spin rounded-full border-b-2 border-blue-500"></div>
                    <span class="font-medium text-blue-500">Loading...</span>
                </div>
            </div>

            <!-- Reports Table -->
            <table class="min-w-full divide-y divide-gray-200 text-sm"
                   wire:loading.class="opacity-50"
                   wire:target="search">
                <thead class="">
                    <tr>
                        <th class="w-12 whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700">S/N</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700">Defendant Name
                        </th>
                        <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700">Court</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700">Officer</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700">Charge Number</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700">Submission Date
                        </th>
                        <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700">Date Created</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white">
                    @forelse ($this->reports as $report)
                        <tr class="hover:bg-gray-50">
                            <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">
                                {{ $loop->iteration + ($this->reports->currentPage() - 1) * $this->reports->perPage() }}
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-900">
                                <div class="font-medium">{{ $report->defendant_name }}</div>
                                @if ($report->residential_address)
                                    <div class="max-w-xs truncate text-xs text-gray-500"
                                         title="{{ $report->residential_address }}">
                                        {{ \Illuminate\Support\Str::limit($report->residential_address, 30) }}
                                    </div>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-700">
                                <div class="max-w-xs truncate font-medium"
                                     title="{{ $report->court_name }}">
                                    {{ \Illuminate\Support\Str::limit($report->court_name, 30) }}
                                </div>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-700">
                                <div class="font-medium">{{ $report->officer_name }}</div>
                                <div class="text-xs text-gray-500">{{ $report->officer_rank }}</div>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-700">
                                <div class="font-medium">{{ $report->charge_number }}</div>
                                @if ($report->arresting_agency)
                                    <div class="text-xs text-gray-500">{{ $report->arresting_agency }}</div>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">
                                {{ $report->submission_date->format('M d, Y') }}
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 text-sm text-gray-700">
                                {{ $report->created_at->format('M d, Y') }}
                                <div class="text-xs text-gray-500">{{ $report->created_at->format('g:i A') }}</div>
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 text-sm">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('non-custodial-reports.pre-sentence-fast-delivery-form.detail', $report->id) }}"
                                       wire:navigate
                                       class="inline-flex items-center rounded-md bg-blue-50 px-2 py-1 text-xs font-medium text-blue-700 ring-1 ring-inset ring-blue-700/10 hover:bg-blue-100">
                                        <svg class="mr-1 h-3 w-3"
                                             xmlns="http://www.w3.org/2000/svg"
                                             fill="none"
                                             viewBox="0 0 24 24"
                                             stroke-width="1.5"
                                             stroke="currentColor">
                                            <path stroke-linecap="round"
                                                  stroke-linejoin="round"
                                                  d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                            <path stroke-linecap="round"
                                                  stroke-linejoin="round"
                                                  d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                        View
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8"
                                class="px-4 py-8 text-center text-gray-500">
                                @if ($search)
                                    <div class="flex flex-col items-center space-y-2">
                                        <svg class="h-12 w-12 text-gray-300"
                                             xmlns="http://www.w3.org/2000/svg"
                                             fill="none"
                                             viewBox="0 0 24 24"
                                             stroke-width="1.5"
                                             stroke="currentColor">
                                            <path stroke-linecap="round"
                                                  stroke-linejoin="round"
                                                  d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5-3H12M8.25 9h7.5" />
                                        </svg>
                                        <p>No Pre-Sentence Fast Delivery Forms found matching
                                            "{{ $search }}"</p>
                                        <p class="text-sm">Try adjusting your search terms or browse all forms.</p>
                                    </div>
                                @else
                                    <div class="flex flex-col items-center space-y-2">
                                        <svg class="h-12 w-12 text-gray-300"
                                             xmlns="http://www.w3.org/2000/svg"
                                             fill="none"
                                             viewBox="0 0 24 24"
                                             stroke-width="1.5"
                                             stroke="currentColor">
                                            <path stroke-linecap="round"
                                                  stroke-linejoin="round"
                                                  d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5-3H12M8.25 9h7.5" />
                                        </svg>
                                        <p>No Pre-Sentence Fast Delivery Forms found</p>
                                        <p class="text-sm">Get started by creating your first form.</p>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <!-- Pagination -->
            <div class="border-t border-gray-200 px-4 py-3">
                {{ $this->reports->links() }}
            </div>
        </div>
    </div>
</div>
