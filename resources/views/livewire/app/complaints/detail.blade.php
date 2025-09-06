<div x-data="{selectedTab: 'general'}" class="md:p-6 p-4 flex flex-col gap-4 md:gap-6 h-full">
    <div class="flex flex-col print:grid-cols-1  gap-6 pb-6">
        <div class="bg-white shadow p-4">
            <div class="flex items-center gap-4">
                <div class="flex gap-4 items-center overflow-x-auto">
                    <h4 x-on:click="selectedTab = 'general'"
                        :class="selectedTab == 'general' ? 'text-blue-950' : 'text-gray-400'"
                        class="cursor-pointer whitespace-nowrap">
                        General Details</h4>
                    <span class="text-gray-400">|</span>
                    <h4 x-on:click="selectedTab = 'info'"
                        :class="selectedTab == 'info' ? 'text-blue-950' : 'text-gray-400'"
                        class="cursor-pointer whitespace-nowrap">
                        Complaint Info</h4>
                    <span class="text-gray-400">|</span>
                    <h4 x-on:click="selectedTab = 'parties'"
                        :class="selectedTab == 'parties' ? 'text-blue-950' : 'text-gray-400'"
                        class="cursor-pointer whitespace-nowrap">
                        Parties Involved</h4>
                </div>
                <a target="__blank" href="{{ route('complaint.pdf', ['id' => $complaint->id]) }}"
                    class="bg-blue-950 md:pr-8 md:pl-4 p-2 h-max md:py-3 mt-auto rounded-full text-white font-semibold flex gap-3 items-center hidden-print ml-auto"><svg
                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"
                        data-slot="icon" class="h-6">
                        <path fill-rule="evenodd"
                            d="M5.625 1.5H9a3.75 3.75 0 0 1 3.75 3.75v1.875c0 1.036.84 1.875 1.875 1.875H16.5a3.75 3.75 0 0 1 3.75 3.75v7.875c0 1.035-.84 1.875-1.875 1.875H5.625a1.875 1.875 0 0 1-1.875-1.875V3.375c0-1.036.84-1.875 1.875-1.875Zm5.845 17.03a.75.75 0 0 0 1.06 0l3-3a.75.75 0 1 0-1.06-1.06l-1.72 1.72V12a.75.75 0 0 0-1.5 0v4.19l-1.72-1.72a.75.75 0 0 0-1.06 1.06l3 3Z"
                            clip-rule="evenodd"></path>
                        <path
                            d="M14.25 5.25a5.23 5.23 0 0 0-1.279-3.434 9.768 9.768 0 0 1 6.963 6.963A5.23 5.23 0 0 0 16.5 7.5h-1.875a.375.375 0 0 1-.375-.375V5.25Z">
                        </path>
                    </svg>
                    <span class="hidden md:block whitespace-nowrap">Print details</span>
                </a>
            </div>
        </div>

        <div x-cloak x-show="selectedTab === 'general'"
            class="bg-white shadow md:col-span-2 print:break-after-page h-max">
            <div class="flex justify-between border-b-2 border-gray-300 p-4">
                <div>
                    <h3>General Details</h3>
                </div>
            </div>
            <ul class="p-4 flex flex-col gap-3 divide-y-2 divide-gray-300">
                <div class="grid grid-cols-2 pt-3 ">
                    <h5 class="text-blue-950 font-semibold">Complaint Title</h5>
                    <p class="text-base text-gray-600">{{ $complaint->title }}</p>
                </div>
                <div class="grid grid-cols-2 pt-3 ">
                    <h5 class="text-blue-950 font-semibold">Complaint ID</h5>
                    <p class="text-base text-gray-600">{{ $complaint->id }}</p>
                </div>
                <div class="grid grid-cols-2 pt-3 min-h-[80px]">
                    <h5 class="text-blue-950 font-semibold">Complaint Summary</h5>
                    <p class="text-base text-gray-600">{{ $complaint->summary }}</p>
                </div>
                <div class="grid grid-cols-2 pt-3 ">
                    <h5 class="text-blue-950 font-semibold">Court Information</h5>
                    <p class="text-base text-gray-600">{{ $complaint->court_information }}</p>
                </div>
                <div class="grid grid-cols-2 pt-3 ">
                    <h5 class="text-blue-950 font-semibold">Court Number</h5>
                    <p class="text-base text-gray-600">{{ $complaint->court_number }}</p>
                </div>
                <div class="grid grid-cols-2 pt-3 ">
                    <h5 class="text-blue-950 font-semibold">Charge Number</h5>
                    <p class="text-base text-gray-600">{{ $complaint->charge_number }}</p>
                </div>
                <div class="grid grid-cols-2 pt-3 ">
                    <h5 class="text-blue-950 font-semibold">Court Location</h5>
                    <p class="text-base text-gray-600">{{ $complaint->court_location }}</p>
                </div>
                <div class="flex flex-col col-span-2 md:col-span-1 gap-4 pt-3">
                    <h5 class="text-blue-950 font-semibold">Files Relating To Complaint</h5>
                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                        <div
                            class="border border-zinc-300 rounded-lg bg-zinc-50 text-blue-950 font-semibold p-6 text-center shadow-sm">
                            <span class="text-sm font-medium">No Files Relating to Complaint</span>
                        </div>
                    </div>
                </div>
            </ul>
        </div>

        <div x-cloak x-show="selectedTab === 'info'"
            class="bg-white shadow flex flex-col  print:break-after-page print:top-0 print:relative h-max sticky top-28">
            <div class="border-b-2 border-gray-300 p-4">
                <h3>Complaint Info</h3>
            </div>
            <div class="h-full flex flex-col gap-3 divide-y-2 divide-gray-300 p-4">
                <div class="grid grid-cols-2 pt-3 ">
                    <h5 class="text-blue-950 font-semibold">Crime Registration Number</h5>
                    <p class="text-base text-gray-600">{{ $complaint->crime_registration_number }}</p>
                </div>
                <div class="grid grid-cols-2 pt-3 ">
                    <h5 class="text-blue-950 font-semibold">Alleged Offence</h5>
                    <p class="text-base text-gray-600">{{ implode(', ', $complaint->offences->pluck('name')->toArray())
                        }}</p>
                </div>
                <div class="grid grid-cols-2 pt-3 ">
                    <h5 class="text-blue-950 font-semibold">Complaint Status</h5>
                    <p class="text-base text-gray-600">{{ $complaint->status->name }}</p>
                </div>
                <div class="grid grid-cols-2 pt-3 ">
                    <h5 class="text-blue-950 font-semibold">Date Opened</h5>
                    <p class="text-base text-gray-600">{{ $complaint->created_at->format('F jS, Y') }}</p>
                </div>
                <div class="grid grid-cols-2 pt-3 ">
                    <h5 class="text-blue-950 font-semibold">Date Of Incident</h5>
                    <p class="text-base text-gray-600">{{ $complaint->date_of_incident?->format('F jS, Y') }}</p>
                </div>
                <div class="grid grid-cols-2 pt-3 ">
                    <h5 class="text-blue-950 font-semibold">Scene Of Crime</h5>
                    <p class="text-base text-gray-600">{{ $complaint->location }}</p>
                </div>
                <div class="grid grid-cols-2 pt-3 ">
                    <h5 class="text-blue-950 font-semibold">Assigned Department</h5>
                    <p class="text-base text-gray-600">{{ $complaint->department }}</p>
                </div>
                <div class="grid grid-cols-2 pt-3 ">
                    <h5 class="text-blue-950 font-semibold">Investigation Police Officer(s)</h5>
                    <p class="text-base text-gray-600">{{ implode(', ',
                        $complaint->officers->pluck('name')->toArray()) }}</p>
                </div>
                <div class="grid grid-cols-2 pt-3 ">
                    <h5 class="text-blue-950 font-semibold">Created By</h5>
                    <p class="text-base text-gray-600">{{ $complaint->creator->fullname() }}</p>
                </div>
                <div class="grid grid-cols-2 pt-3 ">
                    <h5 class="text-blue-950 font-semibold decoration-zinc-500">Transfer History</h5>
                    <p class="text-base text-gray-600">N/A</p>
                </div>
            </div>
        </div>

        <div x-cloak x-show="selectedTab === 'parties'"
            class="bg-white shadow md:col-span-2 print:break-after-page h-max">
            <div class="flex justify-between border-b-2 border-gray-300 p-4">
                <div>
                    <h3>Parties Involved</h3>
                </div>
            </div>
            <ul class="p-4 flex flex-col gap-3 divide-y-2 divide-gray-300">
                <div class="border-dashed border grid grid-cols-5 gap-4 p-4 text-gray-400 relative">
                    <label class="col-span-5 text-gray-700">Suspect(s)</label>
                    @forelse ($complaint->suspects as $suspect)
                    <a wire:navigate href="{{ route('suspects.detail', ['id' => $suspect->id]) }}"
                        class="flex flex-col items-center gap-1 cursor-pointer hover:bg-gray-50">
                        <button type="button"
                            class="border h-max aspect-square flex flex-col justify-center items-center text-blue-950 w-full">
                            @if ($suspect->images->isNotEmpty())
                            <img src="{{ $suspect->images->first()->file() }}" alt="{{ $suspect->fullname() }}"
                                class="object-cover w-full h-full">
                            @endif
                        </button>
                        <small class="text-xs">{{ $suspect->fullname() }}</small>
                    </a>
                    @empty
                    <div class="col-span-5 text-center">No suspect(s) found.</div>
                    @endforelse

                </div>
                <div class="border-dashed border grid grid-cols-5 gap-4 p-4 text-gray-400 relative"><label
                        class="col-span-5 text-gray-700">Witness(es)</label>
                    @forelse ($complaint->witnesses as $witness)
                    <div class="flex flex-col items-center gap-1 cursor-pointer">
                        @if ($witness->image)
                        <img src="{{ $witness->image->file() }}" alt="{{ $witness->fullname() }}"
                            class="object-cover w-full h-full">
                        @else
                        <button type="button"
                            class="border h-max aspect-square flex flex-col justify-center items-center text-blue-950 w-full">
                            {{ strtoupper(substr($witness->fullName() ?? '', 0, 1)) }}
                        </button>
                        @endif
                        <small class="text-xs">{{ $witness->fullname() }}</small>
                    </div>
                    @empty
                    <small class="col-span-5 text-center">No witness(es) found.</small>
                    @endforelse
                </div>
                <div class="border-dashed border grid grid-cols-5 gap-4 p-4 text-gray-400 relative"><label
                        class="col-span-5 text-gray-700">Victim(s)</label>
                    @forelse ($complaint->victims as $victim)
                    <div class="flex flex-col items-center gap-1 cursor-pointer">
                        @if ($victim->image)
                        <img src="{{ $victim->image->file() }}" alt="{{ $victim->fullname() }}"
                            class="object-cover w-full h-full">
                        @else
                        <button type="button"
                            class="border h-max aspect-square flex flex-col justify-center items-center text-blue-950 w-full">
                            {{ strtoupper(substr($victim->fullName() ?? '', 0, 1)) }}
                        </button>
                        @endif
                        <small class="text-xs">{{ $victim->fullname() }}</small>
                    </div>
                    @empty
                    <small class="col-span-5 text-center">No victim(s) found.</small>
                    @endforelse
                </div>
            </ul>
        </div>
    </div>
</div>