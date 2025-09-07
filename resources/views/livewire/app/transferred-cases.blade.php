<div>
    <div class="md:p-6 p-4 flex flex-col gap-4 md:gap-6 h-full">
        <div class="bg-white shadow h-max w-full">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="">
                        <tr>
                            <th class="px-4 py-3 text-left font-semibold text-gray-700 whitespace-nowrap w-12">S/N</th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-700 whitespace-nowrap"></th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-700 whitespace-nowrap">Complaint
                                Title
                            </th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-700 whitespace-nowrap">Alleged
                                Offence
                            </th>
                            {{-- <th class="px-4 py-3 text-left font-semibold text-gray-700 whitespace-nowrap">Transfer
                                History
                            </th> --}}
                            <th class="px-4 py-3 text-left font-semibold text-gray-700 whitespace-nowrap">Transferred
                                From
                            </th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-700 whitespace-nowrap">Transferred To
                            </th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-700 whitespace-nowrap">Transfer Date
                            </th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-700 whitespace-nowrap">Current Status
                            </th>
                            <th class="px-4 py-3 text-left font-semibold text-gray-700 whitespace-nowrap"></th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        @forelse ($this->complaints as $key => $complaint)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-4 py-3 whitespace-nowrap text-gray-700">{{ $key + 1 }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <a class="h-10 w-10 rounded-full bg-blue-100 text-blue-900 flex items-center justify-center"
                                    wire:navigate href="{{ route('complaints.detail', ['id' => $complaint->id]) }}"><svg
                                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                        aria-hidden="true" data-slot="icon" class="h-5">
                                        <path
                                            d="M5.625 1.5c-1.036 0-1.875.84-1.875 1.875v17.25c0 1.035.84 1.875 1.875 1.875h12.75c1.035 0 1.875-.84 1.875-1.875V12.75A3.75 3.75 0 0 0 16.5 9h-1.875a1.875 1.875 0 0 1-1.875-1.875V5.25A3.75 3.75 0 0 0 9 1.5H5.625Z">
                                        </path>
                                        <path
                                            d="M12.971 1.816A5.23 5.23 0 0 1 14.25 5.25v1.875c0 .207.168.375.375.375H16.5a5.23 5.23 0 0 1 3.434 1.279 9.768 9.768 0 0 0-6.963-6.963Z">
                                        </path>
                                    </svg></a>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">{{ $complaint->title }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">{{ $complaint->offences->first()->name }}</td>
                            {{-- <td class="px-4 py-3 whitespace-nowrap">Transferred from John Doe to Environenta...
                            </td> --}}
                            <td class="px-4 py-3 whitespace-nowrap">{{ $complaint->from->fullName() }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">{{ $complaint->owner->fullName() }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">{{ $complaint->transferred_at->format('F jS, Y') }}
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">{{ $complaint->status->name }}</td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <a wire::navigate href="{{ route('complaints.detail', ['id' => $complaint->id]) }}"
                                    class="text-blue-900 hover:text-blue-800">View</a>
                            </td>
                        </tr>
                        @empty

                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>