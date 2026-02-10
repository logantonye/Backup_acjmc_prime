<div class="flex h-full flex-col gap-4 p-4 md:gap-6 md:p-6">
    <div class="h-max w-full bg-white shadow">
        <div class="border-b-2 border-gray-300 p-4">
            <div class="mb-4 flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center justify-between">
                    <div class="">
                        <h3 class="text-xl">Reports</h3>
                    </div>
                </div>
            </div>
            <div class="flex justify-between gap-4">
                <div class="flex items-center gap-4">
                    <div class="relative w-full md:w-max">
                        <input type="text"
                               wire:model.live.debounce.300ms="search"
                               class="w-full rounded-lg border-2 border-gray-300 px-4 py-2 pr-10 focus:border-blue-900 focus:outline-none md:w-80"
                               placeholder="Search Pod Reports...">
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
                @if (auth()->user()->can('create pod report'))
                    <button x-on:click="$dispatch('show-create-pod-report')"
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
                        <span class="hidden md:block">Create New Report</span>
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

            <table class="min-w-full divide-y divide-gray-200 text-sm"
                   wire:loading.class="opacity-50"
                   wire:target="search">
                <thead class="">
                    <tr>
                        <th class="w-12 whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700">S/N</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700">Report Title</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700">Name of Magistrate</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700">Facility Visited</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700">Period Covered</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700">Date of Visit</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700">Sent To</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700">Date Created</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white">
                    @forelse ($this->reports as $index => $report)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-4 text-gray-600">{{ $report->id }}</td>
                            <td class="px-4 py-4">
                                <div class="flex flex-col">
                                    <h4 class="font-medium text-blue-950">{{ $report->title }}</h4>
                                </div>
                            </td>
                            <td class="px-4 py-4 text-gray-600">{{ $report->magistrate_name ?? 'N/A' }}</td>
                            <td class="px-4 py-4 text-gray-600">{{ $report->facility_name ?? 'N/A' }}</td>
                            <td class="px-4 py-4">
                                <div class="flex flex-col text-sm">
                                    @if ($report->start_at && $report->end_at)
                                        <span class="text-gray-600">{{ $report->start_at->format('M d, Y') }}</span>
                                        <span class="text-gray-500">to {{ $report->end_at->format('M d, Y') }}</span>
                                    @elseif ($report->start_at)
                                        <span class="text-gray-600">From {{ $report->start_at->format('M d, Y') }}</span>
                                    @else
                                        <span class="text-gray-500">N/A</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-4 py-4 text-sm text-gray-600">
                                @if ($report->visit_at)
                                    {{ $report->visit_at->format('M d, Y') }}
                                @else
                                    <span class="text-gray-500">N/A</span>
                                @endif
                            </td>
                            <td class="px-4 py-4">
                                @if ($report->recipient)
                                    <p class="text-sm font-medium text-gray-900">
                                        {{ $report->recipient->profile->fullName() }}</p>
                                @else
                                    <span class="text-gray-500">N/A</span>
                                @endif
                            </td>
                            <td class="px-4 py-4 text-sm text-gray-600">
                                {{ $report->created_at->format('M d, Y') }}
                                <br>
                                <span class="text-xs text-gray-400">{{ $report->created_at->format('h:i A') }}</span>
                            </td>
                            <td class="px-4 py-4">
                                <div class="flex items-center gap-2">
                                    <a wire:navigate
                                       href="{{ route('pod-reports.detail', ['id' => $report->id]) }}"
                                       class="rounded bg-blue-950 px-3 py-1 text-xs font-semibold text-white hover:bg-blue-800">
                                        View Details
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9"
                                class="px-4 py-8 text-center text-gray-500">
                                @if ($search ?? false)
                                    No pod reports found matching "{{ $search }}"
                                @else
                                    No pod reports found
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if (method_exists($this->reports, 'links'))
            <div class="border-t border-gray-200 px-4 py-3">
                {{ $this->reports->links() }}
            </div>
        @endif
    </div>
</div>
