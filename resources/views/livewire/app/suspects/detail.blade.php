<div x-data="{ selectedTab: 'detail' }"
     class="flex h-full flex-col gap-4 p-4 md:gap-6 md:p-6">
    <div class="flex flex-col gap-6 pb-6 print:grid-cols-1 print:gap-0">
        <div class="bg-white p-4 shadow">
            <div x-on:keydown.right.prevent="$focus.wrap().next()"
                 x-on:keydown.left.prevent="$focus.wrap().previous()"
                 class="flex items-center gap-4">
                <div class="flex items-center gap-4 overflow-x-auto">
                    <h4 x-on:click="selectedTab = 'detail'"
                        :class="selectedTab == 'detail' ? 'text-blue-950' : 'text-gray-400'"
                        class="cursor-pointer whitespace-nowrap">
                        Personal Details</h4><span class="text-gray-400">|</span>
                    <h4 x-on:click="selectedTab = 'info'"
                        :class="selectedTab == 'info' ? 'text-blue-950' : 'text-gray-400'"
                        class="cursor-pointer whitespace-nowrap">Suspect
                        Info</h4><span class="text-gray-400">|</span>
                    @if ($suspect->surety)
                        <h4 x-on:click="selectedTab = 'surety'"
                            :class="selectedTab == 'surety' ? 'text-blue-950' : 'text-gray-400'"
                            class="cursor-pointer whitespace-nowrap">
                            Surety Info</h4><span class="text-gray-400">|</span>
                    @endif
                    <h4 x-on:click="selectedTab = 'complaint'"
                        :class="selectedTab == 'complaint' ? 'text-blue-950' : 'text-gray-400'"
                        class="cursor-pointer whitespace-nowrap">
                        Linked Complaints</h4>
                </div>
                <a target="__blank"
                   href="{{ route('suspect.pdf', ['id' => $suspect->id]) }}"
                   {{--
                    wire:loading.class='animate-pulse' wire:loading.attr='disabled' --}}
                   class="hidden-print ml-auto mt-auto flex h-max items-center gap-3 rounded-full bg-blue-950 p-2 font-semibold text-white md:py-3 md:pl-4 md:pr-8"><svg
                         xmlns="http://www.w3.org/2000/svg"
                         viewBox="0 0 24 24"
                         fill="currentColor"
                         aria-hidden="true"
                         data-slot="icon"
                         class="h-6">
                        <path fill-rule="evenodd"
                              d="M5.625 1.5H9a3.75 3.75 0 0 1 3.75 3.75v1.875c0 1.036.84 1.875 1.875 1.875H16.5a3.75 3.75 0 0 1 3.75 3.75v7.875c0 1.035-.84 1.875-1.875 1.875H5.625a1.875 1.875 0 0 1-1.875-1.875V3.375c0-1.036.84-1.875 1.875-1.875Zm5.845 17.03a.75.75 0 0 0 1.06 0l3-3a.75.75 0 1 0-1.06-1.06l-1.72 1.72V12a.75.75 0 0 0-1.5 0v4.19l-1.72-1.72a.75.75 0 0 0-1.06 1.06l3 3Z"
                              clip-rule="evenodd"></path>
                        <path
                              d="M14.25 5.25a5.23 5.23 0 0 0-1.279-3.434 9.768 9.768 0 0 1 6.963 6.963A5.23 5.23 0 0 0 16.5 7.5h-1.875a.375.375 0 0 1-.375-.375V5.25Z">
                        </path>
                    </svg>
                    <span class="hidden whitespace-nowrap md:block">Print details</span>
                </a>
            </div>
        </div>
        {{-- Detail --}}
        <div x-cloak
             x-show="selectedTab == 'detail'"
             class="h-max bg-white shadow md:col-span-2 print:break-after-page">
            <div class="flex items-center justify-between border-b-2 border-gray-300 p-4">
                <div class="">
                    <h3>Personal Details</h3>
                </div>
            </div>
            <ul class="flex grid-cols-3 flex-col gap-6 p-4 md:grid">
                <div class="flex flex-col gap-2">
                    <h5 class="font-semibold text-blue-950">Image of Suspect</h5>
                    @if ($suspect->images->isNotEmpty())
                        <x-avatar squared
                                  size="md:w-3/4 w-1/2 h-32 md:h-48"
                                  class="object-cover"
                                  :src="$suspect->images->first()->file()" />
                    @else
                        <x-avatar squared
                                  size="md:w-3/4 w-1/2 h-32 md:h-48"
                                  :label="$suspect->initials()" />
                    @endif
                </div>
                <div class="col-span-2 flex flex-col gap-3 divide-y-2 divide-gray-300">
                    <div class="grid grid-cols-2 gap-2 pt-3">
                        <h5 class="font-semibold text-blue-950">Full Name</h5>
                        <p class="text-base text-gray-600">{{ $suspect->fullname() }}</p>
                    </div>
                    <div class="grid grid-cols-2 gap-2 pt-3">
                        <h5 class="font-semibold text-blue-950">State of Origin</h5>
                        <p class="text-base text-gray-600">{{ $suspect->state }}</p>
                    </div>
                    <div class="grid grid-cols-2 gap-2 pt-3">
                        <h5 class="font-semibold text-blue-950">Local Government Area</h5>
                        <p class="text-base text-gray-600">{{ $suspect->state }}</p>
                    </div>
                    <div class="grid grid-cols-2 gap-2 pt-3">
                        <h5 class="font-semibold text-blue-950">Nationality</h5>
                        <p class="text-base text-gray-600">{{ $suspect->nationality }}</p>
                    </div>
                    <div class="grid grid-cols-2 gap-2 pt-3">
                        <h5 class="font-semibold text-blue-950">Gender</h5>
                        <p class="text-base text-gray-600">{{ $suspect->gender }}</p>
                    </div>
                    <div class="grid grid-cols-2 gap-2 pt-3">
                        <h5 class="font-semibold text-blue-950">Date of Birth</h5>
                        <p class="text-base text-gray-600">{{ $suspect->dob?->format('F jS, Y') }}</p>
                    </div>
                    <div class="grid grid-cols-2 gap-2 pt-3">
                        <h5 class="font-semibold text-blue-950">Phone Number</h5>
                        <p class="text-base text-gray-600">{{ $suspect->phone }}</p>
                    </div>
                    {{-- <div class="grid grid-cols-2 gap-2 pt-3">
                        <h5 class="font-semibold text-blue-950">Email</h5>
                        <p class="text-base text-gray-600">{{ $suspect->email }}</p>
                    </div> --}}
                    <div class="grid grid-cols-2 gap-2 pt-3">
                        <h5 class="font-semibold text-blue-950">Occupation</h5>
                        <p class="text-base text-gray-600">{{ $suspect->occupation }}</p>
                    </div>
                </div>
                <hr class="col-span-3 border">
                <div class="col-span-3 flex flex-col gap-2 md:col-span-1">
                    <h5 class="text-zinc-500">More Images of Suspect</h5>
                    <div class="grid w-full grid-cols-3 gap-4">
                        @foreach ($suspect->images as $image)
                            <div class="relative flex aspect-square items-center justify-center border text-zinc-500"><a
                                   download=""
                                   href="{{ $image->file() }}"
                                   class="absolute bottom-0 right-0 bg-gradient-to-br from-transparent via-black/20 to-black/50 p-2 text-white"><svg
                                         xmlns="http://www.w3.org/2000/svg"
                                         viewBox="0 0 24 24"
                                         fill="currentColor"
                                         aria-hidden="true"
                                         data-slot="icon"
                                         class="h-4">
                                        <path fill-rule="evenodd"
                                              d="M12 2.25a.75.75 0 0 1 .75.75v11.69l3.22-3.22a.75.75 0 1 1 1.06 1.06l-4.5 4.5a.75.75 0 0 1-1.06 0l-4.5-4.5a.75.75 0 1 1 1.06-1.06l3.22 3.22V3a.75.75 0 0 1 .75-.75Zm-9 13.5a.75.75 0 0 1 .75.75v2.25a1.5 1.5 0 0 0 1.5 1.5h13.5a1.5 1.5 0 0 0 1.5-1.5V16.5a.75.75 0 0 1 1.5 0v2.25a3 3 0 0 1-3 3H5.25a3 3 0 0 1-3-3V16.5a.75.75 0 0 1 .75-.75Z"
                                              clip-rule="evenodd"></path>
                                    </svg></a>
                                <img src="{{ $image->file() }}"
                                     alt="Suspect Image 1"
                                     class="h-full w-full object-cover">
                            </div>
                        @endforeach
                    </div>
                </div>
            </ul>
        </div>
        {{-- End Detail --}}

        {{-- Info --}}
        <div x-cloak
             x-show="selectedTab == 'info'"
             class="flex h-max flex-col bg-white shadow print:relative print:top-0 print:break-after-page">
            <div class="border-b-2 border-gray-300 p-4">
                <h3>Suspect Info</h3>
            </div>
            <div class="flex h-full flex-col gap-3 divide-y-2 divide-gray-300 p-4">
                <div class="grid grid-cols-2 gap-2 pt-3">
                    <h5 class="font-semibold text-blue-950">Suspect ID</h5>
                    <p class="text-base text-gray-600">{{ $suspect->id }}</p>
                </div>
                {{-- <div class="grid grid-cols-2  gap-2 pt-3">
                    <h5 class="text-blue-950 font-semibold">Reason For Arrest / Alleged Offence</h5>
                    <p class="text-lg"></p>
                </div> --}}
                {{-- <div class="grid grid-cols-2 gap-2 pt-3">
                    <h5 class="text-blue-950 font-semibold">Court Details</h5>
                    <p class="text-base text-gray-600">N/A</p>
                </div> --}}
                <div class="grid grid-cols-2 gap-2 pt-3">
                    <h5 class="font-semibold text-blue-950">Status of Suspect</h5>
                    <p class="text-base text-gray-600">{{ $suspect->status->name }}</p>
                </div>
                <div class="grid grid-cols-2 gap-2 pt-3">
                    <h5 class="font-semibold text-blue-950">Arrested with Warrant</h5>
                    @if ($suspect->arrest_warrant)
                        <p class="text-base text-gray-600">Yes</p>
                    @else
                        <p class="text-base text-gray-600">No</p>
                    @endif
                </div>
                <div class="grid grid-cols-2 gap-2 pt-3">
                    <h5 class="font-semibold text-blue-950">Arrested with Search Warrant</h5>
                    @if ($suspect->search_warrant)
                        <p class="text-base text-gray-600">Yes</p>
                    @else
                        <p class="text-base text-gray-600">No</p>
                    @endif
                </div>
                <div class="grid grid-cols-2 gap-2 pt-3">
                    <h5 class="font-semibold text-blue-950">Offence Category</h5>
                    <p class="text-lg">{{ collect($suspect->offenceCategory)->pluck('name')->implode(', ') }}</p>
                </div>
                <div class="grid grid-cols-2 gap-2 pt-3">
                    <h5 class="font-semibold text-blue-950">Date Of Arrest</h5>
                    <p class="text-base text-gray-600">{{ $suspect->arrested_at?->format('F jS, Y') }}</p>
                </div>
                <div class="grid grid-cols-2 gap-2 pt-3">
                    <h5 class="font-semibold text-blue-950">Date Of Creation</h5>
                    <p class="text-base text-gray-600">{{ $suspect->created_at->format('F jS, Y') }}</p>
                </div>
                <div class="grid grid-cols-2 gap-2 pt-3">
                    <h5 class="font-semibold text-blue-950">Date Of Release</h5>
                    <p class="text-base text-gray-600">
                        @if ($suspect->released_at)
                            {{ $suspect->released_at?->format('F jS, Y') }}
                        @elseif ($suspect->arrested_at)
                            Not Released
                        @else
                            N/A
                        @endif
                    </p>
                </div>
                <div class="grid grid-cols-2 gap-2 pt-3">
                    <h5 class="font-semibold text-blue-950">Date of Detention</h5>
                    <p class="text-base text-gray-600">{{ $suspect->detained_at?->format('F jS, Y') }}</p>
                </div>
                <div class="grid grid-cols-2 gap-2 pt-3">
                    <h5 class="font-semibold text-blue-950">Duration of Detention</h5>
                    <p class="text-base text-gray-600">
                        @if ($suspect->detention_duration)
                            {{ $suspect->detention_duration }}
                        @elseif ($suspect->arrested_at && !$suspect->released_at)
                            {{ $suspect->arrested_at->diffForHumans(null, true) }}
                        @elseif ($suspect->arrested_at && $suspect->released_at)
                            {{ $suspect->arrested_at->diffForHumans($suspect->released_at, true) }}
                        @else
                            N/A
                        @endif
                    </p>
                </div>
                <div class="grid grid-cols-2 gap-2 pt-3">
                    <h5 class="font-semibold text-blue-950">Religion</h5>
                    <p class="text-base text-gray-600">{{ $suspect->religion }}</p>
                </div>
                <div class="grid grid-cols-2 gap-2 pt-3">
                    <h5 class="font-semibold text-blue-950">Tribe</h5>
                    <p class="text-base text-gray-600">{{ $suspect->tribe }}</p>
                </div>
                {{-- <div class="grid grid-cols-2 gap-2 pt-3">
                    <h5 class="text-blue-950 font-semibold">Created By</h5>
                    <p class="text-base text-gray-600">test@test.com</p>
                </div> --}}
                <div class="grid grid-cols-2 gap-2 pt-3">
                    <h5 class="font-semibold text-blue-950">Officer Arresting Suspect</h5>
                    <p class="text-base text-gray-600">{{ $suspect->arrest_officer }}</p>
                </div>
                <div class="grid grid-cols-2 gap-2 pt-3">
                    <h5 class="font-semibold text-blue-950">Items Recovered From Suspect</h5>
                    @if (!is_null($suspect->items))
                        <p class="text-lg">{{ implode(', ', json_decode($suspect->items, true) ?? []) }}</p>
                    @else
                        <p class="text-lg">No Items Recovered.</p>
                    @endif
                </div>
                <div class="grid grid-cols-2 gap-2 pt-3">
                    <h5 class="font-semibold text-blue-950">Exhibits Recovered</h5>
                    @if (!is_null($suspect->exhibits))
                        <p class="text-lg">{{ implode(', ', json_decode($suspect->exhibits, true) ?? []) }}</p>
                    @else
                        <p class="text-lg">No Exhibits Recovered</p>
                    @endif
                </div>
            </div>
        </div>
        {{-- End Info --}}

        {{-- Surety --}}
        @if ($suspect->surety)
            <div x-cloak
                 x-show="selectedTab == 'surety'"
                 class="h-max bg-white shadow md:col-span-2 print:break-after-page">
                <div class="flex items-center justify-between border-b-2 border-gray-300 p-4">
                    <div class="">
                        <h3>Surety Information</h3>
                    </div>
                </div>
                <ul class="flex flex-col gap-3 divide-y-2 divide-gray-300 p-4">
                    <div class="grid grid-cols-2 gap-2 pt-3">
                        <h5 class="font-semibold text-blue-950">Surety Name</h5>
                        <p class="text-base text-gray-600">{{ $suspect->surety->name }}</p>
                    </div>
                    <div class="grid grid-cols-2 gap-2 pt-3">
                        <h5 class="font-semibold text-blue-950">Surety Gender</h5>
                        <p class="text-base text-gray-600">{{ $suspect->surety->gender }}</p>
                    </div>
                    <div class="grid grid-cols-2 gap-2 pt-3">
                        <h5 class="font-semibold text-blue-950">Surety Address</h5>
                        <p class="text-base text-gray-600">{{ $suspect->surety->address }}</p>
                    </div>
                    <div class="grid grid-cols-2 gap-2 pt-3">
                        <h5 class="font-semibold text-blue-950">Surety Nationality</h5>
                        <p class="text-base text-gray-600">{{ $suspect->surety->nationality }}</p>
                    </div>
                    <div class="grid grid-cols-2 gap-2 pt-3">
                        <h5 class="font-semibold text-blue-950">Surety State Of Origin</h5>
                        <p class="text-base text-gray-600">{{ $suspect->surety->state }}</p>
                    </div>
                    <div class="grid grid-cols-2 gap-2 pt-3">
                        <h5 class="font-semibold text-blue-950">Surety Local Government Area</h5>
                        <p class="text-base text-gray-600">{{ $suspect->surety->lga }}</p>
                    </div>
                    <div class="grid grid-cols-2 gap-2 pt-3">
                        <h5 class="font-semibold text-blue-950">Surety Date Of Birth</h5>
                        <p class="text-base text-gray-600">
                            @if ($suspect->surety->dob)
                                {{ $suspect->surety->dob->format('F jS, Y') }}
                            @endif
                        </p>
                    </div>
                    <div class="grid grid-cols-2 gap-2 pt-3">
                        <h5 class="font-semibold text-blue-950">Surety Occupation</h5>
                        <p class="text-base text-gray-600">{{ $suspect->surety->occupation }}</p>
                    </div>
                    <div class="grid grid-cols-2 gap-2 pt-3">
                        <h5 class="font-semibold text-blue-950">Surety Date Of Bail</h5>
                        <p class="text-base text-gray-600">
                            @if ($suspect->surety->bailed_at)
                                {{ $suspect->surety->bailed_at->format('F jS, Y') }}
                            @endif
                        </p>
                    </div>
                </ul>
            </div>
        @endif
        {{-- End Surety --}}

        {{-- Complaint --}}
        <div x-cloak
             x-show="selectedTab == 'complaint'"
             class="h-max bg-white shadow md:col-span-2 print:break-after-page">
            <div class="flex items-center justify-between border-b-2 border-gray-300 p-4">
                <div class="">
                    <h3>Complaint Info</h3>
                </div>
            </div>
            <ul class="flex flex-col gap-3 p-4">
                <div class="col-span-2 flex flex-col gap-2">
                    <h5 class="font-semibold text-zinc-500">Linked Complaints</h5>
                    @forelse ($suspect->complaints as $complaint)
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            <a class="block"
                               wire:navigate
                               href="{{ route('complaints.detail', ['id' => $complaint->id]) }}">
                                <div class="rounded-lg border border-gray-300 p-4 transition-colors hover:bg-gray-50">
                                    <h6 class="font-medium text-blue-900">{{ $complaint->crime_number }}</h6>
                                    <p class="mt-2 text-sm text-gray-600">{{ $complaint->title }}</p>
                                </div>
                            </a>
                        </div>
                    @empty
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            <div class="col-span-2 rounded-lg border border-gray-300 p-4 text-center text-gray-500">No
                                linked Complaints
                                found</div>
                        </div>
                    @endforelse
                </div>
            </ul>
        </div>
    </div>
</div>
