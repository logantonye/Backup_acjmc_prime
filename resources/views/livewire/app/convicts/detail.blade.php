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
                        class="cursor-pointer whitespace-nowrap">Convict Info</h4>
                </div>
                <a target="__blank"
                   href="{{ route('convict.pdf', ['id' => $convict->id]) }}"
                   class="hidden-print ml-auto mt-auto flex h-max items-center gap-3 rounded-full bg-blue-950 p-2 font-semibold text-white md:py-3 md:pl-4 md:pr-8">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         viewBox="0 0 24 24"
                         fill="currentColor"
                         class="h-6">
                        <path fill-rule="evenodd"
                              d="M5.625 1.5c-1.036 0-1.875.84-1.875 1.875v17.25c0 1.035.84 1.875 1.875 1.875h12.75c1.035 0 1.875-.84 1.875-1.875V12.75A3.75 3.75 0 0016.5 9h-1.875a1.875 1.875 0 01-1.875-1.875V5.25A3.75 3.75 0 009 1.5H5.625z"
                              clip-rule="evenodd" />
                        <path
                              d="M12.971 1.816A5.23 5.23 0 0114.25 5.25v1.875c0 .207.168.375.375.375H16.5a5.23 5.23 0 013.434 1.279 9.768 9.768 0 00-6.963-6.963z" />
                    </svg>
                    <span class="hidden md:block">Print details</span>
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
                    @if ($convict->image)
                        <img src="{{ $convict->image->file() }}"
                             alt="{{ $convict->fullName() }}"
<<<<<<< HEAD
                             class="aspect-3/4 w-full rounded-lg border border-gray-300 object-cover" />
                    @else
                        <div class="aspect-3/4 w-full rounded-lg border border-gray-300 bg-gray-100 p-4">
=======
                             class="aspect-[3/4] w-full rounded-lg border border-gray-300 object-cover" />
                    @else
                        <div class="aspect-[3/4] w-full rounded-lg border border-gray-300 bg-gray-100 p-4">
>>>>>>> main
                            <div class="flex h-full items-center justify-center">
                                <p class="text-6xl font-bold text-gray-400">
                                    {{ substr($convict->fname, 0, 1) }}{{ substr($convict->lname, 0, 1) }}</p>
                            </div>
                        </div>
                    @endif
                </div>
                <div class="col-span-2 flex flex-col gap-3 divide-y-2 divide-gray-300">
                    <div class="grid grid-cols-2 gap-2">
                        <h5 class="font-semibold text-blue-950">Full Name</h5>
                        <p class="text-base text-gray-600">{{ $convict->fullName() }}</p>
                    </div>
                    @if ($convict->mname)
                        <div class="grid grid-cols-2 gap-2 pt-3">
                            <h5 class="font-semibold text-blue-950">Other Names</h5>
                            <p class="text-base text-gray-600">{{ $convict->mname }}</p>
                        </div>
                    @endif
                    <div class="grid grid-cols-2 gap-2 pt-3">
                        <h5 class="font-semibold text-blue-950">Phone Number</h5>
                        <p class="text-base text-gray-600">{{ $convict->phone_number }}</p>
                    </div>
                    @if ($convict->occupation)
                        <div class="grid grid-cols-2 gap-2 pt-3">
                            <h5 class="font-semibold text-blue-950">Occupation</h5>
                            <p class="text-base text-gray-600">{{ $convict->occupation }}</p>
                        </div>
                    @endif
                    <div class="grid grid-cols-2 gap-2 pt-3">
                        <h5 class="font-semibold text-blue-950">State</h5>
                        <p class="text-base text-gray-600">{{ $convict->state }}</p>
                    </div>
                    <div class="grid grid-cols-2 gap-2 pt-3">
                        <h5 class="font-semibold text-blue-950">LGA</h5>
                        <p class="text-base text-gray-600">{{ $convict->lga }}</p>
                    </div>
                    <div class="grid grid-cols-2 gap-2 pt-3">
                        <h5 class="font-semibold text-blue-950">Nationality</h5>
                        <p class="text-base text-gray-600">{{ $convict->nationality }}</p>
                    </div>
                    <div class="grid grid-cols-2 gap-2 pt-3">
                        <h5 class="font-semibold text-blue-950">Date of Birth</h5>
                        <p class="text-base text-gray-600">{{ $convict->dob?->format('F jS, Y') }}</p>
                    </div>
                    <div class="grid grid-cols-2 gap-2 pt-3">
                        <h5 class="font-semibold text-blue-950">Religion</h5>
                        <p class="text-base text-gray-600">{{ $convict->religion }}</p>
                    </div>
                    <div class="grid grid-cols-2 gap-2 pt-3">
                        <h5 class="font-semibold text-blue-950">Tribe</h5>
                        <p class="text-base text-gray-600">{{ $convict->tribe }}</p>
                    </div>
                    <div class="grid grid-cols-2 gap-2 pt-3">
                        <h5 class="font-semibold text-blue-950">Gender</h5>
                        <p class="text-base text-gray-600">{{ $convict->gender }}</p>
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
                <h3>Convict Info</h3>
            </div>
            <div class="flex h-full flex-col gap-3 divide-y-2 divide-gray-300 p-4">
                {{-- <div class="grid grid-cols-2 gap-2 pt-3">
                    <h5 class="font-semibold text-blue-950">Status</h5>
                    <p class="text-base text-gray-600">{{ $convict->status?->name }}</p>
                </div> --}}
                <div class="grid grid-cols-2 gap-2 pt-3">
                    <h5 class="font-semibold text-blue-950">Category</h5>
                    <p class="text-base text-gray-600">{{ $convict->category?->name }}</p>
                </div>
                @if ($convict->offences->isNotEmpty())
                    <div class="grid grid-cols-2 gap-2 pt-3">
                        <h5 class="font-semibold text-blue-950">Offences</h5>
                        <div class="flex flex-col gap-2">
                            @foreach ($convict->offences as $offence)
                                <p class="text-base text-gray-600">{{ $offence->name }}</p>
                            @endforeach
                        </div>
                    </div>
                @endif
                <div class="grid grid-cols-2 gap-2 pt-3">
                    <h5 class="font-semibold text-blue-950">Convicted Location</h5>
                    <p class="text-base text-gray-600">
                        {{ $convict->convictable?->name ?? $convict->convictable?->fullName() }}</p>
                </div>
                {{-- @if ($convict->category_id == 2) --}}
                @if ($convict->court_number)
                    <div class="grid grid-cols-2 gap-2 pt-3">
                        <h5 class="font-semibold text-blue-950">Court Number</h5>
                        <p class="text-base text-gray-600">{{ $convict->court_number }}</p>
                    </div>
                @endif
                @if ($convict->charge_number)
                    <div class="grid grid-cols-2 gap-2 pt-3">
                        <h5 class="font-semibold text-blue-950">Charge Number</h5>
                        <p class="text-base text-gray-600">{{ $convict->charge_number }}</p>
                    </div>
                @endif
                @if ($convict->court_name)
                    <div class="grid grid-cols-2 gap-2 pt-3">
                        <h5 class="font-semibold text-blue-950">Court Name</h5>
                        <p class="text-base text-gray-600">{{ $convict->court_name }}</p>
                    </div>
                @endif
                @if ($convict->magistrate_judge)
                    <div class="grid grid-cols-2 gap-2 pt-3">
                        <h5 class="font-semibold text-blue-950">
                            @if (str_contains($convict->convictable->user->roles->first()->name, 'hight-court'))
                                Judge Name
                            @else
                                Magistrate Name
                            @endif
                        </h5>
                        <p class="text-base text-gray-600">{{ $convict->magistrate_judge }}</p>
                    </div>
                @endif
                @if ($convict->convicted_at)
                    <div class="grid grid-cols-2 gap-2 pt-3">
                        <h5 class="font-semibold text-blue-950">Date of Conviction</h5>
                        <p class="text-base text-gray-600">{{ $convict->convicted_at->format('F jS, Y') }}</p>
                    </div>
                @endif
                @if ($convict->sentence)
                    <div class="grid grid-cols-2 gap-2 pt-3">
                        <h5 class="font-semibold text-blue-950">Sentence Information</h5>
                        <p class="text-base text-gray-600">{{ $convict->sentence }}</p>
                    </div>
                @endif
                {{-- @endif --}}
                <div class="grid grid-cols-2 gap-2 pt-3">
                    <h5 class="font-semibold text-blue-950">Date Added</h5>
                    <p class="text-base text-gray-600">{{ $convict->created_at->format('F jS, Y') }}</p>
                </div>
                {{-- <div class="grid grid-cols-2 gap-2 pt-3">
                    <h5 class="font-semibold text-blue-950">Last Updated</h5>
                    <p class="text-base text-gray-600">{{ $convict->updated_at->format('F jS, Y') }}</p>
                </div> --}}
            </div>
        </div>
        {{-- End Info --}}
    </div>
</div>
