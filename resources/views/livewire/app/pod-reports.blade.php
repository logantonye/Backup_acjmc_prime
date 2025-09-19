<div class="flex h-full flex-col gap-4 p-4 md:gap-6 md:p-6">
    <div class="h-max w-full bg-white shadow">
        <div class="border-b-2 border-gray-300 p-4">
            <div class="mb-4 flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center justify-between">
                    <div class="">
                        <h3 class="text-xl">Sent Reports</h3>
                    </div>
                </div>
            </div>
            <div class="flex justify-between gap-4">
                <div class="flex items-center gap-4">
                    <div class="relative w-full md:w-max"><input type="text"
                               class="w-full rounded-lg border-2 border-gray-300 px-4 py-2 pr-10 focus:border-blue-900 focus:outline-none md:w-80"
                               placeholder="Search Reports..."
                               value="">
                        <div class="absolute right-3 top-0 flex h-full items-center"><svg
                                 xmlns="http://www.w3.org/2000/svg"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke-width="1.5"
                                 stroke="currentColor"
                                 aria-hidden="true"
                                 data-slot="icon"
                                 class="h-5 w-5 text-gray-400">
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z">
                                </path>
                            </svg></div>
                    </div>
                    {{-- <div data-headlessui-state=""><button
                                class="data-active:border-blue-900 data-active:text-blue-900 block rounded-lg border-2 border-gray-300 p-2 text-sm/6 font-semibold text-gray-500 hover:border-blue-900 hover:text-blue-900"
                                type="button"
                                aria-expanded="false"
                                data-headlessui-state=""
                                id="headlessui-popover-button-:r8:"><svg xmlns="http://www.w3.org/2000/svg"
                                 viewBox="0 0 24 24"
                                 fill="currentColor"
                                 aria-hidden="true"
                                 data-slot="icon"
                                 class="h-6">
                                <path
                                      d="M18.75 12.75h1.5a.75.75 0 0 0 0-1.5h-1.5a.75.75 0 0 0 0 1.5ZM12 6a.75.75 0 0 1 .75-.75h7.5a.75.75 0 0 1 0 1.5h-7.5A.75.75 0 0 1 12 6ZM12 18a.75.75 0 0 1 .75-.75h7.5a.75.75 0 0 1 0 1.5h-7.5A.75.75 0 0 1 12 18ZM3.75 6.75h1.5a.75.75 0 1 0 0-1.5h-1.5a.75.75 0 0 0 0 1.5ZM5.25 18.75h-1.5a.75.75 0 0 1 0-1.5h1.5a.75.75 0 0 1 0 1.5ZM3 12a.75.75 0 0 1 .75-.75h7.5a.75.75 0 0 1 0 1.5h-7.5A.75.75 0 0 1 3 12ZM9 3.75a2.25 2.25 0 1 0 0 4.5 2.25 2.25 0 0 0 0-4.5ZM12.75 12a2.25 2.25 0 1 1 4.5 0 2.25 2.25 0 0 1-4.5 0ZM9 15.75a2.25 2.25 0 1 0 0 4.5 2.25 2.25 0 0 0 0-4.5Z">
                                </path>
                            </svg></button></div> --}}
                </div>
                @if (auth()->user()->can('create pod report'))
                    <button x-on:click="$dispatch('show-create-pod-report')"
                            class="flex h-max items-center gap-3 rounded-full bg-blue-950 p-2 font-semibold text-white md:h-auto md:pl-4 md:pr-8"><svg
                             xmlns="http://www.w3.org/2000/svg"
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
                        </svg><span class="hidden md:block">Create New Report</span>
                    </button>
                @endif
            </div>
        </div>
        <div class="w-full overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="">
                    <tr>
                        <th class="w-12 whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700">S/N</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700"></th>
                        <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700">Report Type</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700">Description</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700">Date</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700">Status</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700">Sent To</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700">Read Receipt</th>
                        <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white"></tbody>
            </table>
        </div>
    </div>
</div>
