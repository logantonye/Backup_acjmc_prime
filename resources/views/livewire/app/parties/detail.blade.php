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
                        class="cursor-pointer whitespace-nowrap">Personal Details</h4>
                    <span class="text-gray-400">|</span>
                    <h4 x-on:click="selectedTab = 'info'"
                        :class="selectedTab == 'info' ? 'text-blue-950' : 'text-gray-400'"
                        class="cursor-pointer whitespace-nowrap">Party Info</h4>
                </div>
                <a target="__blank"
                   href="{{ route('party.pdf', ['id' => $party->id]) }}"
                   class="hidden-print ml-auto mt-auto flex h-max items-center gap-3 rounded-full bg-blue-950 p-2 font-semibold text-white md:py-3 md:pl-4 md:pr-8">
                    <svg class="h-4 w-4"
                         fill="none"
                         stroke="currentColor"
                         viewBox="0 0 24 24"
                         xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                    </svg>
                    <span class="hidden md:inline">Print details</span>
                </a>
            </div>
        </div>

        {{-- Detail --}}
        <div x-cloak
             x-show="selectedTab == 'detail'"
             class="h-max bg-white shadow md:col-span-2 print:break-after-page">
            <div class="flex items-center justify-between border-b-2 border-gray-300 p-4">
                <div class="">
                    <h3 class="print:text-xl print:font-semibold">Personal Details</h3>
                </div>
            </div>
            <ul class="flex grid-cols-3 flex-col gap-6 p-4 md:grid">
                <div class="flex flex-col gap-2">
                    <h5 class="font-semibold text-blue-950">Photo</h5>
                    @if ($party->image)
                        <div class="aspect-[3/4] w-full overflow-hidden rounded-lg border-2 border-gray-300">
                            <img src="{{ $party->image->file() }}"
                                 alt="{{ $party->fullName() }}'s photo"
                                 class="h-full w-full object-cover" />
                        </div>
                    @else
                        <div
                             class="flex aspect-[3/4] w-full items-center justify-center overflow-hidden rounded-lg border-2 border-gray-300 bg-gray-100 text-4xl font-bold text-gray-400">
                            {{ substr($party->fname ?? $party->prosecutor, 0, 1) }}{{ substr($party->lname ?? $party->division, 0, 1) }}
                        </div>
                    @endif
                </div>
                <div class="col-span-2 flex flex-col gap-3 divide-y-2 divide-gray-300">
                    <div class="grid grid-cols-2 gap-2">
                        <h5 class="font-semibold text-blue-950">Full Name</h5>
                        <p class="text-base text-gray-600">{{ $party->fullName() }} {{ $party->prosecutor }}
                            {{ $party->division }}</p>
                    </div>
                    <div class="grid grid-cols-2 gap-2 pt-3">
                        <h5 class="font-semibold text-blue-950">Phone Number</h5>
                        <p class="text-base text-gray-600">{{ $party->phone }}</p>
                    </div>
                    {{-- <div class="grid grid-cols-2 gap-2 pt-3">
                        <h5 class="font-semibold text-blue-950">Email</h5>
                        <p class="text-base text-gray-600">{{ $party->email }}</p>
                    </div> --}}
                    <div class="grid grid-cols-2 gap-2 pt-3">
                        <h5 class="font-semibold text-blue-950">Nationality</h5>
                        <p class="text-base text-gray-600">{{ $party->nationality }}</p>
                    </div>
                    <div class="grid grid-cols-2 gap-2 pt-3">
                        <h5 class="font-semibold text-blue-950">State</h5>
                        <p class="text-base text-gray-600">{{ $party->state }}</p>
                    </div>
                    <div class="grid grid-cols-2 gap-2 pt-3">
                        <h5 class="font-semibold text-blue-950">LGA</h5>
                        <p class="text-base text-gray-600">{{ $party->lga }}</p>
                    </div>
                    <div class="grid grid-cols-2 gap-2 pt-3">
                        <h5 class="font-semibold text-blue-950">Date of Birth</h5>
                        <p class="text-base text-gray-600">{{ $party->dob?->format('F jS, Y') }}</p>
                    </div>
                    <div class="grid grid-cols-2 gap-2 pt-3">
                        <h5 class="font-semibold text-blue-950">Occupation</h5>
                        <p class="text-base text-gray-600">{{ $party->occupation }}</p>
                    </div>
                    <div class="grid grid-cols-2 gap-2 pt-3">
                        <h5 class="font-semibold text-blue-950">Gender</h5>
                        <p class="text-base text-gray-600">{{ $party->gender }}</p>
                    </div>
                    <div class="grid grid-cols-2 gap-2 pt-3">
                        <h5 class="font-semibold text-blue-950">Religion</h5>
                        <p class="text-base text-gray-600">{{ $party->religion }}</p>
                    </div>
                    <div class="grid grid-cols-2 gap-2 pt-3">
                        <h5 class="font-semibold text-blue-950">Tribe</h5>
                        <p class="text-base text-gray-600">{{ $party->tribe }}</p>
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
                <h3>Party Info</h3>
            </div>
            <div class="flex h-full flex-col gap-3 divide-y-2 divide-gray-300 p-4">
                {{-- <div class="grid grid-cols-2 gap-2 pt-3">
                    <h5 class="font-semibold text-blue-950">Status</h5>
                    <p class="text-base text-gray-600">{{ $party->status?->name }}</p>
                </div> --}}
                {{-- @if ($party->offences->isNotEmpty())
                    <div class="grid grid-cols-2 gap-2 pt-3">
                        <h5 class="font-semibold text-blue-950">Offences</h5>
                        <div class="flex flex-col gap-2">
                            <ul class="ml-6 list-disc text-base text-gray-600">
                                @foreach ($party->offences as $offence)
                                    <li>{{ $offence->name }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif --}}
                <div class="grid grid-cols-2 gap-2 pt-3">
                    <h5 class="font-semibold text-blue-950">Date Added</h5>
                    <p class="text-base text-gray-600">{{ $party->created_at->format('F jS, Y') }}</p>
                </div>
                <div class="grid grid-cols-2 gap-2 pt-3">
                    <h5 class="font-semibold text-blue-950">Last Updated</h5>
                    <p class="text-base text-gray-600">{{ $party->updated_at->format('F jS, Y') }}</p>
                </div>
            </div>
        </div>
        {{-- End Info --}}
    </div>
</div>
