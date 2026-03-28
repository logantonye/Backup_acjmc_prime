@props(['user'])

<div class="flex flex-col justify-between gap-2 md:flex-row md:items-center">
    <div>
<<<<<<< HEAD
        <h3 class="text-nowrap uppercase">Welcome {{ $user->fullName() }}</h3>
=======
        <h3 class="text-nowrap">Welcome {{ $user->fullName() }}</h3>
>>>>>>> main
        <p class="hidden text-gray-400 md:block">Dashboard Reports</p>
    </div>
    <div class="flex flex-col gap-4 max-sm:w-fit sm:flex-row md:gap-6">
        <a class="flex items-center gap-2 rounded-full bg-green-600 px-4 py-2 text-white hover:bg-green-700"
           href="{{ asset('assets/app-release.apk') }}"
           download>
            <svg xmlns="http://www.w3.org/2000/svg"
                 fill="none"
                 viewBox="0 0 24 24"
                 stroke-width="1.5"
                 stroke="currentColor"
                 aria-hidden="true"
                 data-slot="icon"
                 class="h-6">
                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      d="M3 16.5v2.25A1.125 1.125 0 0 0 4.125 19.875h15.75A1.125 1.125 0 0 0 21 18.75V16.5M7.5 10.125 12 14.625m0 0 4.5-4.5M12 14.625v-9" />
            </svg>
            Download App
        </a>
        @if (auth()->user()->can('file complaints'))
            <a class="flex items-center gap-2 rounded-full bg-blue-950 px-4 py-2 text-white"
               wire:navigate
               href="{{ route('complaints.create') }}">
                <svg xmlns="http://www.w3.org/2000/svg"
                     viewBox="0 0 24 24"
                     fill="currentColor"
                     aria-hidden="true"
                     data-slot="icon"
                     class="h-6">
                    <path fill-rule="evenodd"
                          d="M12 3.75a.75.75 0 0 1 .75.75v6.75h6.75a.75.75 0 0 1 0 1.5h-6.75v6.75a.75.75 0 0 1-1.5 0v-6.75H4.5a.75.75 0 0 1 0-1.5h6.75V4.5a.75.75 0 0 1 .75-.75Z"
                          clip-rule="evenodd"></path>
                </svg>
                File Complaint
            </a>
        @endif
        @if (auth()->user()->can('create report'))
            <button x-on:click="$dispatch('show-create-report')"
                    class="flex items-center gap-2 rounded-full bg-blue-950 px-4 py-2 text-white">
                <svg xmlns="http://www.w3.org/2000/svg"
                     viewBox="0 0 24 24"
                     fill="currentColor"
                     aria-hidden="true"
                     data-slot="icon"
                     class="h-6">
                    <path fill-rule="evenodd"
                          d="M5.625 1.5H9a3.75 3.75 0 0 1 3.75 3.75v1.875c0 1.036.84 1.875 1.875 1.875H16.5a3.75 3.75 0 0 1 3.75 3.75v7.875c0 1.035-.84 1.875-1.875 1.875H5.625a1.875 1.875 0 0 1-1.875-1.875V3.375c0-1.036.84-1.875 1.875-1.875ZM12.75 12a.75.75 0 0 0-1.5 0v2.25H9a.75.75 0 0 0 0 1.5h2.25V18a.75.75 0 0 0 1.5 0v-2.25H15a.75.75 0 0 0 0-1.5h-2.25V12Z"
                          clip-rule="evenodd"></path>
                    <path
                          d="M14.25 5.25a5.23 5.23 0 0 0-1.279-3.434 9.768 9.768 0 0 1 6.963 6.963A5.23 5.23 0 0 0 16.5 7.5h-1.875a.375.375 0 0 1-.375-.375V5.25Z">
                    </path>
                </svg>
                Create Report
            </button>
        @endif
        @if (auth()->user()->can('create case'))
            <a class="flex items-center gap-2 rounded-full bg-blue-950 py-2 pl-2 pr-2 text-white md:gap-3 md:rounded-lg md:pl-4 md:pr-8 md:font-semibold"
               wire:navigate
               href="{{ route('cases.create') }}">
                <svg xmlns="http://www.w3.org/2000/svg"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke-width="1.5"
                     stroke="currentColor"
                     aria-hidden="true"
                     data-slot="icon"
                     class="h-6">
                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m3.75 9v6m3-3H9m1.5-12H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z">
                    </path>
                </svg>
                <span class="inline">Create New Case</span>
            </a>
        @endif
        @if (auth()->user()->can('create court case'))
            <a class="flex items-center gap-2 rounded-full bg-blue-950 py-2 pl-2 pr-2 text-white md:gap-3 md:rounded-lg md:pl-4 md:pr-8 md:font-semibold"
               wire:navigate
               href="{{ route('cases.court.create') }}">
                <svg xmlns="http://www.w3.org/2000/svg"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke-width="1.5"
                     stroke="currentColor"
                     aria-hidden="true"
                     data-slot="icon"
                     class="h-6">
                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m3.75 9v6m3-3H9m1.5-12H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z">
                    </path>
                </svg>
                <span class="inline">Create New Case</span>
            </a>
        @endif
    </div>
</div>
