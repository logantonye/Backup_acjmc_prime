<div>
    <div class="md:p-6 p-4 flex flex-col gap-4 md:gap-6 h-full">
        <div class="grid md:grid-cols-3 gap-6">
            <div class="bg-white shadow md:col-span-2 h-max">
                <div class="flex flex-col gap-2 md:flex-row justify-between border-b-2 border-gray-300 p-4">
                    <div class="flex gap-4 items-center">
                        <div class="flex items-center">
                            <h3 class="cursor-pointer text-black">Complaints</h3><span
                                class="mx-2 text-gray-400">|</span>
                        </div>
                        <div class="flex items-center">
                            <h3 class="cursor-pointer text-gray-400">Suspects</h3><span
                                class="mx-2 text-gray-400">|</span>
                        </div>
                        <div class="flex items-center">
                            <h3 class="cursor-pointer text-gray-400">Reports</h3>
                        </div>
                    </div>
                    <div class="relative w-full md:w-max"><input type="text"
                            class="md:w-80 w-full border-2 border-gray-300 pr-10" placeholder="Search" value="">
                        <div class="top-0 right-0 absolute h-full aspect-square flex justify-center items-center"><svg
                                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor" aria-hidden="true" data-slot="icon"
                                class="h-6 text-gray-400 bg-white">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z">
                                </path>
                            </svg></div>
                    </div>
                </div>
                <ul class="p-4 flex flex-col">
                    <li class="md:grid flex justify-between grid-cols-7 py-4 border-b border-gray-300">
                        <div class="col-span-2 flex items-center gap-2"><a class="flex flex-col"
                                href="/dashboard/cases/42de4319">
                                <h3 class="font-semibold text-xs">Complaint - 42de4319</h3>
                                <p class="text-xs">hin'</p>
                            </a></div>
                        <div class="flex items-center justify-end col-span-3 gap-4">
                            <div
                                class="bg-amber-100 text-amber-700 rounded px-6 py-1 font-semibold text-sm hidden md:block">
                                Concluded Investigation</div>
                        </div>
                    </li>
                    <li class="md:grid flex justify-between grid-cols-7 py-4 border-b border-gray-300">
                        <div class="col-span-2 flex items-center gap-2"><a class="flex flex-col"
                                href="/dashboard/cases/e61b0f02">
                                <h3 class="font-semibold text-xs">Complaint - e61b0f02</h3>
                                <p class="text-xs">sdfksdf</p>
                            </a></div>
                        <div class="flex items-center justify-end col-span-3 gap-4">
                            <div
                                class="bg-amber-100 text-amber-700 rounded px-6 py-1 font-semibold text-sm hidden md:block">
                                Charged To Court</div>
                        </div>
                    </li>
                </ul>
            </div>
            <div class="bg-white shadow flex flex-col h-max sticky top-28">
                <div class="border-b-2 border-gray-300 p-4">
                    <h3>Filter</h3>
                </div>
                <div class="p-4 flex flex-col gap-4">
                    <div class="flex flex-col gap-2"><label for="status">Status</label><select id="status"
                            class="border-2">
                            <option value="">All</option>
                            <option value="All">All</option>
                            <option value="Under Investigation">Under Investigation</option>
                            <option value="Concluded Investigation">Concluded Investigation</option>
                            <option value="Charged To Court">Charged To Court</option>
                            <option value="Open">Open</option>
                            <option value="Closed">Closed</option>
                        </select></div>
                </div>
            </div>
        </div>
    </div>
</div>