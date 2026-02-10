<div x-data="{ selectedTab: 'general' }"
     class="flex h-full flex-col gap-4 p-4 md:gap-6 md:p-6">
    <div class="flex flex-col gap-6 divide-y-2 divide-gray-300 pb-6 print:min-h-screen print:grid-cols-1 print:gap-0">
        <div class="bg-white p-4 shadow">
            <div class="flex items-center gap-4">
                <div class="flex items-center gap-4 overflow-x-auto">
                    <h4 x-on:click="selectedTab = 'general'"
                        :class="selectedTab == 'general' ? 'text-blue-950' : 'text-gray-400'"
                        class="cursor-pointer whitespace-nowrap">
                        General Details</h4>
                    <span class="text-gray-400">|</span>
                    <h4 x-on:click="selectedTab = 'info'"
                        :class="selectedTab == 'info' ? 'text-blue-950' : 'text-gray-400'"
                        class="cursor-pointer whitespace-nowrap">
                        Return Info</h4>
                </div>
                <a target="__blank"
                   href="{{ route('return.pdf', ['id' => $return->id]) }}"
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

        <div x-cloak
             x-show="selectedTab === 'general'"
             class="h-max bg-white shadow md:col-span-2">
            <div class="flex justify-between border-b-2 border-gray-300 p-4">
                <div class="">
                    <h3 class="print:text-xl print:font-semibold">General Details</h3>
                </div>
            </div>
            <ul class="flex flex-col gap-3 divide-y-2 divide-gray-300 p-4">
                <!-- Part A - Basic Information -->
                <div class="col-span-2 pb-3 pt-3">
                    <h4 class="mb-4 text-lg font-bold text-blue-950">Part A - Basic Information</h4>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <h5 class="font-semibold text-blue-950">Court Name</h5>
                            <p class="text-gray-600">{{ $return->court_name ?? 'N/A' }}</p>
                        </div>

                        @if ($return->isMagistrateCourt())
                            <div>
                                <h5 class="font-semibold text-blue-950">Magistrate Name</h5>
                                <p class="text-gray-600">{{ $return->magistrate_name ?? 'N/A' }}</p>
                            </div>
                        @endif

                        @if ($return->isHighCourt())
                            <div>
                                <h5 class="font-semibold text-blue-950">Judge Name</h5>
                                <p class="text-gray-600">{{ $return->judge_name ?? 'N/A' }}</p>
                            </div>
                            <div>
                                <h5 class="font-semibold text-blue-950">Judicial Division</h5>
                                <p class="text-gray-600">{{ $return->judicial_division ?? 'N/A' }}</p>
                            </div>
                        @endif

                        <div>
                            <h5 class="font-semibold text-blue-950">Title of Returns</h5>
                            <p class="text-gray-600">{{ $return->title }}</p>
                        </div>

                        <div>
                            <h5 class="font-semibold text-blue-950">Return Type</h5>
                            <p class="text-gray-600">{{ $return->type?->name }}</p>
                        </div>

                        <div>
                            <h5 class="font-semibold text-blue-950">Quarter Assigned</h5>
                            <p class="text-gray-600">{{ $return->quarter?->name ?? 'N/A' }}</p>
                        </div>

                        <div>
                            <h5 class="font-semibold text-blue-950">Period of Returns</h5>
                            <p class="text-gray-600">
                                {{ $return->started_at?->format('M d, Y') }} -
                                {{ $return->ended_at?->format('M d, Y') }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Magistrate Court - Brought Forward -->
                @if ($return->isMagistrateCourt())
                    <div class="col-span-2 pb-3 pt-3">
                        <h4 class="mb-4 text-lg font-semibold text-blue-950">Cases/Applications Brought Forward</h4>
                        <div class="grid grid-cols-2 gap-4 md:grid-cols-3">
                            <div>
                                <h5 class="font-semibold text-blue-950">Criminal Charges</h5>
                                <p class="text-gray-600">{{ $return->bf_criminal_charges }}</p>
                            </div>
                            <div>
                                <h5 class="font-semibold text-blue-950">Remand Applications</h5>
                                <p class="text-gray-600">{{ $return->bf_remand_applications }}</p>
                            </div>
                            <div>
                                <h5 class="font-semibold text-blue-950">Continued Detention</h5>
                                <p class="text-gray-600">{{ $return->bf_continued_detention }}</p>
                            </div>
                            <div>
                                <h5 class="font-semibold text-blue-950">Private Complaints</h5>
                                <p class="text-gray-600">{{ $return->bf_private_complaints }}</p>
                            </div>
                            <div>
                                <h5 class="font-semibold text-blue-950">Old DPP Cases</h5>
                                <p class="text-gray-600">{{ $return->bf_old_dpp_cases }}</p>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- High Court - Brought Forward -->
                @if ($return->isHighCourt())
                    <div class="col-span-2 pb-3 pt-3">
                        <h4 class="mb-4 text-lg font-semibold text-blue-950">Cases/Applications Brought Forward</h4>
                        <div class="grid grid-cols-2 gap-4 md:grid-cols-3">
                            <div>
                                <h5 class="font-semibold text-blue-950">Criminal Cases</h5>
                                <p class="text-gray-600">{{ $return->bf_criminal_cases_hc }}</p>
                            </div>
                            <div>
                                <h5 class="font-semibold text-blue-950">Bail Applications</h5>
                                <p class="text-gray-600">{{ $return->bf_bail_applications }}</p>
                            </div>
                            <div>
                                <h5 class="font-semibold text-blue-950">Criminal Appeals</h5>
                                <p class="text-gray-600">{{ $return->bf_criminal_appeals }}</p>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Part B - Assigned Cases -->
                <div class="col-span-2 pb-3 pt-3">
                    <h4 class="mb-4 text-lg font-bold text-blue-950">Part B - Cases/Applications Assigned within the
                        Quarter</h4>

                    @if ($return->isMagistrateCourt())
                        @php
                            $assignedCategories = [
                                'Criminal Case' => 'i. Criminal Charges Assigned',
                                'Remand Application' => 'ii. Remand Applications Assigned',
                                'Continued Detention' => 'iii. Continued Detention Applications Assigned',
                                'Private Complaints' => 'iv. Private Complaints Assigned',
                                'Old DPP Case' => 'v. Old DPP Cases Assigned',
                            ];
                        @endphp

                        @foreach ($assignedCategories as $categoryType => $categoryLabel)
                            @php
                                $categoryCases = $return->cases->filter(fn($case) =>
                                    $case->pivot->section_type == 'assigned' &&
                                    $case->pivot->category_type == $categoryType
                                );
                            @endphp
                            <div class="mb-4">
                                <h5 class="mb-2 font-semibold text-gray-700">{{ $categoryLabel }}</h5>
                                @if ($categoryCases->isNotEmpty())
                                    <div class="grid grid-cols-1 gap-3 md:grid-cols-2">
                                        @foreach ($categoryCases as $case)
                                            <a wire:navigate
                                               href="{{ route('case.detail', ['id' => $case->id]) }}"
                                               class="flex items-center gap-4 rounded-lg border border-gray-300 p-3 hover:border-blue-950">
                                                <div class="flex flex-col gap-1">
                                                    <p class="font-semibold">{{ $case->charge_number }} -
                                                        {{ $case->court_number }}</p>
                                                    <p class="text-sm text-gray-600">{{ $case->category?->name }} -
                                                        {{ $case->status?->name }}</p>
                                                </div>
                                            </a>
                                        @endforeach
                                    </div>
                                @else
                                    <p class="text-sm text-gray-500">No cases linked</p>
                                @endif
                            </div>
                        @endforeach
                    @elseif ($return->courtCases->isNotEmpty())
                        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                            @foreach ($return->courtCases->filter(fn($case) => $case->pivot->section_type == 'assigned') as $case)
                                <a wire:navigate
                                   href="{{ route('case.court.detail', ['id' => $case->id]) }}"
                                   class="flex items-center gap-4 rounded-lg border border-gray-300 p-4 hover:border-blue-950">
                                    <div class="flex flex-col gap-1">
                                        <p class="font-semibold">{{ $case->charge_number }} -
                                            {{ $case->court_number }}</p>
                                        <p class="text-sm text-gray-600">{{ $case->category?->name }} -
                                            {{ $case->status?->name }}</p>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-600">No cases assigned in this quarter</p>
                    @endif
                </div>

                <!-- Part C - Disposed Cases -->
                <div class="col-span-2 pb-3 pt-3">
                    <h4 class="mb-4 text-lg font-bold text-blue-950">Part C - Cases/Applications Disposed within the
                        Quarter</h4>

                    @if ($return->isMagistrateCourt())
                        @php
                            $disposedCategories = [
                                'Criminal Case' => 'vi. Criminal Charges Disposed',
                                'Remand Application' => 'vii. Remand Applications Disposed',
                                'Continued Detention' => 'viii. Continued Detention Applications Disposed',
                                'Private Complaints' => 'ix. Private Complaints Disposed',
                                'Old DPP Case' => 'x. Old DPP Cases Disposed',
                            ];
                        @endphp

                        @foreach ($disposedCategories as $categoryType => $categoryLabel)
                            @php
                                $categoryCases = $return->cases->filter(fn($case) =>
                                    $case->pivot->section_type == 'disposed' &&
                                    $case->pivot->category_type == $categoryType
                                );
                            @endphp
                            <div class="mb-4">
                                <h5 class="mb-2 font-semibold text-gray-700">{{ $categoryLabel }}</h5>
                                @if ($categoryCases->isNotEmpty())
                                    <div class="grid grid-cols-1 gap-3 md:grid-cols-2">
                                        @foreach ($categoryCases as $case)
                                            <a wire:navigate
                                               href="{{ route('case.detail', ['id' => $case->id]) }}"
                                               class="flex items-center gap-4 rounded-lg border border-gray-300 p-3 hover:border-blue-950">
                                                <div class="flex flex-col gap-1">
                                                    <p class="font-semibold">{{ $case->charge_number }} -
                                                        {{ $case->court_number }}</p>
                                                    <p class="text-sm text-gray-600">{{ $case->category?->name }} -
                                                        {{ $case->status?->name }}</p>
                                                </div>
                                            </a>
                                        @endforeach
                                    </div>
                                @else
                                    <p class="text-sm text-gray-500">No cases linked</p>
                                @endif
                            </div>
                        @endforeach
                    @elseif ($return->courtCases->isNotEmpty())
                        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                            @foreach ($return->courtCases->filter(fn($case) => $case->pivot->section_type == 'disposed') as $case)
                                <a wire:navigate
                                   href="{{ route('case.court.detail', ['id' => $case->id]) }}"
                                   class="flex items-center gap-4 rounded-lg border border-gray-300 p-4 hover:border-blue-950">
                                    <div class="flex flex-col gap-1">
                                        <p class="font-semibold">{{ $case->charge_number }} -
                                            {{ $case->court_number }}</p>
                                        <p class="text-sm text-gray-600">{{ $case->category?->name }} -
                                            {{ $case->status?->name }}</p>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-600">No cases disposed in this quarter</p>
                    @endif
                </div>

                <!-- Part D - Pending Cases -->
                <div class="col-span-2 pb-3 pt-3">
                    <h4 class="mb-4 text-lg font-bold text-blue-950">Part D - Cases/Applications Pending at End of
                        Quarter</h4>

                    @if ($return->isMagistrateCourt())
                        <div class="grid grid-cols-2 gap-4 md:grid-cols-3">
                            <div>
                                <h5 class="font-semibold text-blue-950">Criminal Charges</h5>
                                <p class="text-gray-600">{{ $return->pending_criminal_charges }}</p>
                            </div>
                            <div>
                                <h5 class="font-semibold text-blue-950">Remand Applications</h5>
                                <p class="text-gray-600">{{ $return->pending_remand_applications }}</p>
                            </div>
                            <div>
                                <h5 class="font-semibold text-blue-950">Continued Detention</h5>
                                <p class="text-gray-600">{{ $return->pending_continued_detention }}</p>
                            </div>
                            <div>
                                <h5 class="font-semibold text-blue-950">Private Complaints</h5>
                                <p class="text-gray-600">{{ $return->pending_private_complaints }}</p>
                            </div>
                            <div>
                                <h5 class="font-semibold text-blue-950">Old DPP Cases</h5>
                                <p class="text-gray-600">{{ $return->pending_old_dpp_cases }}</p>
                            </div>
                        </div>
                    @endif

                    @if ($return->isHighCourt())
                        <div class="grid grid-cols-2 gap-4 md:grid-cols-3">
                            <div>
                                <h5 class="font-semibold text-blue-950">Criminal Cases</h5>
                                <p class="text-gray-600">{{ $return->pending_criminal_cases_hc }}</p>
                            </div>
                            <div>
                                <h5 class="font-semibold text-blue-950">Bail Applications</h5>
                                <p class="text-gray-600">{{ $return->pending_bail_applications }}</p>
                            </div>
                            <div>
                                <h5 class="font-semibold text-blue-950">Criminal Appeals</h5>
                                <p class="text-gray-600">{{ $return->pending_criminal_appeals }}</p>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Files -->
                @if ($return->files->isNotEmpty())
                    <div class="col-span-2 pb-3 pt-3">
                        <h4 class="mb-4 text-lg font-semibold text-blue-950">Attached Files</h4>
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            @foreach ($return->files as $file)
                                <a href="{{ asset('storage/' . $file->path) }}"
                                   target="_blank"
                                   class="flex items-center gap-3 rounded-lg border border-gray-300 p-3 hover:border-blue-950">
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                         viewBox="0 0 24 24"
                                         fill="currentColor"
                                         class="h-6 w-6 text-blue-950">
                                        <path fill-rule="evenodd"
                                              d="M5.625 1.5c-1.036 0-1.875.84-1.875 1.875v17.25c0 1.035.84 1.875 1.875 1.875h12.75c1.035 0 1.875-.84 1.875-1.875V12.75A3.75 3.75 0 0016.5 9h-1.875a1.875 1.875 0 01-1.875-1.875V5.25A3.75 3.75 0 009 1.5H5.625z"
                                              clip-rule="evenodd" />
                                    </svg>
                                    <span class="text-sm">{{ basename($file->path) }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </ul>
        </div>

        <!-- Info Tab -->
        <div x-cloak
             x-show="selectedTab === 'info'"
             class="h-max bg-white shadow md:col-span-2">
            <div class="flex justify-between border-b-2 border-gray-300 p-4">
                <div class="">
                    <h3 class="print:text-xl print:font-semibold">Return Information</h3>
                </div>
            </div>
            <ul class="flex flex-col gap-3 divide-y-2 divide-gray-300 p-4">
                <div class="grid grid-cols-2 gap-2 pb-3 pt-3">
                    <h5 class="font-semibold text-blue-950">Submitted By</h5>
                    <p class="text-gray-600">{{ $return->returnable?->fullName() ?? 'N/A' }}</p>
                </div>
                <div class="grid grid-cols-2 gap-2 pb-3 pt-3">
                    <h5 class="font-semibold text-blue-950">Status</h5>
                    <p class="text-gray-600">{{ ucfirst(str_replace('_', ' ', $return->status)) }}</p>
                </div>
                <div class="grid grid-cols-2 gap-2 pb-3 pt-3">
                    <h5 class="font-semibold text-blue-950">Submitted At</h5>
                    <p class="text-gray-600">{{ $return->created_at?->format('M d, Y h:i A') }}</p>
                </div>
            </ul>
        </div>
    </div>
</div>
