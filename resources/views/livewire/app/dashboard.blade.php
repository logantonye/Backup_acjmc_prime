<div>
    <div class="md:p-6 p-4 flex flex-col gap-4 md:gap-6 h-full">
        <div class="flex flex-col md:flex-row justify-between md:items-center gap-2">
            <div>
                <h3>Welcome {{ auth()->user()->fname }} {{ auth()->user()->lname }}</h3>
                <p class="text-gray-400 hidden md:block">Dashboard Reports</p>
            </div>
            <div class="flex gap-4 md:gap-6"><a
                    class="bg-blue-950 text-white px-4 py-2 flex items-center gap-2 rounded-full"
                    href="/dashboard/cases/create"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                        fill="currentColor" aria-hidden="true" data-slot="icon" class="h-6">
                        <path fill-rule="evenodd"
                            d="M12 3.75a.75.75 0 0 1 .75.75v6.75h6.75a.75.75 0 0 1 0 1.5h-6.75v6.75a.75.75 0 0 1-1.5 0v-6.75H4.5a.75.75 0 0 1 0-1.5h6.75V4.5a.75.75 0 0 1 .75-.75Z"
                            clip-rule="evenodd"></path>
                    </svg>File Complaint</a><a
                    class="bg-blue-950 text-white px-4 py-2 flex items-center gap-2 rounded-full"
                    href="/dashboard/reports/"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                        fill="currentColor" aria-hidden="true" data-slot="icon" class="h-6">
                        <path fill-rule="evenodd"
                            d="M5.625 1.5H9a3.75 3.75 0 0 1 3.75 3.75v1.875c0 1.036.84 1.875 1.875 1.875H16.5a3.75 3.75 0 0 1 3.75 3.75v7.875c0 1.035-.84 1.875-1.875 1.875H5.625a1.875 1.875 0 0 1-1.875-1.875V3.375c0-1.036.84-1.875 1.875-1.875ZM12.75 12a.75.75 0 0 0-1.5 0v2.25H9a.75.75 0 0 0 0 1.5h2.25V18a.75.75 0 0 0 1.5 0v-2.25H15a.75.75 0 0 0 0-1.5h-2.25V12Z"
                            clip-rule="evenodd"></path>
                        <path
                            d="M14.25 5.25a5.23 5.23 0 0 0-1.279-3.434 9.768 9.768 0 0 1 6.963 6.963A5.23 5.23 0 0 0 16.5 7.5h-1.875a.375.375 0 0 1-.375-.375V5.25Z">
                        </path>
                    </svg>Create Report</a></div>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6"><a class="no-underline" href="/dashboard/open">
                <div
                    class="bg-red-50 shadow p-4 flex flex-col md:flex-row md:gap-4 md:items-center cursor-pointer hover:shadow-lg transition duration-200">
                    <div class="flex justify-between items-end">
                        <div
                            class="md:h-14 md:w-14 h-8 w-8 flex justify-center items-center rounded-full bg-white text-red-600">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                aria-hidden="true" data-slot="icon" class="md:h-8 h-6">
                                <path d="M11.625 16.5a1.875 1.875 0 1 0 0-3.75 1.875 1.875 0 0 0 0 3.75Z"></path>
                                <path fill-rule="evenodd"
                                    d="M5.625 1.5H9a3.75 3.75 0 0 1 3.75 3.75v1.875c0 1.036.84 1.875 1.875 1.875H16.5a3.75 3.75 0 0 1 3.75 3.75v7.875c0 1.035-.84 1.875-1.875 1.875H5.625a1.875 1.875 0 0 1-1.875-1.875V3.375c0-1.036.84-1.875 1.875-1.875Zm6 16.5c.66 0 1.277-.19 1.797-.518l1.048 1.048a.75.75 0 0 0 1.06-1.06l-1.047-1.048A3.375 3.375 0 1 0 11.625 18Z"
                                    clip-rule="evenodd"></path>
                                <path
                                    d="M14.25 5.25a5.23 5.23 0 0 0-1.279-3.434 9.768 9.768 0 0 1 6.963 6.963A5.23 5.23 0 0 0 16.5 7.5h-1.875a.375.375 0 0 1-.375-.375V5.25Z">
                                </path>
                            </svg>
                        </div>
                        <h4 class="text-2xl text-red-600 md:hidden font-medium">2</h4>
                    </div>
                    <div class="flex flex-col text-right md:text-start font-semibold h-max">
                        <h4 class="text-3xl text-red-600 hidden md:block">2</h4>
                        <p class="md:text-sm text-xs -mt-1 text-red-400 font-normal">Complaint(s)</p>
                    </div>
                </div>
            </a><a class="no-underline" href="/dashboard/suspects">
                <div
                    class="bg-green-50 shadow p-4 flex flex-col md:flex-row md:gap-4 md:items-center cursor-pointer hover:shadow-lg transition duration-200">
                    <div class="flex justify-between items-end">
                        <div
                            class="md:h-14 md:w-14 h-8 w-8 flex justify-center items-center rounded-full bg-white text-green-600">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                aria-hidden="true" data-slot="icon" class="md:h-8 h-6">
                                <path
                                    d="M4.5 6.375a4.125 4.125 0 1 1 8.25 0 4.125 4.125 0 0 1-8.25 0ZM14.25 8.625a3.375 3.375 0 1 1 6.75 0 3.375 3.375 0 0 1-6.75 0ZM1.5 19.125a7.125 7.125 0 0 1 14.25 0v.003l-.001.119a.75.75 0 0 1-.363.63 13.067 13.067 0 0 1-6.761 1.873c-2.472 0-4.786-.684-6.76-1.873a.75.75 0 0 1-.364-.63l-.001-.122ZM17.25 19.128l-.001.144a2.25 2.25 0 0 1-.233.96 10.088 10.088 0 0 0 5.06-1.01.75.75 0 0 0 .42-.643 4.875 4.875 0 0 0-6.957-4.611 8.586 8.586 0 0 1 1.71 5.157v.003Z">
                                </path>
                            </svg>
                        </div>
                        <h4 class="text-2xl text-green-600 md:hidden font-medium">1</h4>
                    </div>
                    <div class="flex flex-col text-right md:text-start font-semibold h-max">
                        <h4 class="text-3xl text-green-600 hidden md:block">1</h4>
                        <p class="md:text-sm text-xs -mt-1 text-green-400 font-normal">Suspect(s)</p>
                    </div>
                </div>
            </a><a class="no-underline" href="/dashboard">
                <div
                    class="bg-yellow-50 shadow p-4 flex flex-col md:flex-row md:gap-4 md:items-center cursor-pointer hover:shadow-lg transition duration-200">
                    <div class="flex justify-between items-end">
                        <div
                            class="md:h-14 md:w-14 h-8 w-8 flex justify-center items-center rounded-full bg-white text-amber-600">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                aria-hidden="true" data-slot="icon" class="md:h-8 h-6">
                                <path fill-rule="evenodd"
                                    d="M5.625 1.5H9a3.75 3.75 0 0 1 3.75 3.75v1.875c0 1.036.84 1.875 1.875 1.875H16.5a3.75 3.75 0 0 1 3.75 3.75v7.875c0 1.035-.84 1.875-1.875 1.875H5.625a1.875 1.875 0 0 1-1.875-1.875V3.375c0-1.036.84-1.875 1.875-1.875Zm6.905 9.97a.75.75 0 0 0-1.06 0l-3 3a.75.75 0 1 0 1.06 1.06l1.72-1.72V18a.75.75 0 0 0 1.5 0v-4.19l1.72 1.72a.75.75 0 1 0 1.06-1.06l-3-3Z"
                                    clip-rule="evenodd"></path>
                                <path
                                    d="M14.25 5.25a5.23 5.23 0 0 0-1.279-3.434 9.768 9.768 0 0 1 6.963 6.963A5.23 5.23 0 0 0 16.5 7.5h-1.875a.375.375 0 0 1-.375-.375V5.25Z">
                                </path>
                            </svg>
                        </div>
                        <h4 class="text-2xl text-amber-600 md:hidden font-medium">0</h4>
                    </div>
                    <div class="flex flex-col text-right md:text-start font-semibold h-max">
                        <h4 class="text-3xl text-amber-600 hidden md:block">0</h4>
                        <p class="md:text-sm text-xs -mt-1 text-amber-400 font-normal">Complaints Transferred</p>
                    </div>
                </div>
            </a><a class="no-underline" href="/dashboard/close">
                <div
                    class="bg-blue-50 shadow p-4 flex flex-col md:flex-row md:gap-4 md:items-center cursor-pointer hover:shadow-lg transition duration-200">
                    <div class="flex justify-between items-end">
                        <div
                            class="md:h-14 md:w-14 h-8 w-8 flex justify-center items-center rounded-full bg-white text-blue-600">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                aria-hidden="true" data-slot="icon" class="md:h-8 h-6">
                                <path fill-rule="evenodd"
                                    d="M9 1.5H5.625c-1.036 0-1.875.84-1.875 1.875v17.25c0 1.035.84 1.875 1.875 1.875h12.75c1.035 0 1.875-.84 1.875-1.875V12.75A3.75 3.75 0 0 0 16.5 9h-1.875a1.875 1.875 0 0 1-1.875-1.875V5.25A3.75 3.75 0 0 0 9 1.5Zm6.61 10.936a.75.75 0 1 0-1.22-.872l-3.236 4.53L9.53 14.47a.75.75 0 0 0-1.06 1.06l2.25 2.25a.75.75 0 0 0 1.14-.094l3.75-5.25Z"
                                    clip-rule="evenodd"></path>
                                <path
                                    d="M12.971 1.816A5.23 5.23 0 0 1 14.25 5.25v1.875c0 .207.168.375.375.375H16.5a5.23 5.23 0 0 1 3.434 1.279 9.768 9.768 0 0 0-6.963-6.963Z">
                                </path>
                            </svg>
                        </div>
                        <h4 class="text-2xl text-blue-600 md:hidden font-medium">0</h4>
                    </div>
                    <div class="flex flex-col text-right md:text-start font-semibold h-max">
                        <h4 class="text-3xl text-blue-600 hidden md:block">0</h4>
                        <p class="md:text-sm text-xs -mt-1 text-blue-400 font-normal">Complaints Closed</p>
                    </div>
                </div>
            </a><a class="no-underline" href="/dashboard/detention">
                <div
                    class="bg-red-50 shadow p-4 flex flex-col md:flex-row md:gap-4 md:items-center cursor-pointer hover:shadow-lg transition duration-200">
                    <div class="flex justify-between items-end">
                        <div
                            class="md:h-14 md:w-14 h-8 w-8 flex justify-center items-center rounded-full bg-white text-red-600">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                aria-hidden="true" data-slot="icon" class="md:h-8 h-6">
                                <path fill-rule="evenodd"
                                    d="M12 1.5a5.25 5.25 0 0 0-5.25 5.25v3a3 3 0 0 0-3 3v6.75a3 3 0 0 0 3 3h10.5a3 3 0 0 0 3-3v-6.75a3 3 0 0 0-3-3v-3c0-2.9-2.35-5.25-5.25-5.25Zm3.75 8.25v-3a3.75 3.75 0 1 0-7.5 0v3h7.5Z"
                                    clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <h4 class="text-2xl text-red-600 md:hidden font-medium">0</h4>
                    </div>
                    <div class="flex flex-col text-right md:text-start font-semibold h-max">
                        <h4 class="text-3xl text-red-600 hidden md:block">0</h4>
                        <p class="md:text-sm text-xs -mt-1 text-red-400 font-normal">Suspects In Detention</p>
                    </div>
                </div>
            </a><a class="no-underline" href="/dashboard/court">
                <div
                    class="bg-green-50 shadow p-4 flex flex-col md:flex-row md:gap-4 md:items-center cursor-pointer hover:shadow-lg transition duration-200">
                    <div class="flex justify-between items-end">
                        <div
                            class="md:h-14 md:w-14 h-8 w-8 flex justify-center items-center rounded-full bg-white text-green-600">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                aria-hidden="true" data-slot="icon" class="md:h-8 h-6">
                                <path fill-rule="evenodd"
                                    d="M12 2.25a.75.75 0 0 1 .75.75v.756a49.106 49.106 0 0 1 9.152 1 .75.75 0 0 1-.152 1.485h-1.918l2.474 10.124a.75.75 0 0 1-.375.84A6.723 6.723 0 0 1 18.75 18a6.723 6.723 0 0 1-3.181-.795.75.75 0 0 1-.375-.84l2.474-10.124H12.75v13.28c1.293.076 2.534.343 3.697.776a.75.75 0 0 1-.262 1.453h-8.37a.75.75 0 0 1-.262-1.453c1.162-.433 2.404-.7 3.697-.775V6.24H6.332l2.474 10.124a.75.75 0 0 1-.375.84A6.723 6.723 0 0 1 5.25 18a6.723 6.723 0 0 1-3.181-.795.75.75 0 0 1-.375-.84L4.168 6.241H2.25a.75.75 0 0 1-.152-1.485 49.105 49.105 0 0 1 9.152-1V3a.75.75 0 0 1 .75-.75Zm4.878 13.543 1.872-7.662 1.872 7.662h-3.744Zm-9.756 0L5.25 8.131l-1.872 7.662h3.744Z"
                                    clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <h4 class="text-2xl text-green-600 md:hidden font-medium">1</h4>
                    </div>
                    <div class="flex flex-col text-right md:text-start font-semibold h-max">
                        <h4 class="text-3xl text-green-600 hidden md:block">1</h4>
                        <p class="md:text-sm text-xs -mt-1 text-green-400 font-normal">Complaints Charged To Court</p>
                    </div>
                </div>
            </a><a class="no-underline" href="/dashboard/with-warrant">
                <div
                    class="bg-blue-50 shadow p-4 flex flex-col md:flex-row md:gap-4 md:items-center cursor-pointer hover:shadow-lg transition duration-200">
                    <div class="flex justify-between items-end">
                        <div
                            class="md:h-14 md:w-14 h-8 w-8 flex justify-center items-center rounded-full bg-white text-blue-600">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                aria-hidden="true" data-slot="icon" class="md:h-8 h-6">
                                <path fill-rule="evenodd"
                                    d="M2.25 12c0-5.385 4.365-9.75 9.75-9.75s9.75 4.365 9.75 9.75-4.365 9.75-9.75 9.75S2.25 17.385 2.25 12ZM12 8.25a.75.75 0 0 1 .75.75v3.75a.75.75 0 0 1-1.5 0V9a.75.75 0 0 1 .75-.75Zm0 8.25a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Z"
                                    clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <h4 class="text-2xl text-blue-600 md:hidden font-medium">1</h4>
                    </div>
                    <div class="flex flex-col text-right md:text-start font-semibold h-max">
                        <h4 class="text-3xl text-blue-600 hidden md:block">1</h4>
                        <p class="md:text-sm text-xs -mt-1 text-blue-400 font-normal">Arrest(s) Made With Warrant</p>
                    </div>
                </div>
            </a><a class="no-underline" href="/dashboard/without-warrant">
                <div
                    class="bg-green-50 shadow p-4 flex flex-col md:flex-row md:gap-4 md:items-center cursor-pointer hover:shadow-lg transition duration-200">
                    <div class="flex justify-between items-end">
                        <div
                            class="md:h-14 md:w-14 h-8 w-8 flex justify-center items-center rounded-full bg-white text-green-600">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                aria-hidden="true" data-slot="icon" class="md:h-8 h-6">
                                <path fill-rule="evenodd"
                                    d="M11.484 2.17a.75.75 0 0 1 1.032 0 11.209 11.209 0 0 0 7.877 3.08.75.75 0 0 1 .722.515 12.74 12.74 0 0 1 .635 3.985c0 5.942-4.064 10.933-9.563 12.348a.749.749 0 0 1-.374 0C6.314 20.683 2.25 15.692 2.25 9.75c0-1.39.223-2.73.635-3.985a.75.75 0 0 1 .722-.516l.143.001c2.996 0 5.718-1.17 7.734-3.08ZM12 8.25a.75.75 0 0 1 .75.75v3.75a.75.75 0 0 1-1.5 0V9a.75.75 0 0 1 .75-.75ZM12 15a.75.75 0 0 0-.75.75v.008c0 .414.336.75.75.75h.008a.75.75 0 0 0 .75-.75v-.008a.75.75 0 0 0-.75-.75H12Z"
                                    clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <h4 class="text-2xl text-green-600 md:hidden font-medium">0</h4>
                    </div>
                    <div class="flex flex-col text-right md:text-start font-semibold h-max">
                        <h4 class="text-3xl text-green-600 hidden md:block">0</h4>
                        <p class="md:text-sm text-xs -mt-1 text-green-400 font-normal">Arrest(s) Made Without Warrant
                        </p>
                    </div>
                </div>
            </a></div>
        <div class="grid md:grid-cols-3 gap-6">
            <div class="bg-white shadow md:col-span-3 h-max">
                <div class="border-b border-gray-200-2 border-gray-200 p-4 flex justify-between">
                    <h3>Recent Complaints</h3><a class="flex gap-1 items-center" href="/dashboard/cases">View more<svg
                            xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                            aria-hidden="true" data-slot="icon" class="h-4">
                            <path fill-rule="evenodd"
                                d="M16.28 11.47a.75.75 0 0 1 0 1.06l-7.5 7.5a.75.75 0 0 1-1.06-1.06L14.69 12 7.72 5.03a.75.75 0 0 1 1.06-1.06l7.5 7.5Z"
                                clip-rule="evenodd"></path>
                        </svg></a>
                </div>
                <ul class="p-4 flex flex-col">
                    <li class="md:grid flex justify-between grid-cols-7 py-4 border-b border-gray-200">
                        <div class="col-span-2 flex items-center gap-2"><a
                                class="h-10 aspect-square rounded-full bg-blue-100 text-blue-950 flex justify-center items-center"
                                href="/dashboard/cases/42de4319"><svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"
                                    data-slot="icon" class="h-6">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z">
                                    </path>
                                </svg></a><a class="flex flex-col" href="/dashboard/cases/42de4319">
                                <h3 class="font-semibold text-xs max-w-[300px] truncate">phone was stolen</h3>
                                <p class="text-xs">hin&amp;#039;</p>
                            </a></div>
                        <div class="md:flex col-span-2 flex flex-col text-sm">
                            <h3 class="font-semibold text-xs">Date</h3>
                            <div class="text-sm">18 Aug 2025</div>
                        </div>
                        <div class="flex items-center justify-between col-span-1 md:col-span-3 gap-6 mt-2 md:mt-0">
                            <div class="flex-col hidden md:flex">
                                <h3 class="font-semibold text-xs">Status</h3>
                                <div class="text-amber-700 text-sm">Concluded Investigation</div>
                            </div><button class="flex gap-2 md:pr-4 items-center cursor-pointer"
                                id="headlessui-menu-button-:r8:" type="button" aria-haspopup="menu"
                                aria-expanded="false" data-headlessui-state=""><svg xmlns="http://www.w3.org/2000/svg"
                                    fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                    aria-hidden="true" data-slot="icon" class="h-6">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 6.75a.75.75 0 1 1 0-1.5.75.75 0 0 1 0 1.5ZM12 12.75a.75.75 0 1 1 0-1.5.75.75 0 0 1 0 1.5ZM12 18.75a.75.75 0 1 1 0-1.5.75.75 0 0 1 0 1.5Z">
                                    </path>
                                </svg></button>
                        </div>
                    </li>
                    <li class="md:grid flex justify-between grid-cols-7 py-4 border-b border-gray-200">
                        <div class="col-span-2 flex items-center gap-2"><a
                                class="h-10 aspect-square rounded-full bg-blue-100 text-blue-950 flex justify-center items-center"
                                href="/dashboard/cases/e61b0f02"><svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"
                                    data-slot="icon" class="h-6">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z">
                                    </path>
                                </svg></a><a class="flex flex-col" href="/dashboard/cases/e61b0f02">
                                <h3 class="font-semibold text-xs max-w-[300px] truncate">Stealing</h3>
                                <p class="text-xs">sdfksdf</p>
                            </a></div>
                        <div class="md:flex col-span-2 flex flex-col text-sm">
                            <h3 class="font-semibold text-xs">Date</h3>
                            <div class="text-sm">18 Aug 2025</div>
                        </div>
                        <div class="flex items-center justify-between col-span-1 md:col-span-3 gap-6 mt-2 md:mt-0">
                            <div class="flex-col hidden md:flex">
                                <h3 class="font-semibold text-xs">Status</h3>
                                <div class="text-amber-700 text-sm">Charged To Court</div>
                            </div><button class="flex gap-2 md:pr-4 items-center cursor-pointer"
                                id="headlessui-menu-button-:re:" type="button" aria-haspopup="menu"
                                aria-expanded="false" data-headlessui-state=""><svg xmlns="http://www.w3.org/2000/svg"
                                    fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                    aria-hidden="true" data-slot="icon" class="h-6">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 6.75a.75.75 0 1 1 0-1.5.75.75 0 0 1 0 1.5ZM12 12.75a.75.75 0 1 1 0-1.5.75.75 0 0 1 0 1.5ZM12 18.75a.75.75 0 1 1 0-1.5.75.75 0 0 1 0 1.5Z">
                                    </path>
                                </svg></button>
                        </div>
                    </li>
                </ul>
            </div>
            <div class="bg-white shadow md:col-span-3 h-max">
                <div class="border-b border-gray-200-2 border-gray-200 p-4 flex justify-between">
                    <h3>Recent Reports</h3><a class="flex gap-1 items-center" href="/dashboard/reports">View more<svg
                            xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                            aria-hidden="true" data-slot="icon" class="h-4">
                            <path fill-rule="evenodd"
                                d="M16.28 11.47a.75.75 0 0 1 0 1.06l-7.5 7.5a.75.75 0 0 1-1.06-1.06L14.69 12 7.72 5.03a.75.75 0 0 1 1.06-1.06l7.5 7.5Z"
                                clip-rule="evenodd"></path>
                        </svg></a>
                </div>
                <ul class="p-4 flex flex-col">
                    <p>No reports found</p>
                </ul>
            </div>
            <div class="bg-white shadow md:col-span-3 h-max">
                <div class="border-b border-gray-200-2 border-gray-200 p-4 flex justify-between">
                    <h3>Recent Suspects</h3><a class="flex gap-1 items-center" href="/dashboard/suspects">View more<svg
                            xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                            aria-hidden="true" data-slot="icon" class="h-4">
                            <path fill-rule="evenodd"
                                d="M16.28 11.47a.75.75 0 0 1 0 1.06l-7.5 7.5a.75.75 0 0 1-1.06-1.06L14.69 12 7.72 5.03a.75.75 0 0 1 1.06-1.06l7.5 7.5Z"
                                clip-rule="evenodd"></path>
                        </svg></a>
                </div>
                <ul class="p-4 flex flex-col">
                    <li class="md:grid flex justify-between grid-cols-7 py-4 border-b border-gray-200">
                        <div class="col-span-2 flex items-center gap-2"><a
                                class="h-10 aspect-square rounded-full bg-blue-100 text-blue-950 flex justify-center items-center"
                                href="/dashboard/suspects/219"><svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"
                                    data-slot="icon" class="h-6">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z">
                                    </path>
                                </svg></a><a class="flex flex-col" href="/dashboard/suspects/219">
                                <h4 class="font-semibold text-xs">Davi Dav</h4>
                            </a></div>
                        <div class="md:flex  col-span-2 flex flex-col text-sm">
                            <h3 class="font-semibold text-xs">Date</h3>
                            <div class="text-sm">August 18, 2025</div>
                        </div>
                        <div class="flex items-center justify-between col-span-3 gap-6 mt-2 md:mt-0">
                            <div class="flex-col hidden md:flex ">
                                <h3 class="font-semibold text-xs">Status</h3>
                                <div class="text-amber-700 text-sm">Released On Bail</div>
                            </div><button class="flex gap-2 pr-4 items-center cursor-pointer"
                                id="headlessui-menu-button-:rk:" type="button" aria-haspopup="menu"
                                aria-expanded="false" data-headlessui-state=""><svg xmlns="http://www.w3.org/2000/svg"
                                    fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                    aria-hidden="true" data-slot="icon" class="h-6">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 6.75a.75.75 0 1 1 0-1.5.75.75 0 0 1 0 1.5ZM12 12.75a.75.75 0 1 1 0-1.5.75.75 0 0 1 0 1.5ZM12 18.75a.75.75 0 1 1 0-1.5.75.75 0 0 1 0 1.5Z">
                                    </path>
                                </svg></button>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
