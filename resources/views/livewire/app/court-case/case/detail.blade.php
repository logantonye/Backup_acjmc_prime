<div x-data="{ selectedTab: 'detail' }"
     class="flex h-full flex-col gap-4 p-4 md:gap-6 md:p-6">
    <div class="flex flex-col gap-6 pb-6">
        <div class="bg-white p-4 shadow">
            <h2 class="text-2xl font-semibold text-blue-950">{{ $caseTitle }}</h2>
        </div>
        <div class="bg-white p-4 shadow">
            <div class="flex items-center gap-4">
                <div class="flex items-center gap-4 overflow-x-auto">
                    <h4 x-on:click="selectedTab = 'detail'"
                        :class="selectedTab == 'detail' ? 'text-blue-950' : 'text-gray-400'"
                        class="cursor-pointer whitespace-nowrap">
                        General Details</h4><span class="text-gray-400">|</span>
                    <h4 x-on:click="selectedTab = 'info'"
                        :class="selectedTab == 'info' ? 'text-blue-950' : 'text-gray-400'"
                        class="cursor-pointer whitespace-nowrap">
                        Case Info</h4><span class="text-gray-400">|</span>
                    <h4 x-on:click="selectedTab = 'parties'"
                        :class="selectedTab == 'parties' ? 'text-blue-950' : 'text-gray-400'"
                        class="cursor-pointer whitespace-nowrap">
                        Parties Involved</h4>
                </div>
                <a class="ml-auto mt-auto flex h-max items-center gap-3 rounded-full bg-blue-950 p-2 font-semibold text-white md:py-3 md:pl-4 md:pr-8"
                   target="__blank"
                   rel="noopener"
                   href="{{ route('case.pdf', ['id' => $case->id]) }}">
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
                    <span class="hidden whitespace-nowrap md:block">Print details</span>
                </a>
            </div>
        </div>
        <div x-cloak
             x-show="selectedTab == 'detail'"
             class="h-max bg-white shadow md:col-span-2">
            <div class="flex justify-between border-b-2 border-gray-300 p-4">
                <div>
                    <h3>General Details</h3>
                </div>
            </div>
            <ul class="flex flex-col gap-3 divide-y-2 divide-gray-300 p-4">
                <div class="grid grid-cols-2 pt-3">
                    <h5 class="font-semibold text-blue-950">Charge/Application Number</h5>
                    <ul>
                        <li class="list-disc text-base text-gray-600">{{ $case->charge_number }}</li>
                        @foreach ($case->chargeNumbers as $number)
                            <li class="list-disc text-base text-gray-600">{{ $number->name }}</li>
                        @endforeach
                    </ul>
                </div>
                <div class="grid grid-cols-2 pt-3">
                    <h5 class="font-semibold text-blue-950">New Charge/Application Number</h5>
                    <ul>
                        @foreach ($case->chargeNumbers as $number)
                            <li class="list-disc text-base text-gray-600">{{ $number->name }}</li>
                        @endforeach
                    </ul>
                </div>
                <div class="grid grid-cols-2 pt-3">
                    <h5 class="font-semibold text-blue-950">Court Number</h5>
                    <p class="text-base text-gray-600">{{ $case->court_number }}</p>
                </div>
                <div class="grid grid-cols-2 pt-3">
                    <h5 class="font-semibold text-blue-950">Magistrate Name</h5>
                    <p class="text-base text-gray-600">{{ $case->magistrate_name }}</p>
                </div>
                <div class="grid grid-cols-2 pt-3">
                    <h5 class="font-semibold text-blue-950">Court Name</h5>
                    <p class="text-base text-gray-600">{{ $case->court_name }}</p>
                </div>
                <div class="grid grid-cols-2 pt-3">
                    <h5 class="font-semibold text-blue-950">
                        Magisterial District
                    </h5>
                    <p class="text-base text-gray-600">{{ $case->magisterial_district }}</p>
                </div>
                <div class="grid grid-cols-2 pt-3">
                    <h5 class="font-semibold text-blue-950">Quarter Assigned</h5>
                    <p class="text-base text-gray-600">{{ $case->quarter->name }}</p>
                </div>
                <div class="grid grid-cols-2 pt-3">
                    <h5 class="font-semibold text-blue-950">Alleged Offence(s)</h5>
                    <p class="text-base text-gray-600">{{ implode(', ', $case->offences->pluck('name')->toArray()) }}
                    </p>
                </div>
                <div class="grid grid-cols-2 pt-3">
                    <h5 class="font-semibold text-blue-950">Section of the Law</h5>
                    <p class="text-base text-gray-600">{{ implode(' ,', json_decode($case->sections_of_law, true)) }}
                    </p>
                </div>
                {{-- @if ($case->caseable)
                    <div class="grid grid-cols-2 pt-3">
                        <h5 class="font-semibold text-blue-950">Related To</h5>
                        <p class="text-base text-gray-600">
                            {{ class_basename($case->caseable_type) }}:
                            {{ $case->caseable->name ?? ($case->caseable->fullName() ?? ($case->caseable->title ?? 'N/A')) }}
                        </p>
                    </div>
                @endif --}}
            </ul>
        </div>


        <div x-cloak
             x-show="selectedTab == 'info'"
             class="flex h-max flex-col bg-white shadow">
            <div class="border-b-2 border-gray-300 p-4">
                <h3>Case Information</h3>
            </div>
            <div class="flex h-full flex-col gap-3 divide-y-2 divide-gray-300 p-4">
                <div class="grid grid-cols-2 pt-3">
                    <h5 class="font-semibold text-blue-950">Status of Matter</h5>
                    <p class="text-base text-gray-600">{{ $case->status?->name }}</p>
                </div>
                <div class="grid grid-cols-2 pt-3">
                    <h5 class="font-semibold text-blue-950">Bail Status</h5>
                    <p class="text-base text-gray-600">{{ $case->bailStatus?->name }}</p>
                </div>
                {{-- <div class="grid grid-cols-2 pt-3">
            <h5 class="text-blue-950 font-semibold">Process</h5>
            <p class="text-base text-gray-600"></p>
        </div> --}}
                <div class="grid grid-cols-2 pt-3">
                    <h5 class="font-semibold text-blue-950">Case Category</h5>
                    <p class="text-base text-gray-600">{{ $case->category->name }}</p>
                </div>
                <div class="grid grid-cols-2 pt-3">
                    <h5 class="font-semibold text-blue-950">Place of Detention</h5>
                    <p class="text-base text-gray-600">
                        {{ $case->detentionCenter?->name }}
                    </p>
                </div>
                <div class="grid grid-cols-2 pt-3">
                    <h5 class="font-semibold text-blue-950">Date Assigned To Court</h5>
                    <p class="text-base text-gray-600">{{ $case->assigned_at?->format('F jS, Y') }}</p>
                </div>
                {{-- <div class="grid grid-cols-2 pt-3">
                    <h5 class="font-semibold text-blue-950">Date of Filing</h5>
                    <p class="text-base text-gray-600">{{ $case->filled_at?->format('F jS, Y') }}</p>
                </div> --}}
                <div class="grid grid-cols-2 pt-3">
                    <h5 class="font-semibold text-blue-950">
                        Date of Arraignment / First Appearance
                    </h5>
                    <p class="text-base text-gray-600">{{ $case->arraigned_at?->format('F jS, Y') }}</p>
                </div>
                @if ($case->next_adjourned_at)
                    <div class="grid grid-cols-2 pt-3">
                        <h5 class="font-semibold text-blue-950">Next Adjourned Date</h5>
                        <p class="text-base text-gray-600">{{ $case->next_adjourned_at?->format('F jS, Y') }}</p>
                    </div>
                @endif
                @if ($case->disposed_at)
                    <div class="grid grid-cols-2 pt-3">
                        <h5 class="font-semibold text-blue-950">Date Disposed</h5>
                        <p class="text-base text-gray-600">{{ $case->disposed_at?->format('F jS, Y') }}</p>
                    </div>
                @endif
                @if ($case->judgement_outcome)
                    <div class="grid grid-cols-2 pt-3">
                        <h5 class="font-semibold text-blue-950">Judgement Outcome</h5>
                        <p class="text-base text-gray-600">{{ $case->judgement_outcome }}</p>
                    </div>
                @endif
                @if ($case->evidence)
                    <div class="grid grid-cols-2 pt-3">
                        <h5 class="font-semibold text-blue-950">Evidence</h5>
                        <div class="text-base text-gray-600">
                            @if (is_array($case->evidence))
                                <ul class="list-inside list-disc">
                                    @foreach ($case->evidence as $item)
                                        <li>{{ $item }}</li>
                                    @endforeach
                                </ul>
                            @else
                                {{ $case->evidence }}
                            @endif
                        </div>
                    </div>
                @endif
                <div class="grid grid-cols-2 pt-3">
                    <h5 class="font-semibold text-blue-950">Date Created</h5>
                    <p class="text-base text-gray-600">{{ $case->created_at?->format('F jS, Y') }}</p>
                </div>
                <div class="grid grid-cols-2 pt-3">
                    <h5 class="font-semibold text-blue-950">Last Updated</h5>
                    <p class="text-base text-gray-600">{{ $case->updated_at?->format('F jS, Y') }}</p>
                </div>
            </div>
        </div>

        <div x-cloak
             x-show="selectedTab == 'parties'"
             class="h-max bg-white shadow md:col-span-2 print:break-after-page">
            <div class="flex justify-between border-b-2 p-4">
                <div>
                    <h3>Parties Involved</h3>
                </div>
            </div>
            <div class="flex flex-col gap-6 p-4">
                @php
                    $partiesByCategory = $case->parties->groupBy(
                        fn($party) => $party->category->name ?? 'Uncategorized',
                    );
                    $categoryOrder = ['Complainant', 'Defendant/Suspect',  'Prosecuting Agency', 'Nominal Complainant',];
                @endphp

                @foreach ($categoryOrder as $categoryName)
                    @if (isset($partiesByCategory[$categoryName]) && $partiesByCategory[$categoryName]->isNotEmpty())
                        <div class="flex flex-col gap-3">
                            <h4
                                class="border-b border-blue-200 pb-2 text-base font-semibold uppercase tracking-wide text-blue-900">
                                @if($categoryName === 'Prosecuting Agency')
                                    Prosecuting {{ $partiesByCategory[$categoryName]->count() > 1 ? 'Agencies' : 'Agency' }}
                                @else
                                    {{ $categoryName }}{{ $partiesByCategory[$categoryName]->count() > 1 ? 's' : '' }}
                                @endif
                            </h4>
                            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
                                @foreach ($partiesByCategory[$categoryName] as $party)
                                    <a wire:navigate
                                       href="{{ route('parties.detail', ['id' => $party->id]) }}"
                                       class="group flex items-center gap-3 rounded-lg border border-gray-200 bg-gray-50 p-3 transition-all hover:border-blue-500 hover:bg-blue-50 hover:shadow-md">
                                        @php
                                            $fullName = trim($party->fullName());
                                            $initials = collect(explode(' ', $fullName))
                                                ->filter()
                                                ->map(fn($segment) => strtoupper(substr($segment, 0, 1)))
                                                ->take(2)
                                                ->join('');
                                            $initials = $initials !== '' ? $initials : 'NA';
                                        @endphp

                                        <div
                                             class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-blue-100 text-sm font-bold text-blue-900 group-hover:bg-blue-200">
                                            {{ $initials }}
                                        </div>

                                        <div class="min-w-0 flex-1">
                                            <p class="truncate font-semibold text-gray-900 group-hover:text-blue-900">
                                                {{ $fullName }}
                                            </p>
                                            <div class="flex flex-col">
                                                @if ($party->division)
                                                    <p class="truncate text-xs text-blue-700 font-medium">{{ $party->division }}</p>
                                                @endif
                                                @if ($party->phone)
                                                    <p class="truncate text-xs text-gray-600">{{ $party->phone }}</p>
                                                @endif
                                            </div>
                                        </div>

                                        <svg class="h-5 w-5 shrink-0 text-gray-400 transition-colors group-hover:text-blue-600"
                                             fill="none"
                                             stroke="currentColor"
                                             viewBox="0 0 24 24">
                                            <path stroke-linecap="round"
                                                  stroke-linejoin="round"
                                                  stroke-width="2"
                                                  d="M9 5l7 7-7 7" />
                                        </svg>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                @endforeach

                @if ($case->parties->isEmpty())
                    <div
                         class="flex flex-col items-center justify-center rounded-lg border-2 border-dashed border-gray-300 py-12 text-center">
                        <svg class="mb-3 h-12 w-12 text-gray-400"
                             fill="none"
                             stroke="currentColor"
                             viewBox="0 0 24 24">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        <p class="text-sm font-medium text-gray-600">No parties found</p>
                        <p class="text-xs text-gray-500">No parties have been added to this case</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
