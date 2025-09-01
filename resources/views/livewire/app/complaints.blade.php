<div>
    <div class="md:p-6 p-4 flex flex-col gap-4 md:gap-6 h-full">
        <div class="flex lex-col gap-6">
            <div class="flex flox-col gap-6 w-full">
                <div class="bg-white shadow h-max w-full ">
                    <div class="border-b-2 border-gray-300 p-4">
                        <div class="flex flex-wrap gap-4 items-center justify-between mb-4">
                            <div class="flex justify-between items-center">
                                <h3 class="text-xl">All Complaints</h3>
                            </div>
                        </div>
                        <div class="flex gap-4 justify-between">
                            <div class="flex gap-4 items-center">
                                <div class="relative w-full md:w-max"><input type="text"
                                        class="md:w-80 w-full border-2 border-gray-300 rounded-lg px-4 py-2 pr-10 focus:outline-none focus:border-blue-900"
                                        placeholder="Search Cases..." value="">
                                    <div class="absolute top-0 right-3 h-full flex items-center"><svg
                                            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" aria-hidden="true" data-slot="icon"
                                            class="h-5 w-5 text-gray-400">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z">
                                            </path>
                                        </svg></div>
                                </div>
                                <div data-headlessui-state=""><button
                                        class="block text-sm/6 font-semibold p-2 rounded-lg border-2 data-active:border-blue-900 hover:border-blue-900 border-gray-300 text-gray-500 data-active:text-blue-900 hover:text-blue-900"
                                        type="button" aria-expanded="false" data-headlessui-state=""
                                        id="headlessui-popover-button-:r3o:"><svg xmlns="http://www.w3.org/2000/svg"
                                            fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                            aria-hidden="true" data-slot="icon" class="h-6">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M10.5 6h9.75M10.5 6a1.5 1.5 0 1 1-3 0m3 0a1.5 1.5 0 1 0-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-9.75 0h9.75">
                                            </path>
                                        </svg></button></div>
                            </div><a
                                class="bg-blue-950 md:pr-8 md:pl-4 pl-2 pr-2 py-2 rounded-full md:rounded-none text-white md:font-semibold flex gap-2 md:gap-3 items-center"
                                href="/dashboard/cases/create"><svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"
                                    data-slot="icon" class="h-6">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m3.75 9v6m3-3H9m1.5-12H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z">
                                    </path>
                                </svg><span class="hidden md:inline">Create New Complaint</span></a>
                        </div>
                        <div class="flex gap-4 items-center w-full mt-4 overflow-x-auto">
                            <h4 class="cursor-pointer whitespace-nowrap  text-black font-semibold">All</h4><span
                                class="text-gray-400">|</span>
                            <h4 class="cursor-pointer whitespace-nowrap  text-gray-400 hover:text-gray-600">Under
                                Investigation</h4><span class="text-gray-400">|</span>
                            <h4 class="cursor-pointer whitespace-nowrap  text-gray-400 hover:text-gray-600">Concluded
                                Investigation</h4><span class="text-gray-400">|</span>
                            <h4 class="cursor-pointer whitespace-nowrap  text-gray-400 hover:text-gray-600">Charged To
                                Court
                            </h4><span class="text-gray-400">|</span>
                            <h4 class="cursor-pointer whitespace-nowrap  text-gray-400 hover:text-gray-600">Open</h4>
                            <span class="text-gray-400">|</span>
                            <h4 class="cursor-pointer whitespace-nowrap  text-gray-400 hover:text-gray-600">Closed</h4>
                        </div>
                    </div>
                    <div class="overflow-x-auto relative">
                        <table class="min-w-full divide-y divide-gray-200 text-sm">
                            <thead class="">
                                <tr>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-700 whitespace-nowrap w-12">
                                        S/N
                                    </th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-700 whitespace-nowrap"></th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-700 whitespace-nowrap">Title
                                    </th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-700 whitespace-nowrap">Case
                                        Summary</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-700 whitespace-nowrap">
                                        Alleged
                                        Offence(s)</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-700 whitespace-nowrap">Date
                                        of
                                        Filing</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-700 whitespace-nowrap">
                                        Category
                                    </th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-700 whitespace-nowrap">Case
                                        Status</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-700 whitespace-nowrap">Bail
                                        Status</th>
                                    <th class="px-4 py-3 text-left font-semibold text-gray-700 whitespace-nowrap"></th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-100">
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-4 py-3 whitespace-nowrap text-gray-700">1</td>
                                    <td class="px-4 py-3 whitespace-nowrap"><a
                                            class="h-10 w-10 rounded-full bg-blue-100 text-blue-900 flex items-center justify-center"
                                            href="/dashboard/cases/42de4319"><svg xmlns="http://www.w3.org/2000/svg"
                                                viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"
                                                data-slot="icon" class="h-5">
                                                <path
                                                    d="M5.625 1.5c-1.036 0-1.875.84-1.875 1.875v17.25c0 1.035.84 1.875 1.875 1.875h12.75c1.035 0 1.875-.84 1.875-1.875V12.75A3.75 3.75 0 0 0 16.5 9h-1.875a1.875 1.875 0 0 1-1.875-1.875V5.25A3.75 3.75 0 0 0 9 1.5H5.625Z">
                                                </path>
                                                <path
                                                    d="M12.971 1.816A5.23 5.23 0 0 1 14.25 5.25v1.875c0 .207.168.375.375.375H16.5a5.23 5.23 0 0 1 3.434 1.279 9.768 9.768 0 0 0-6.963-6.963Z">
                                                </path>
                                            </svg></a></td>
                                    <td class="px-4 py-3 whitespace-nowrap">hin&amp;#039;</td>
                                    <td class="px-4 py-3 whitespace-nowrap">hin&amp;#039;</td>
                                    <td class="px-4 py-3 whitespace-nowrap">Intercepting telegrams or postal matter</td>
                                    <td class="px-4 py-3 whitespace-nowrap">August 18th, 2025, 11:42 AM</td>
                                    <td class="px-4 py-3 whitespace-nowrap">N/A</td>
                                    <td class="px-4 py-3 whitespace-nowrap">Concluded Investigation</td>
                                    <td class="px-4 py-3 whitespace-nowrap">N/A</td>
                                    <td class="px-4 py-3 whitespace-nowrap"><button
                                            class="flex gap-2 pr-4 items-center cursor-pointer"
                                            id="headlessui-menu-button-:r5k:" type="button" aria-haspopup="menu"
                                            aria-expanded="false" data-headlessui-state=""><svg
                                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                fill="currentColor" aria-hidden="true" data-slot="icon" class="h-6">
                                                <path fill-rule="evenodd"
                                                    d="M10.5 6a1.5 1.5 0 1 1 3 0 1.5 1.5 0 0 1-3 0Zm0 6a1.5 1.5 0 1 1 3 0 1.5 1.5 0 0 1-3 0Zm0 6a1.5 1.5 0 1 1 3 0 1.5 1.5 0 0 1-3 0Z"
                                                    clip-rule="evenodd"></path>
                                            </svg></button></td>
                                </tr>
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-4 py-3 whitespace-nowrap text-gray-700">2</td>
                                    <td class="px-4 py-3 whitespace-nowrap"><a
                                            class="h-10 w-10 rounded-full bg-blue-100 text-blue-900 flex items-center justify-center"
                                            href="/dashboard/cases/e61b0f02"><svg xmlns="http://www.w3.org/2000/svg"
                                                viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"
                                                data-slot="icon" class="h-5">
                                                <path
                                                    d="M5.625 1.5c-1.036 0-1.875.84-1.875 1.875v17.25c0 1.035.84 1.875 1.875 1.875h12.75c1.035 0 1.875-.84 1.875-1.875V12.75A3.75 3.75 0 0 0 16.5 9h-1.875a1.875 1.875 0 0 1-1.875-1.875V5.25A3.75 3.75 0 0 0 9 1.5H5.625Z">
                                                </path>
                                                <path
                                                    d="M12.971 1.816A5.23 5.23 0 0 1 14.25 5.25v1.875c0 .207.168.375.375.375H16.5a5.23 5.23 0 0 1 3.434 1.279 9.768 9.768 0 0 0-6.963-6.963Z">
                                                </path>
                                            </svg></a></td>
                                    <td class="px-4 py-3 whitespace-nowrap">sdfksdf</td>
                                    <td class="px-4 py-3 whitespace-nowrap">sdfksdf</td>
                                    <td class="px-4 py-3 whitespace-nowrap">Tampering with telegrams or postal matte
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap">August 18th, 2025, 12:04 AM</td>
                                    <td class="px-4 py-3 whitespace-nowrap">N/A</td>
                                    <td class="px-4 py-3 whitespace-nowrap">Charged To Court</td>
                                    <td class="px-4 py-3 whitespace-nowrap">N/A</td>
                                    <td class="px-4 py-3 whitespace-nowrap"><button
                                            class="flex gap-2 pr-4 items-center cursor-pointer"
                                            id="headlessui-menu-button-:r5q:" type="button" aria-haspopup="menu"
                                            aria-expanded="false" data-headlessui-state=""><svg
                                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                fill="currentColor" aria-hidden="true" data-slot="icon" class="h-6">
                                                <path fill-rule="evenodd"
                                                    d="M10.5 6a1.5 1.5 0 1 1 3 0 1.5 1.5 0 0 1-3 0Zm0 6a1.5 1.5 0 1 1 3 0 1.5 1.5 0 0 1-3 0Zm0 6a1.5 1.5 0 1 1 3 0 1.5 1.5 0 0 1-3 0Z"
                                                    clip-rule="evenodd"></path>
                                            </svg></button></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>