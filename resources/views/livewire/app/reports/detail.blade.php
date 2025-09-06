<div x-data="{selectedTab: 'general'}" class="md:p-6 p-4 flex flex-col gap-4 md:gap-6 h-full">
    <div class="flex flex-col gap-6 divide-y-2 divide-gray-300 print:gap-0 print:grid-cols-1 print:min-h-screen pb-6">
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
                        Report Info</h4>
                </div>
                <a target="__blank" href="{{ route('report.pdf', ['id' => $report->id]) }}"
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
        <div x-cloak x-show="selectedTab === 'general'" class="bg-white shadow md:col-span-2 h-max">
            <div class="flex justify-between border-b-2 border-gray-300 p-4">
                <div class="">
                    <h3 class="print:text-xl print:font-semibold">General Details</h3>
                </div>
            </div>
            <ul class="p-4 flex flex-col gap-3 divide-y-2  divide-gray-300">
                <div class="grid grid-cols-2 pt-3 gap-2 pb-3">
                    <h5 class="text-blue-950 font-semibold">Report Title</h5>
                    <p class="text-base text-gray-600 whitespace-pre-wrap break-words">{{ $report->title }}</p>
                </div>
                <div class="grid grid-cols-2 pt-3 gap-2">
                    <h5 class="text-blue-950 font-semibold">Summary Of Report</h5>
                    <p class="text-base text-gray-600 whitespace-pre-wrap break-words">
                        {!! $report->description !!}
                    </p>
                </div>

                <div class="flex flex-col col-span-2 md:col-span-1 gap-4 pb-3">
                    <h5 class="text-blue-950 font-semibold pt-3">Linked Suspect(s)</h5>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 justify-start">
                        @forelse ($report->suspects as $suspect)
                        <div class="flex items-center gap-3">
                            <div class="h-12 w-12 bg-gray-100 rounded-full flex items-center justify-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" class="lucide lucide-user h-6 w-6 text-gray-400">
                                    <path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"></path>
                                    <circle cx="12" cy="7" r="4"></circle>
                                </svg>
                            </div>
                            <a wire:navigate href="{{ route('suspects.detail', ['id' => $suspect->id]) }}"
                                class="no-underline">
                                <div class="flex items-center gap-2 text-base text-gray-600 font-medium">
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
            <div class="flex flex-col col-span-2 md:col-span-1 gap-4 px-4">
                <h5 class="text-blue-950 font-semibold ">Files Relating To Report</h5>
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                    @forelse ($report->files as $file)
                    <div
                        class="border border-zinc-300 rounded-lg shadow-md overflow-hidden bg-white hover:shadow-lg transition-all">
                        <div class="cursor-pointer">
                            <img src="{{ $file->file() }}" alt="Report Image 1"
                                class="w-full h-48 object-cover rounded-t-lg">
                        </div>
                        <div class="p-2 bg-white border-t border-zinc-200">
                            <div class="flex justify-between items-center"><a href="{{ $file->file() }}" download=""
                                    class="text-xs text-green-600 hover:text-green-800 hover:underline flex items-center"><svg
                                        class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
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

        <div x-cloak x-show="selectedTab === 'info'"
            class="bg-white shadow flex flex-col h-max sticky top-28 print:relative print:top-0 print:mt-6 print:break-after-page">
            <div class="border-b-2 border-gray-300 p-4">
                <h3>Report Info</h3>
            </div>
            <div class="h-full flex flex-col gap-3 divide-y-2 divide-gray-300 p-4">
                <div class="grid grid-cols-2 pt-3 gap-2">
                    <h5 class="text-blue-950 font-semibold">ID</h5>
                    <p class="text-base text-gray-600">{{ $report->id }}</p>
                </div>
                <div class="grid grid-cols-2 pt-3 gap-2">
                    <h5 class="text-blue-950 font-semibold">Report Type</h5>
                    <p class="text-base text-gray-600">{{ $report->type->name }}</p>
                </div>
                <div class="grid grid-cols-2 pt-3 gap-2">
                    <h5 class="text-blue-950 font-semibold">Status</h5>
                    <p class="text-base text-gray-600">{{ $report->status }}</p>
                </div>
                <div class="grid grid-cols-2 pt-3 gap-2">
                    <h5 class="text-blue-950 font-semibold">Date Opened</h5>
                    <p class="text-base text-gray-600">{{ $report->updated_at?->format('F jS, Y') }}</p>
                </div>
                <div class="grid grid-cols-2 pt-3 gap-2">
                    <h5 class="text-blue-950 font-semibold">Period Of Report (Start)</h5>
                    <p class="text-base text-gray-600">{{ $report->stated_at?->format('F jS, Y') }}</p>
                </div>
                <div class="grid grid-cols-2 pt-3 gap-2">
                    <h5 class="text-blue-950 font-semibold">Period Of Report (End)</h5>
                    <p class="text-base text-gray-600">{{ $report->ended_at?->format('F jS, Y') }}</p>
                </div>
                <div class="grid grid-cols-2 pt-3 gap-2">
                    <h5 class="text-blue-950 font-semibold">Created By</h5>
                    <p class="text-base text-gray-600">{{ $report->reportable->fullName() }}</p>
                </div>
            </div>
        </div>

    </div>
</div>