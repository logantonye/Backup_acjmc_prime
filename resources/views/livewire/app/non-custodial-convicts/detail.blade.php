<div x-data="{ selectedTab: 'detail' }"
     class="flex h-full flex-col gap-4 p-4 md:gap-6 md:p-6">
    <div class="flex flex-col gap-6 pb-6 print:grid-cols-1 print:gap-0">
        <div class="bg-white p-4 shadow">
            <div x-on:keydown.right.prevent="$focus.wrap().next()"
                 x-on:keydown.left.prevent="$focus.wrap().previous()"
                 class="flex items-center gap-4">
                <div class="flex items-center gap-4 overflow-x-auto">
                    <h4 x-on:click="selectedTab = 'detail'"
                        :class="selectedTab === 'detail' ? 'text-black' : 'text-gray-400'"
                        class="cursor-pointer whitespace-nowrap font-medium">
                        Personal Details</h4><span class="text-gray-400">|</span>
                    <h4 x-on:click="selectedTab = 'info'"
                        :class="selectedTab === 'info' ? 'text-black' : 'text-gray-400'"
                        class="cursor-pointer whitespace-nowrap font-medium">
                        Court Info</h4><span class="text-gray-400">|</span>
                    @if ($convict->surety)
                        <h4 x-on:click="selectedTab = 'surety'"
                            :class="selectedTab === 'surety' ? 'text-black' : 'text-gray-400'"
                            class="cursor-pointer whitespace-nowrap font-medium">
                            Guarantor Details</h4><span class="text-gray-400">|</span>
                    @endif
                    <h4 x-on:click="selectedTab = 'status'"
                        :class="selectedTab === 'status' ? 'text-black' : 'text-gray-400'"
                        class="cursor-pointer whitespace-nowrap font-medium">
                        Status & Remarks</h4>
                </div>
                <a target="__blank"
                   href="{{ route('non-custodial-convict.pdf', ['id' => $convict->id]) }}"
                   class="hidden-print ml-auto mt-auto flex h-max items-center gap-3 rounded-full bg-blue-950 p-2 font-semibold text-white md:py-3 md:pl-4 md:pr-8">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         viewBox="0 0 24 24"
                         fill="currentColor"
                         aria-hidden="true"
                         data-slot="icon"
                         class="h-6">
                        <path fill-rule="evenodd"
                              d="M7.875 1.5C6.839 1.5 6 2.34 6 3.375v2.99c-.426.053-.851.11-1.274.174-1.454.218-2.476 1.483-2.476 2.917v6.294a3 3 0 0 0 3 3h.27l-.155 1.705A1.875 1.875 0 0 0 7.232 22.5h9.536a1.875 1.875 0 0 0 1.867-2.045L18.48 18.5h.27a3 3 0 0 0 3-3V9.456c0-1.434-1.022-2.7-2.476-2.917A48.716 48.716 0 0 0 18 6.366V3.375c0-1.036-.84-1.875-1.875-1.875h-8.25ZM16.5 6.205v-2.83A.375.375 0 0 0 16.125 3h-8.25a.375.375 0 0 0-.375.375v2.83a49.353 49.353 0 0 1 9 0Zm-.217 8.265c.178.018.317.16.333.337l.526 5.784a.375.375 0 0 1-.374.409H7.232a.375.375 0 0 1-.374-.409l.526-5.784a.373.373 0 0 1 .333-.337 41.741 41.741 0 0 1 8.566 0Zm.967-3.97a.75.75 0 0 1 .75-.75h.008a.75.75 0 0 1 .75.75v.008a.75.75 0 0 1-.75.75H18a.75.75 0 0 1-.75-.75V10.5ZM15 9.75a.75.75 0 0 0-.75.75v.008c0 .414.336.75.75.75h.008a.75.75 0 0 0 .75-.75V10.5a.75.75 0 0 0-.75-.75H15Z"
                              clip-rule="evenodd"></path>
                        <path d="M6 7.5h3v-1.5H6v1.5Z"></path>
                    </svg>
                    <span class="hidden whitespace-nowrap md:block">Print details</span>
                </a>
            </div>
        </div>

        {{-- Personal Details Tab --}}
        <div x-cloak
             x-show="selectedTab == 'detail'"
             class="h-max bg-white shadow md:col-span-2 print:break-after-page">
            <div class="flex items-center justify-between border-b-2 border-gray-300 p-4">
                <div>
                    <h3>Personal Details</h3>
                    <p>{{ $convict->name }}</p>
                    {{-- <p>{{ $convict->name }} - Custody Number: {{ $convict->custody_number }}</p> --}}
                </div>
            </div>
            <ul class="flex grid-cols-3 flex-col gap-6 p-4 md:grid">
                <div class="flex flex-col gap-2">
                    <h5 class="font-semibold text-blue-950">Image of Convict</h5>
                    <div class="flex aspect-square items-center justify-center border text-zinc-500">
                        @if ($convict->image)
                            <img src="{{ $convict->image->file() }}"
                                 alt="Convict Image"
                                 class="h-full w-full object-cover">
                        @else
                            <span>No Image</span>
                        @endif
                    </div>
                </div>
                <div class="col-span-2 flex flex-col gap-3 divide-y-2 divide-gray-300">
                    <div class="grid grid-cols-2 gap-2 pt-3">
                        <h5 class="font-semibold text-blue-950">Full Name</h5>
                        <p class="text-base text-gray-600">{{ $convict->name }}</p>
                    </div>
                    <div class="grid grid-cols-2 gap-2 pt-3">
                        <h5 class="font-semibold text-blue-950">Gender</h5>
                        <p class="text-base text-gray-600">{{ Str::of($convict->gender)->title() }}</p>
                    </div>
                    <div class="grid grid-cols-2 gap-2 pt-3">
                        <h5 class="font-semibold text-blue-950">Marital Status</h5>
                        <p class="text-base text-gray-600">{{ $convict->marital_status ?? 'N/A' }}</p>
                    </div>
                    <div class="grid grid-cols-2 gap-2 pt-3">
                        <h5 class="font-semibold text-blue-950">Contact Address</h5>
                        <p class="text-base text-gray-600">{{ $convict->contact_address ?? 'N/A' }}</p>
                    </div>
                    <div class="grid grid-cols-2 gap-2 pt-3">
                        <h5 class="font-semibold text-blue-950">Residential Address</h5>
                        <p class="text-base text-gray-600">{{ $convict->residential_address ?? 'N/A' }}</p>
                    </div>
                    <div class="grid grid-cols-2 gap-2 pt-3">
                        <h5 class="font-semibold text-blue-950">Residential LGA</h5>
                        <p class="text-base text-gray-600">{{ $convict->residential_lga ?? 'N/A' }}</p>
                    </div>
                    <div class="grid grid-cols-2 gap-2 pt-3">
                        <h5 class="font-semibold text-blue-950">Phone/Email</h5>
                        <p class="text-base text-gray-600">{{ $convict->phone_email ?? 'N/A' }}</p>
                    </div>
                    <div class="grid grid-cols-2 gap-2 pt-3">
                        <h5 class="font-semibold text-blue-950">Date of Conviction</h5>
                        <p class="text-base text-gray-600">{{ $convict->admitted_at?->format('F jS, Y') ?? 'N/A' }}</p>
                    </div>
                </div>
                <hr class="col-span-3 border">
                <!-- Next of Kin Information -->
                <div class="col-span-3">
                    <h4 class="mb-4 font-semibold text-blue-950">Next of Kin Information</h4>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="flex flex-col gap-2">
                            <h5 class="text-zinc-500">Kin Name</h5>
                            <p class="text-lg">{{ $convict->kin_name ?? 'N/A' }}</p>
                        </div>
                        <div class="flex flex-col gap-2">
                            <h5 class="text-zinc-500">Relationship</h5>
                            <p class="text-lg">{{ $convict->kin_relationship ?? 'N/A' }}</p>
                        </div>
                        <div class="flex flex-col gap-2">
                            <h5 class="text-zinc-500">Kin Address</h5>
                            <p class="text-lg">{{ $convict->kin_address ?? 'N/A' }}</p>
                        </div>
                        <div class="flex flex-col gap-2">
                            <h5 class="text-zinc-500">Kin Phone/Email</h5>
                            <p class="text-lg">{{ $convict->kin_phone_email ?? 'N/A' }}</p>
                        </div>
                    </div>
                </div>
                <hr class="col-span-3 border">
                <!-- Offences -->
                <div class="col-span-3 flex flex-col gap-2">
                    <h5 class="font-semibold text-blue-950">Offences</h5>
                    <div class="flex flex-wrap gap-2">
                        @forelse ($convict->offences as $offence)
                            <div class="flex flex-col items-center rounded-full bg-gray-100 px-3 py-1 text-sm">
                                <span class="mr-2">{{ $offence->name }}</span>
                            </div>
                        @empty
                            <span class="text-gray-500">No offences recorded</span>
                        @endforelse
                    </div>
                </div>
            </ul>
        </div>

        {{-- Court Info Tab --}}
        <div x-cloak
             x-show="selectedTab == 'info'"
             class="flex h-max flex-col bg-white shadow print:relative print:top-0 print:break-after-page">
            <div class="border-b-2 border-gray-300 p-4">
                <h3>Court Information</h3>
            </div>
            <div class="flex h-full flex-col gap-3 divide-y-2 divide-gray-300 p-4">
                {{-- <div class="grid grid-cols-2 gap-2 pt-3">
                    <h5 class="font-semibold text-blue-950">Court Type</h5>
                    <p class="text-base text-gray-600">
                        @php
                            $courtType = $convict->court?->profileable_type;
                        @endphp
                        {{ $courtType ? split_by_capitals(class_basename($courtType)) : 'N/A' }}
                    </p>
                </div> --}}
                <div class="grid grid-cols-2 gap-2 pt-3">
                    <h5 class="font-semibold text-blue-950">Charge/Case Number</h5>
                    <p class="text-base text-gray-600">{{ $convict->charge_number ?? 'N/A' }}</p>
                </div>
                <div class="grid grid-cols-2 gap-2 pt-3">
                    <h5 class="font-semibold text-blue-950">Judge/Magistrate</h5>
                    <p class="text-base text-gray-600">{{ $convict->judge_magistrate ?? 'N/A' }}</p>
                </div>
                <div class="grid grid-cols-2 gap-2 pt-3">
                    <h5 class="font-semibold text-blue-950">Judicial Division</h5>
                    <p class="text-base text-gray-600">{{ $convict->judicial_division ?? 'N/A' }}</p>
                </div>
                {{-- <div class="grid grid-cols-2 gap-2 pt-3">
                    <h5 class="font-semibold text-blue-950">Assigned Court Contact</h5>
                    <p class="text-base text-gray-600">{{ $convict->court?->profile->fullName() ?? 'N/A' }}</p>
                </div> --}}
                {{-- <div class="grid grid-cols-2 gap-2 pt-3">
                    <h5 class="font-semibold text-blue-950">Section of the Law</h5>
                    <p class="text-base text-gray-600">{{ $convict->section_of_law ?? 'N/A' }}</p>
                </div> --}}
                <div class="grid grid-cols-2 gap-2 pt-3">
                    <h5 class="font-semibold text-blue-950">Sentence</h5>
                    <p class="text-base text-gray-600">{{ $convict->sentence ?? 'N/A' }}</p>
                </div>
                <div class="grid grid-cols-2 gap-2 pt-3">
                    <h5 class="font-semibold text-blue-950">Prosecuting Agency</h5>
                    <p class="text-base text-gray-600">{{ $convict->prosecuting_agency ?? 'N/A' }}</p>
                </div>
            </div>
        </div>

        {{-- Guarantor Tab --}}
        @if ($convict->surety)
            <div x-cloak
                 x-show="selectedTab == 'surety'"
                 class="h-max bg-white shadow md:col-span-2 print:break-after-page">
                <div class="flex items-center justify-between border-b-2 border-gray-300 p-4">
                    <div>
                        <h3>Guarantor Details</h3>
                    </div>
                </div>
                <ul class="flex flex-col gap-3 divide-y-2 divide-gray-300 p-4">
                    <div class="grid grid-cols-2 gap-2 pt-3">
                        <h5 class="font-semibold text-blue-950">Guarantor Name</h5>
                        <p class="text-base text-gray-600">{{ $convict->surety->name ?? 'N/A' }}</p>
                    </div>
                    <div class="grid grid-cols-2 gap-2 pt-3">
                        <h5 class="font-semibold text-blue-950">Gender</h5>
                        <p class="text-base text-gray-600">{{ $convict->surety->gender ?? 'N/A' }}</p>
                    </div>
                    <div class="grid grid-cols-2 gap-2 pt-3">
                        <h5 class="font-semibold text-blue-950">Date of Birth</h5>
                        <p class="text-base text-gray-600">{{ $convict->surety->dob?->format('F jS, Y') ?? 'N/A' }}
                        </p>
                    </div>
                    <div class="grid grid-cols-2 gap-2 pt-3">
                        <h5 class="font-semibold text-blue-950">Nationality</h5>
                        <p class="text-base text-gray-600">{{ $convict->surety->nationality ?? 'N/A' }}</p>
                    </div>
                    <div class="grid grid-cols-2 gap-2 pt-3">
                        <h5 class="font-semibold text-blue-950">State of Origin</h5>
                        <p class="text-base text-gray-600">{{ $convict->surety->state ?? 'N/A' }}</p>
                    </div>
                    <div class="grid grid-cols-2 gap-2 pt-3">
                        <h5 class="font-semibold text-blue-950">LGA</h5>
                        <p class="text-base text-gray-600">{{ $convict->surety->lga ?? 'N/A' }}</p>
                    </div>
                    <div class="grid grid-cols-2 gap-2 pt-3">
                        <h5 class="font-semibold text-blue-950">Occupation</h5>
                        <p class="text-base text-gray-600">{{ $convict->surety->occupation ?? 'N/A' }}</p>
                    </div>
                    <div class="grid grid-cols-2 gap-2 pt-3">
                        <h5 class="font-semibold text-blue-950">Address</h5>
                        <p class="text-base text-gray-600">{{ $convict->surety->address ?? 'N/A' }}</p>
                    </div>
                    @if ($convict->surety->bailed_at)
                        <div class="grid grid-cols-2 gap-2 pt-3">
                            <h5 class="font-semibold text-blue-950">Date Bailed</h5>
                            <p class="text-base text-gray-600">
                                {{ $convict->surety->bailed_at?->format('F jS, Y') ?? 'N/A' }}</p>
                        </div>
                    @endif
                </ul>
            </div>
        @endif

        {{-- Status & Remarks Tab --}}
        <div x-cloak
             x-show="selectedTab == 'status'"
             class="sticky top-28 flex h-max flex-col bg-white shadow">
            <div class="border-b-2 border-gray-300 p-4">
                <h3>Convict Status & Information</h3>
            </div>
            <div class="flex h-full flex-col gap-6 p-4">
                <div class="flex flex-col gap-2">
                    <h5 class="text-zinc-500">Custody Category</h5>
                    <p class="text-lg">{{ $convict->category->name }}</p>
                </div>
                <div class="flex flex-col gap-2">
                    <h5 class="text-zinc-500">Status</h5>
                    <p class="text-lg">{{ $convict->status->name }}</p>
                </div>
                <div class="flex flex-col gap-2">
                    <h5 class="text-zinc-500">Date of Release</h5>
                    <p class="text-lg">{{ $convict->released_at?->format('F jS, Y') ?? 'Not Released' }}</p>
                </div>
                <div class="flex flex-col gap-2">
                    <h5 class="text-zinc-500">Remarks</h5>
                    <p class="text-lg">{!! $convict->remark ?? 'No remarks' !!}</p>
                </div>
            </div>
        </div>
    </div>
</div>
