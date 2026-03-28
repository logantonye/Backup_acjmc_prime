<div>
    <div class="flex h-full flex-col gap-4 p-4 md:gap-6 md:p-6">
        <div class="h-max w-full bg-white shadow">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="">
                        <tr>
                            <th class="w-12 whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700">S/N</th>
                            <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700"></th>
<<<<<<< HEAD
                            <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700">
=======
                            <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700">Complaint
>>>>>>> main
                                Crime Registration Number
                            </th>
                            <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700">Alleged
                                Offence
                            </th>
                            {{-- <th class="px-4 py-3 text-left font-semibold text-gray-700 whitespace-nowrap">Transfer
                                History
                            </th> --}}
                            <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700">Transferred
                                From
                            </th>
                            <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700">Transferred To
                            </th>
                            <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700">Transfer Date
                            </th>
                            <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700">Current Status
                            </th>
                            <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 bg-white">
                        @forelse ($this->complaints as $key => $complaint)
                            <tr class="transition-colors hover:bg-gray-50">
                                <td class="whitespace-nowrap px-4 py-3 text-gray-700">{{ $key + 1 }}</td>
                                <td class="whitespace-nowrap px-4 py-3">
                                    <a class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-100 text-blue-900"
                                       wire:navigate
                                       href="{{ route('complaints.detail', ['id' => $complaint->id]) }}"><svg
                                             xmlns="http://www.w3.org/2000/svg"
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
                                        </svg></a>
                                </td>
                                <td class="whitespace-nowrap px-4 py-3">{{ $complaint->crime_number }}</td>
                                <td class="whitespace-nowrap px-4 py-3">{{ $complaint->offences->first()->name }}</td>
                                {{-- <td class="px-4 py-3 whitespace-nowrap">Transferred from John Doe to Environenta...
                            </td> --}}
                                <td class="whitespace-nowrap px-4 py-3">{{ $complaint->from->fullName() }}</td>
                                <td class="whitespace-nowrap px-4 py-3">{{ $complaint->owner->fullName() }}</td>
                                <td class="whitespace-nowrap px-4 py-3">
                                    {{ $complaint->transferred_at->format('F jS, Y') }}
                                </td>
                                <td class="whitespace-nowrap px-4 py-3">{{ $complaint->status->name }}</td>
                                <td class="whitespace-nowrap px-4 py-3">
                                    <a wire::navigate
                                       href="{{ route('complaints.detail', ['id' => $complaint->id]) }}"
                                       class="text-blue-900 hover:text-blue-800">View</a>
                                </td>
                            </tr>
                        @empty
                            <tr class="transition-colors hover:bg-gray-50">
                                <td class="whitespace-nowrap px-4 py-3 text-gray-700">Nothing here yet</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="px-3">
                    {{ $this->complaints->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
