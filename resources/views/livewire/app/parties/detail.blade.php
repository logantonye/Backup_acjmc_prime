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
            @php
                $fullName = trim($party->fullName());
                $prosecutorName = trim($party->prosecutor ?? '');
                $divisionName = trim($party->division ?? '');
                $primaryLabel =
                    $fullName !== ''
                        ? $fullName
                        : ($prosecutorName !== ''
                            ? $prosecutorName
                            : ($divisionName !== ''
                                ? $divisionName
                                : 'Not Provided'));
                $secondarySegments = [];
                if ($prosecutorName !== '' && $prosecutorName !== $primaryLabel) {
                    $secondarySegments[] = $prosecutorName;
                }
                if ($divisionName !== '' && $divisionName !== $primaryLabel) {
                    $secondarySegments[] = $divisionName;
                }
                $secondaryLabel = implode(' • ', array_unique(array_filter($secondarySegments)));

                $initialSources = array_values(
                    array_filter(
                        [$party->fname, $party->lname, $prosecutorName, $divisionName],
                        fn($value) => filled($value),
                    ),
                );

                $initials = '';
                foreach ($initialSources as $source) {
                    $initials .= strtoupper(substr(trim((string) $source), 0, 1));
                    if (strlen($initials) >= 2) {
                        $initials = substr($initials, 0, 2);
                        break;
                    }
                }
                if ($initials === '') {
                    $initials = 'NA';
                } elseif (strlen($initials) === 1) {
                    $initials .= $initials;
                }

                $detailRows = [];
                if ($fullName !== '') {
                    $detailRows[] = ['label' => 'Full Name', 'value' => $fullName];
                }
                if ($prosecutorName !== '') {
<<<<<<< HEAD
                    $detailRows[] = ['label' => 'Prosecuting Agency', 'value' => $prosecutorName];
=======
                    $detailRows[] = ['label' => 'Prosecutor', 'value' => $prosecutorName];
>>>>>>> main
                }
                if ($divisionName !== '') {
                    $detailRows[] = ['label' => 'Division', 'value' => $divisionName];
                }
                if (filled($party->phone)) {
                    $detailRows[] = ['label' => 'Phone Number', 'value' => $party->phone];
                }
                if (filled($party->nationality)) {
                    $detailRows[] = ['label' => 'Nationality', 'value' => $party->nationality];
                }
                if (filled($party->state)) {
                    $detailRows[] = ['label' => 'State', 'value' => $party->state];
                }
                if (filled($party->lga)) {
                    $detailRows[] = ['label' => 'LGA', 'value' => $party->lga];
                }
                if ($party->dob) {
                    $detailRows[] = ['label' => 'Date of Birth', 'value' => $party->dob->format('F jS, Y')];
                }
                if (filled($party->occupation)) {
                    $detailRows[] = ['label' => 'Occupation', 'value' => $party->occupation];
                }
                if (filled($party->gender)) {
                    $detailRows[] = ['label' => 'Gender', 'value' => ucfirst($party->gender)];
                }
                if (filled($party->religion)) {
                    $detailRows[] = ['label' => 'Religion', 'value' => $party->religion];
                }
                if (filled($party->tribe)) {
                    $detailRows[] = ['label' => 'Tribe', 'value' => $party->tribe];
                }
            @endphp
            <ul class="flex grid-cols-3 flex-col gap-6 p-4 md:grid">
                {{-- <div class="flex flex-col gap-2">
                    <h5 class="font-semibold text-blue-950">Photo</h5>
                    @if ($party->image)
<<<<<<< HEAD
                        <div class="aspect-3/4 w-full overflow-hidden rounded-lg border-2 border-gray-300">
=======
                        <div class="aspect-[3/4] w-full overflow-hidden rounded-lg border-2 border-gray-300">
>>>>>>> main
                            <img src="{{ $party->image->file() }}"
                                 alt="{{ $primaryLabel }}'s photo"
                                 class="h-full w-full object-cover" />
                        </div>
                    @else
                        <div
<<<<<<< HEAD
                             class="flex aspect-3/4 w-full items-center justify-center overflow-hidden rounded-lg border-2 border-gray-300 bg-gray-100 text-4xl font-bold text-gray-400">
=======
                             class="flex aspect-[3/4] w-full items-center justify-center overflow-hidden rounded-lg border-2 border-gray-300 bg-gray-100 text-4xl font-bold text-gray-400">
>>>>>>> main
                            {{ $initials }}
                        </div>
                    @endif
                    @if ($secondaryLabel !== '')
                        <p class="rounded bg-blue-50 px-3 py-1 text-sm text-blue-600">{{ $secondaryLabel }}</p>
                    @endif
                </div> --}}
                <div class="col-span-3 flex flex-col gap-3 divide-y-2 divide-gray-300">
                    @forelse ($detailRows as $row)
                        <div class="{{ $loop->first ? '' : 'pt-3' }} grid grid-cols-2 gap-2">
                            <h5 class="font-semibold text-blue-950">{{ $row['label'] }}</h5>
                            <p class="text-base text-gray-600">{{ $row['value'] }}</p>
                        </div>
                    @empty
                        <p class="py-3 text-sm text-gray-500">No additional personal details provided.</p>
                    @endforelse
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
                {{-- <div class="grid grid-cols-2 gap-2 pt-3">
                    <h5 class="font-semibold text-blue-950">Last Updated</h5>
                    <p class="text-base text-gray-600">{{ $party->updated_at->format('F jS, Y') }}</p>
                </div> --}}
            </div>
        </div>
        {{-- End Info --}}
    </div>
</div>
