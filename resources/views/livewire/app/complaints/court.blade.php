<div>
    <div class="flex h-full flex-col gap-4 p-4 md:gap-6 md:p-6">
        <div class="flex flex-col justify-between gap-2 md:flex-row md:items-center">
            <div>
                <h3>Welcome {{ auth()->user()->profile->fullName() }}</h3>
            </div>
            {{-- <div class="flex gap-4 md:gap-6"><button
                    class="bg-blue-950 md:px-6 w-full md:w-max text-white py-2 flex justify-center gap-2 rounded-full"><svg
                        xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                        stroke="currentColor" aria-hidden="true" data-slot="icon" class="h-6 -ml-2 md:-ml-3">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m3.75 9v6m3-3H9m1.5-12H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z">
                        </path>
                    </svg>Create Report</button><button
                    class="bg-blue-950 md:px-6 w-full md:w-max text-white py-2 flex justify-center gap-2 rounded-full whitespace-nowrap"><svg
                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"
                        data-slot="icon" class="h-6 -ml-2 md:-ml-3">
                        <path fill-rule="evenodd"
                            d="M5.625 1.5H9a3.75 3.75 0 0 1 3.75 3.75v1.875c0 1.036.84 1.875 1.875 1.875H16.5a3.75 3.75 0 0 1 3.75 3.75v7.875c0 1.035-.84 1.875-1.875 1.875H5.625a1.875 1.875 0 0 1-1.875-1.875V3.375c0-1.036.84-1.875 1.875-1.875Zm6.905 9.97a.75.75 0 0 0-1.06 0l-3 3a.75.75 0 1 0 1.06 1.06l1.72-1.72V18a.75.75 0 0 0 1.5 0v-4.19l1.72 1.72a.75.75 0 1 0 1.06-1.06l-3-3Z"
                            clip-rule="evenodd"></path>
                        <path
                            d="M14.25 5.25a5.23 5.23 0 0 0-1.279-3.434 9.768 9.768 0 0 1 6.963 6.963A5.23 5.23 0 0 0 16.5 7.5h-1.875a.375.375 0 0 1-.375-.375V5.25Z">
                        </path>
                    </svg>Generate Report</button></div> --}}
        </div>
        <div class="mt-6 rounded-lg bg-white p-6 shadow-lg">
            <div class="mt-4 overflow-x-auto">
                <table class="min-w-full table-auto"
                       id="openCasesTable">
                    <thead class="bg-blue-950 text-white">
                        <tr>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Complaint Title</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Alleged Offence</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Complaint Status</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Incident Date</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Assigned Department</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Creator</th>
                            <th class="px-6 py-3 text-left text-sm font-semibold">Action</th>
                        </tr>
                    </thead>
                    <tbody class="bg-gray-50">
                        @forelse ($this->complaints as $complaint)
                            <tr class="border-b border-gray-300 transition-all duration-200 hover:bg-gray-100">
                                <td class="px-6 py-4 text-sm text-gray-900">{{ $complaint->title }}</td>
                                <td class="px-6 py-4 text-sm text-gray-900">
                                    {{ $complaint->offences->first()->name ?? '' }}
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-700">{{ $complaint->status->name }}</td>
                                <td class="px-6 py-4 text-sm text-gray-700">
                                    {{ $complaint->incident_at->toDateString() }}
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-700">{{ $complaint->department }}</td>
                                <td class="px-6 py-4 text-sm text-gray-700">{{ $complaint->creator->fullName() }}</td>
                                <td class="px-6 py-4 text-sm"><a wire:navigate
                                       href="{{ route('complaints.detail', ['id' => $complaint->id]) }}"
                                       class="flex items-center text-blue-600 hover:text-blue-800"><svg
                                             xmlns="http://www.w3.org/2000/svg"
                                             class="mr-2 h-5 w-5"
                                             fill="none"
                                             stroke="currentColor"
                                             viewBox="0 0 24 24"
                                             stroke-width="2">
                                            <path stroke-linecap="round"
                                                  stroke-linejoin="round"
                                                  d="M15 12l-4-4m0 0l-4 4m4-4v12"></path>
                                        </svg>View</a></td>
                            </tr>
                        @empty
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
