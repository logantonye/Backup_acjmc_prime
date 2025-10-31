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
                <div class="grid grid-cols-2 gap-2 pb-3 pt-3">
                    <h5 class="font-semibold text-blue-950">Return Type</h5>
                    <p class="whitespace-pre-wrap break-words text-base text-gray-600">{{ $return->type?->name }}</p>
                </div>
                <div class="grid grid-cols-2 gap-2 pb-3 pt-3">
                    <h5 class="font-semibold text-blue-950">Cases Forwarded</h5>
                    <p class="whitespace-pre-wrap break-words text-base text-gray-600">{{ $return->cases_forwarded }}
                    </p>
                </div>
                <div class="grid grid-cols-2 gap-2 pb-3 pt-3">
                    <h5 class="font-semibold text-blue-950">Cases Disposed</h5>
                    <p class="whitespace-pre-wrap break-words text-base text-gray-600">{{ $return->cases_disposed }}</p>
                </div>
                <div class="grid grid-cols-2 gap-2 pb-3 pt-3">
                    <h5 class="font-semibold text-blue-950">Bail Applications</h5>
                    <p class="whitespace-pre-wrap break-words text-base text-gray-600">{{ $return->bail_applications }}
                    </p>
                </div>
                <div class="grid grid-cols-2 gap-2 pb-3 pt-3">
                    <h5 class="font-semibold text-blue-950">Remand Applications Brought Forward</h5>
                    <p class="whitespace-pre-wrap break-words text-base text-gray-600">
                        {{ $return->remand_applications }}</p>
                </div>
                <div class="grid grid-cols-2 gap-2 pb-3 pt-3">
                    <h5 class="font-semibold text-blue-950">DPP Cases Brought Forward</h5>
                    <p class="whitespace-pre-wrap break-words text-base text-gray-600">{{ $return->dpp_cases }}</p>
                </div>
                <div class="grid grid-cols-2 gap-2 pb-3 pt-3">
                    <h5 class="font-semibold text-blue-950">Private Complaints Brought Forward</h5>
                    <p class="whitespace-pre-wrap break-words text-base text-gray-600">{{ $return->private_complaints }}
                    </p>
                </div>
                <div class="grid grid-cols-2 gap-2 pb-3 pt-3">
                    <h5 class="font-semibold text-blue-950">Criminal Cases Brought Forward</h5>
                    <p class="whitespace-pre-wrap break-words text-base text-gray-600">{{ $return->criminal_cases }}</p>
                </div>
                <div class="grid grid-cols-2 gap-2 pb-3 pt-3">
                    <h5 class="font-semibold text-blue-950">Disposed Old DPP Cases</h5>
                    <p class="whitespace-pre-wrap break-words text-base text-gray-600">{{ $return->d_old_dpp_cases }}
                    </p>
                </div>
                <div class="grid grid-cols-2 gap-2 pb-3 pt-3">
                    <h5 class="font-semibold text-blue-950">Disposed Remand Applications</h5>
                    <p class="whitespace-pre-wrap break-words text-base text-gray-600">
                        {{ $return->d_remand_applications }}</p>
                </div>
                <div class="grid grid-cols-2 gap-2 pb-3 pt-3">
                    <h5 class="font-semibold text-blue-950">Disposed Private Complaints</h5>
                    <p class="whitespace-pre-wrap break-words text-base text-gray-600">
                        {{ $return->d_private_complaints }}</p>
                </div>
                <div class="grid grid-cols-2 gap-2 pb-3 pt-3">
                    <h5 class="font-semibold text-blue-950">Disposed Criminal Cases</h5>
                    <p class="whitespace-pre-wrap break-words text-base text-gray-600">{{ $return->d_criminal_cases }}
                    </p>
                </div>

                @if ($return->cases->isNotEmpty())
                    <div class="col-span-2 flex flex-col gap-4 pb-3 md:col-span-1">
                        <h5 class="pt-3 font-semibold text-blue-950">Cases Brought Over from Previous Quarter</h5>
                        <div class="grid grid-cols-1 justify-start gap-6 md:grid-cols-2">
                            @foreach ($return->cases->filter(fn($case) => $case->pivot->additional == 'broughtOver') as $case)
                                <a wire:navigate
                                   href="{{ route('case.detail', ['id' => $case->id]) }}"
                                   class="flex items-center gap-4 rounded-lg border border-gray-300 p-4">
                                    <div class="flex flex-col gap-1">
                                        <p class="font-semibold">{{ $case->charge_number }} -
                                            {{ $case->court_number }}
                                        </p>
                                        <p class="text-sm text-gray-600">{{ $case->status->name }}</p>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <div class="col-span-2 flex flex-col gap-4 pb-3 md:col-span-1">
                        <h5 class="pt-3 font-semibold text-blue-950">Cases from Current Quarter</h5>
                        <div class="grid grid-cols-1 justify-start gap-6 md:grid-cols-2">
                            @foreach ($return->cases->filter(fn($case) => $case->pivot->additional == 'currentQuarter') as $case)
                                <a wire:navigate
                                   href="{{ route('case.detail', ['id' => $case->id]) }}"
                                   class="flex items-center gap-4 rounded-lg border border-gray-300 p-4">
                                    <div class="flex flex-col gap-1">
                                        <p class="font-semibold">{{ $case->charge_number }} -
                                            {{ $case->court_number }}</p>
                                        <p class="text-sm text-gray-600">{{ $case->status->name }}</p>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <div class="col-span-2 flex flex-col gap-4 pb-3 md:col-span-1">
                        <h5 class="pt-3 font-semibold text-blue-950">Criminal Cases Disposed Within the Quarter</h5>
                        <div class="grid grid-cols-1 justify-start gap-6 md:grid-cols-2">
                            @foreach ($return->cases->filter(fn($case) => $case->pivot->additional == 'disposed') as $case)
                                <a wire:navigate
                                   href="{{ route('case.detail', ['id' => $case->id]) }}"
                                   class="flex items-center gap-4 rounded-lg border border-gray-300 p-4">
                                    <div class="flex flex-col gap-1">
                                        <p class="font-semibold">{{ $case->charge_number }} -
                                            {{ $case->court_number }}</p>
                                        <p class="text-sm text-gray-600">{{ $case->status->name }}</p>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if ($return->courtCases->isNotEmpty())
                    <div class="col-span-2 flex flex-col gap-4 pb-3 md:col-span-1">
                        <h5 class="pt-3 font-semibold text-blue-950">Court Cases Brought Over from Previous Quarter</h5>
                        <div class="grid grid-cols-1 justify-start gap-6 md:grid-cols-2">
                            @foreach ($return->courtCases->filter(fn($case) => $case->pivot->additional == 'broughtOver') as $case)
                                <a wire:navigate
                                   href="{{ route('case.court.detail', ['id' => $case->id]) }}"
                                   class="flex items-center gap-4 rounded-lg border border-gray-300 p-4">
                                    <div class="flex flex-col gap-1">
                                        <p class="font-semibold">{{ $case->charge_number }} -
                                            {{ $case->court_number }}</p>
                                        <p class="text-sm text-gray-600">{{ $case->status->name }}</p>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <div class="col-span-2 flex flex-col gap-4 pb-3 md:col-span-1">
                        <h5 class="pt-3 font-semibold text-blue-950">Court Cases from Current Quarter</h5>
                        <div class="grid grid-cols-1 justify-start gap-6 md:grid-cols-2">
                            @foreach ($return->courtCases->filter(fn($case) => $case->pivot->additional == 'currentQuarter') as $case)
                                <a wire:navigate
                                   href="{{ route('case.court.detail', ['id' => $case->id]) }}"
                                   class="flex items-center gap-4 rounded-lg border border-gray-300 p-4">
                                    <div class="flex flex-col gap-1">
                                        <p class="font-semibold">{{ $case->charge_number }} -
                                            {{ $case->court_number }}</p>
                                        <p class="text-sm text-gray-600">{{ $case->status->name }}</p>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <div class="col-span-2 flex flex-col gap-4 pb-3 md:col-span-1">
                        <h5 class="pt-3 font-semibold text-blue-950">Criminal Cases Disposed Within the Quarter</h5>
                        <div class="grid grid-cols-1 justify-start gap-6 md:grid-cols-2">
                            @foreach ($return->courtCases->filter(fn($case) => $case->pivot->additional == 'disposed') as $case)
                                <a wire:navigate
                                   href="{{ route('case.court.detail', ['id' => $case->id]) }}"
                                   class="flex items-center gap-4 rounded-lg border border-gray-300 p-4">
                                    <div class="flex flex-col gap-1">
                                        <p class="font-semibold">{{ $case->charge_number }} -
                                            {{ $case->court_number }}</p>
                                        <p class="text-sm text-gray-600">{{ $case->status->name }}</p>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </ul>
            <div class="col-span-2 flex flex-col gap-4 px-4 md:col-span-1">
                <h5 class="font-semibold text-blue-950">Files Relating To Return</h5>
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 md:grid-cols-3">
                    @forelse ($return->files as $file)
                        @php
                            $fileUrl = $file->file();
                            $extension = strtolower(pathinfo(parse_url($fileUrl, PHP_URL_PATH), PATHINFO_EXTENSION));
                            $isImage = in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
                            $isPdf = $extension === 'pdf';
                            $isAudio = in_array($extension, ['mp3', 'wav', 'ogg']);
                            $isVideo = in_array($extension, ['mp4', 'webm', 'mov', 'avi']);
                        @endphp
                        <div
                             class="overflow-hidden rounded-lg border border-zinc-300 bg-white shadow-md transition-all hover:shadow-lg">
                            <div class="cursor-pointer">
                                @if ($isImage)
                                    <img src="{{ $fileUrl }}"
                                         alt="Return attachment"
                                         class="h-48 w-full rounded-t-lg object-cover">
                                @elseif ($isPdf)
                                    <iframe src="{{ $fileUrl }}"
                                            class="h-48 w-full rounded-t-lg"
                                            title="PDF preview"></iframe>
                                @elseif ($isAudio)
                                    <div class="flex h-48 w-full items-center justify-center bg-slate-100 p-4">
                                        <audio controls
                                               class="w-full">
                                            <source src="{{ $fileUrl }}"
                                                    type="audio/{{ $extension }}">
                                            Your browser does not support the audio element.
                                        </audio>
                                    </div>
                                @elseif ($isVideo)
                                    <video controls
                                           class="h-48 w-full rounded-t-lg bg-black object-cover">
                                        <source src="{{ $fileUrl }}"
                                                type="video/{{ $extension }}">
                                        Your browser does not support the video tag.
                                    </video>
                                @else
                                    <div
                                         class="flex h-48 w-full flex-col items-center justify-center gap-2 bg-slate-100 p-4 text-sm text-gray-600">
                                        <svg class="h-10 w-10 text-gray-400"
                                             fill="none"
                                             stroke="currentColor"
                                             viewBox="0 0 24 24">
                                            <path stroke-linecap="round"
                                                  stroke-linejoin="round"
                                                  stroke-width="2"
                                                  d="M12 4.354a4 4 0 110 5.292M15 9.586l3.707 3.707a1 1 0 01-1.414 1.414L14 11m1 0h-7a4 4 0 110-8 4 4 0 011.2.177" />
                                        </svg>
                                        <p class="font-semibold">{{ strtoupper($extension ?: 'FILE') }}</p>
                                        <p class="text-xs text-gray-500">Preview unavailable. Use the download link
                                            below.</p>
                                    </div>
                                @endif
                            </div>
                            <div class="border-t border-zinc-200 bg-white p-2">
                                <div class="flex items-center justify-between">
                                    <a href="{{ $fileUrl }}"
                                       download
                                       class="flex items-center text-xs text-green-600 hover:text-green-800 hover:underline">
                                        <svg class="mr-1 h-3 w-3"
                                             fill="none"
                                             stroke="currentColor"
                                             viewBox="0 0 24 24">
                                            <path stroke-linecap="round"
                                                  stroke-linejoin="round"
                                                  stroke-width="2"
                                                  d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                        </svg>
                                        Download
                                    </a>
                                    <a href="{{ $fileUrl }}"
                                       target="_blank"
                                       rel="noopener"
                                       class="text-xs text-blue-600 hover:text-blue-800 hover:underline">
                                        Open in new tab
                                    </a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-base text-gray-600">No files attached to this return.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div x-cloak
             x-show="selectedTab === 'info'"
             class="sticky top-28 flex h-max flex-col bg-white shadow print:relative print:top-0 print:mt-6 print:break-after-page">
            <div class="border-b-2 border-gray-300 p-4">
                <h3>Return Info</h3>
            </div>
            <div class="flex h-full flex-col gap-3 divide-y-2 divide-gray-300 p-4">
                <div class="grid grid-cols-2 gap-2 pt-3">
                    <h5 class="font-semibold text-blue-950">ID</h5>
                    <p class="text-base text-gray-600">{{ $return->id }}</p>
                </div>
                <div class="grid grid-cols-2 gap-2 pt-3">
                    <h5 class="font-semibold text-blue-950">Return Type</h5>
                    <p class="text-base text-gray-600">{{ $return->type?->name }}</p>
                </div>
                <div class="grid grid-cols-2 gap-2 pt-3">
                    <h5 class="font-semibold text-blue-950">Status</h5>
                    <p class="text-base text-gray-600">{{ str($return->status)->replace('_', ' ')->title() }}</p>
                </div>
                <div class="grid grid-cols-2 gap-2 pt-3">
                    <h5 class="font-semibold text-blue-950">Date Sent</h5>
                    <p class="text-base text-gray-600">{{ $return->created_at?->format('F jS, Y') }}</p>
                </div>
                <div class="grid grid-cols-2 gap-2 pt-3">
                    <h5 class="font-semibold text-blue-950">Period Start</h5>
                    <p class="text-base text-gray-600">{{ $return->started_at?->format('F jS, Y') }}</p>
                </div>
                <div class="grid grid-cols-2 gap-2 pt-3">
                    <h5 class="font-semibold text-blue-950">Period End</h5>
                    <p class="text-base text-gray-600">{{ $return->ended_at?->format('F jS, Y') }}</p>
                </div>
                <div class="grid grid-cols-2 gap-2 pt-3">
                    <h5 class="font-semibold text-blue-950">Created By</h5>
                    <p class="text-base text-gray-600">{{ $return->returnable->fullName() }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
