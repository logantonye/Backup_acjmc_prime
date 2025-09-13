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
                        Report Info</h4>
                </div>
                <a target="__blank"
                   href="{{ route('report.pdf', ['id' => $report->id]) }}"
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
                    <h5 class="font-semibold text-blue-950">Report Title</h5>
                    <p class="whitespace-pre-wrap break-words text-base text-gray-600">{{ $report->title }}</p>
                </div>
                <div class="grid grid-cols-2 gap-2 pt-3">
                    <h5 class="font-semibold text-blue-950">Summary Of Report</h5>
                    <p class="whitespace-pre-wrap break-words text-base text-gray-600">
                        {!! $report->description !!}
                    </p>
                </div>

                <div class="col-span-2 flex flex-col gap-4 pb-3 md:col-span-1">
                    <h5 class="pt-3 font-semibold text-blue-950">Linked Suspect(s)</h5>
                    <div class="grid grid-cols-1 justify-start gap-6 md:grid-cols-2">
                        @forelse ($report->suspects as $suspect)
                            <div class="flex items-center gap-3">
                                <div class="flex h-12 w-12 items-center justify-center rounded-full bg-gray-100">
                                    <svg xmlns="http://www.w3.org/2000/svg"
                                         width="24"
                                         height="24"
                                         viewBox="0 0 24 24"
                                         fill="none"
                                         stroke="currentColor"
                                         stroke-width="2"
                                         stroke-linecap="round"
                                         stroke-linejoin="round"
                                         class="lucide lucide-user h-6 w-6 text-gray-400">
                                        <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"></path>
                                        <circle cx="12"
                                                cy="7"
                                                r="4"></circle>
                                    </svg>
                                </div>
                                <a wire:navigate
                                   href="{{ route('suspects.detail', ['id' => $suspect->id]) }}"
                                   class="no-underline">
                                    <div class="flex items-center gap-2 text-base font-medium text-gray-600">
                                        <div>
                                            <h4 class="font-medium text-blue-950">{{ $suspect->fullName() }}</h4>
                                            <p class="text-sm text-gray-500"></p>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        @empty
                            <p class="text-base text-gray-600">No linked suspects.</p>
                        @endforelse
                    </div>
                </div>
            </ul>
            <div class="col-span-2 flex flex-col gap-4 px-4 md:col-span-1">
                <h5 class="font-semibold text-blue-950">Files Relating To Report</h5>
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 md:grid-cols-3">
                    @forelse ($report->files as $file)
                        <div
                             class="overflow-hidden rounded-lg border border-zinc-300 bg-white shadow-md transition-all hover:shadow-lg">
                            <div class="cursor-pointer">
                                <img src="{{ $file->file() }}"
                                     alt="Report Image 1"
                                     class="h-48 w-full rounded-t-lg object-cover">
                            </div>
                            <div class="border-t border-zinc-200 bg-white p-2">
                                <div class="flex items-center justify-between"><a href="{{ $file->file() }}"
                                       download=""
                                       class="flex items-center text-xs text-green-600 hover:text-green-800 hover:underline"><svg
                                             class="mr-1 h-3 w-3"
                                             fill="none"
                                             stroke="currentColor"
                                             viewBox="0 0 24 24">
                                            <path stroke-linecap="round"
                                                  stroke-linejoin="round"
                                                  stroke-width="2"
                                                  d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4">
                                            </path>
                                        </svg>Download
                                    </a>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-base text-gray-600">No files attached to this report.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div x-cloak
             x-show="selectedTab === 'info'"
             class="sticky top-28 flex h-max flex-col bg-white shadow print:relative print:top-0 print:mt-6 print:break-after-page">
            <div class="border-b-2 border-gray-300 p-4">
                <h3>Report Info</h3>
            </div>
            <div class="flex h-full flex-col gap-3 divide-y-2 divide-gray-300 p-4">
                <div class="grid grid-cols-2 gap-2 pt-3">
                    <h5 class="font-semibold text-blue-950">ID</h5>
                    <p class="text-base text-gray-600">{{ $report->id }}</p>
                </div>
                <div class="grid grid-cols-2 gap-2 pt-3">
                    <h5 class="font-semibold text-blue-950">Report Type</h5>
                    <p class="text-base text-gray-600">{{ $report->type->name }}</p>
                </div>
                <div class="grid grid-cols-2 gap-2 pt-3">
                    <h5 class="font-semibold text-blue-950">Status</h5>
                    <p class="text-base text-gray-600">{{ $report->status }}</p>
                </div>
                <div class="grid grid-cols-2 gap-2 pt-3">
                    <h5 class="font-semibold text-blue-950">Date Opened</h5>
                    <p class="text-base text-gray-600">{{ $report->updated_at?->format('F jS, Y') }}</p>
                </div>
                <div class="grid grid-cols-2 gap-2 pt-3">
                    <h5 class="font-semibold text-blue-950">Period Of Report (Start)</h5>
                    <p class="text-base text-gray-600">{{ $report->started_at?->format('F jS, Y') }}</p>
                </div>
                <div class="grid grid-cols-2 gap-2 pt-3">
                    <h5 class="font-semibold text-blue-950">Period Of Report (End)</h5>
                    <p class="text-base text-gray-600">{{ $report->ended_at?->format('F jS, Y') }}</p>
                </div>
                <div class="grid grid-cols-2 gap-2 pt-3">
                    <h5 class="font-semibold text-blue-950">Created By</h5>
                    <p class="text-base text-gray-600">{{ $report->reportable->fullName() }}</p>
                </div>
            </div>
        </div>

    </div>
</div>
