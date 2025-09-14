<div x-data
     class="flex h-full flex-col gap-4 p-4 md:gap-6 md:p-6">
    <div class="grid gap-6 md:grid-cols-3">
        <div class="h-max bg-white shadow md:col-span-2">
            <div class="border-b-2 border-gray-300 p-4">
                <div class="flex items-center justify-between">
                    @if ($type == 'sent')
                        <h3>Sent DPP Case File</h3>
                    @elseif ($type == 'forwarded')
                        <h3>Forwarded DPP Case File</h3>
                    @else
                        <h3>Received DPP Case File</h3>
                    @endif
                    @if (auth()->user()->can('send case file'))
                        <button x-on:click="$dispatch('show-send-case-file')"
                                class="hidden h-max items-center gap-2 rounded-full bg-blue-950 py-2 pl-2 pr-4 text-xs font-semibold text-white md:flex">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke-width="1.5"
                                 stroke="currentColor"
                                 aria-hidden="true"
                                 data-slot="icon"
                                 class="h-4">
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m3.75 9v6m3-3H9m1.5-12H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z">
                                </path>
                            </svg>
                            Send New DPP Case File
                        </button>
                    @endif
                </div>
            </div>
            <div class="border-b border-gray-300 p-4">
                <form class="flex gap-4">
                    <div class="relative flex-1">
                        <input type="text"
                               placeholder="Search by remand number, CCR number, parties, or court number..."
                               class="w-full rounded border py-2 pl-10 pr-4"
                               value="" /><svg xmlns="http://www.w3.org/2000/svg"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke-width="1.5"
                             stroke="currentColor"
                             aria-hidden="true"
                             data-slot="icon"
                             class="absolute left-3 top-1/2 h-5 -translate-y-1/2 transform text-gray-400">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z">
                            </path>
                        </svg>
                    </div>
                    <button type="submit"
                            class="rounded bg-blue-950 px-4 py-2 text-white">
                        Search
                    </button>
                </form>
            </div>
            <ul class="divide-y">
                <li class="flex flex-col gap-2 border-b border-gray-300 py-4">
                    <div class="flex grid-cols-1 flex-wrap justify-between gap-4 px-4 md:grid md:grid-cols-7">
                        <div class="col-span-1 flex items-center gap-4 md:col-span-2">
                            <a class="flex h-12 w-12 items-center justify-center rounded-full bg-blue-100 text-blue-950"
                               href="/dashboard/case-file/CF17566425212110">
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
                                          d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z">
                                    </path>
                                </svg></a><a class="flex flex-col"
                               href="/dashboard/case-file/CF17566425212110">
                                <h3 class="text-xs font-semibold">
                                    UH H RF H H4
                                </h3>
                                <p class="text-xs text-gray-500 md:text-sm">
                                    Mrs bottom and spongebob
                                </p>
                            </a>
                        </div>
                        <div
                             class="col-span-1 mt-2 flex flex-col items-start justify-center text-sm md:col-span-2 md:mt-0">
                            <h3 class="text-xs font-semibold">Read Receipt</h3>
                            <div class="text-sm text-green-700">Opened</div>
                        </div>
                        <div class="col-span-1 mt-2 flex items-center justify-between gap-6 md:col-span-3 md:mt-0">
                            <div class="hidden flex-col md:flex">
                                <h3 class="text-xs font-semibold">
                                    Date Received
                                </h3>
                                <div class="text-sm">1st, Jan 1970</div>
                            </div>
                            <div class="relative"
                                 data-headlessui-state="">
                                <button class="flex cursor-pointer items-center gap-2 md:pr-4"
                                        id="headlessui-menu-button-:r16:"
                                        type="button"
                                        aria-haspopup="menu"
                                        aria-expanded="false"
                                        data-headlessui-state="">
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
                                              d="M12 6.75a.75.75 0 1 1 0-1.5.75.75 0 0 1 0 1.5ZM12 12.75a.75.75 0 1 1 0-1.5.75.75 0 0 1 0 1.5ZM12 18.75a.75.75 0 1 1 0-1.5.75.75 0 0 1 0 1.5Z">
                                        </path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="ml-16 hidden gap-2 px-4 md:flex">
                        <h3 class="text-xs font-semibold">Case File Status:</h3>
                        <div class="text-xs text-green-700">Acknowledged</div>
                    </div>
                </li>
                <li class="flex flex-col gap-2 border-b py-4">
                    <div class="flex grid-cols-1 flex-wrap justify-between gap-4 px-4 md:grid md:grid-cols-7">
                        <div class="col-span-1 flex items-center gap-4 md:col-span-2">
                            <a class="flex h-12 w-12 items-center justify-center rounded-full bg-blue-100 text-blue-950"
                               href="/dashboard/case-file/CF17561132974180"><svg xmlns="http://www.w3.org/2000/svg"
                                     fill="none"
                                     viewBox="0 0 24 24"
                                     stroke-width="1.5"
                                     stroke="currentColor"
                                     aria-hidden="true"
                                     data-slot="icon"
                                     class="h-6">
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z">
                                    </path>
                                </svg></a><a class="flex flex-col"
                               href="/dashboard/case-file/CF17561132974180">
                                <h3 class="text-xs font-semibold">rgtg</h3>
                                <p class="text-xs text-gray-500 md:text-sm">
                                    fgb
                                </p>
                            </a>
                        </div>
                        <div
                             class="col-span-1 mt-2 flex flex-col items-start justify-center text-sm md:col-span-2 md:mt-0">
                            <h3 class="text-xs font-semibold">Read Receipt</h3>
                            <div class="text-sm text-green-700">Opened</div>
                        </div>
                        <div class="col-span-1 mt-2 flex items-center justify-between gap-6 md:col-span-3 md:mt-0">
                            <div class="hidden flex-col md:flex">
                                <h3 class="text-xs font-semibold">
                                    Date Received
                                </h3>
                                <div class="text-sm">1st, Jan 1970</div>
                            </div>
                            <div class="relative"
                                 data-headlessui-state="">
                                <button class="flex cursor-pointer items-center gap-2 md:pr-4"
                                        id="headlessui-menu-button-:r1c:"
                                        type="button"
                                        aria-haspopup="menu"
                                        aria-expanded="false"
                                        data-headlessui-state="">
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
                                              d="M12 6.75a.75.75 0 1 1 0-1.5.75.75 0 0 1 0 1.5ZM12 12.75a.75.75 0 1 1 0-1.5.75.75 0 0 1 0 1.5ZM12 18.75a.75.75 0 1 1 0-1.5.75.75 0 0 1 0 1.5Z">
                                        </path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="ml-16 hidden gap-2 px-4 md:flex">
                        <h3 class="text-xs font-semibold">Case File Status:</h3>
                        <div class="text-xs text-green-700">Acknowledged</div>
                    </div>
                </li>
                <li class="flex flex-col gap-2 border-b py-4">
                    <div class="flex grid-cols-1 flex-wrap justify-between gap-4 px-4 md:grid md:grid-cols-7">
                        <div class="col-span-1 flex items-center gap-4 md:col-span-2">
                            <a class="flex h-12 w-12 items-center justify-center rounded-full bg-blue-100 text-blue-950"
                               href="/dashboard/case-file/CF17552560096419"><svg xmlns="http://www.w3.org/2000/svg"
                                     fill="none"
                                     viewBox="0 0 24 24"
                                     stroke-width="1.5"
                                     stroke="currentColor"
                                     aria-hidden="true"
                                     data-slot="icon"
                                     class="h-6">
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z">
                                    </path>
                                </svg></a><a class="flex flex-col"
                               href="/dashboard/case-file/CF17552560096419">
                                <h3 class="text-xs font-semibold">
                                    PMC/RMP/23/2025
                                </h3>
                                <p class="text-xs text-gray-500 md:text-sm">
                                    COP VS. JAMES ABLE
                                </p>
                            </a>
                        </div>
                        <div
                             class="col-span-1 mt-2 flex flex-col items-start justify-center text-sm md:col-span-2 md:mt-0">
                            <h3 class="text-xs font-semibold">Read Receipt</h3>
                            <div class="text-sm text-green-700">Opened</div>
                        </div>
                        <div class="col-span-1 mt-2 flex items-center justify-between gap-6 md:col-span-3 md:mt-0">
                            <div class="hidden flex-col md:flex">
                                <h3 class="text-xs font-semibold">
                                    Date Received
                                </h3>
                                <div class="text-sm">1st, Jan 1970</div>
                            </div>
                            <div class="relative"
                                 data-headlessui-state="">
                                <button class="flex cursor-pointer items-center gap-2 md:pr-4"
                                        id="headlessui-menu-button-:r1i:"
                                        type="button"
                                        aria-haspopup="menu"
                                        aria-expanded="false"
                                        data-headlessui-state="">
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
                                              d="M12 6.75a.75.75 0 1 1 0-1.5.75.75 0 0 1 0 1.5ZM12 12.75a.75.75 0 1 1 0-1.5.75.75 0 0 1 0 1.5ZM12 18.75a.75.75 0 1 1 0-1.5.75.75 0 0 1 0 1.5Z">
                                        </path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="ml-16 hidden gap-2 px-4 md:flex">
                        <h3 class="text-xs font-semibold">Case File Status:</h3>
                        <div class="text-xs text-green-700">Acknowledged</div>
                    </div>
                </li>
                <li class="flex flex-col gap-2 border-b py-4">
                    <div class="flex grid-cols-1 flex-wrap justify-between gap-4 px-4 md:grid md:grid-cols-7">
                        <div class="col-span-1 flex items-center gap-4 md:col-span-2">
                            <a class="flex h-12 w-12 items-center justify-center rounded-full bg-blue-100 text-blue-950"
                               href="/dashboard/case-file/CF17505132645581"><svg xmlns="http://www.w3.org/2000/svg"
                                     fill="none"
                                     viewBox="0 0 24 24"
                                     stroke-width="1.5"
                                     stroke="currentColor"
                                     aria-hidden="true"
                                     data-slot="icon"
                                     class="h-6">
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z">
                                    </path>
                                </svg></a><a class="flex flex-col"
                               href="/dashboard/case-file/CF17505132645581">
                                <h3 class="text-xs font-semibold">45677i</h3>
                                <p class="text-xs text-gray-500 md:text-sm">
                                    hgch
                                </p>
                            </a>
                        </div>
                        <div
                             class="col-span-1 mt-2 flex flex-col items-start justify-center text-sm md:col-span-2 md:mt-0">
                            <h3 class="text-xs font-semibold">Read Receipt</h3>
                            <div class="text-sm text-green-700">Opened</div>
                        </div>
                        <div class="col-span-1 mt-2 flex items-center justify-between gap-6 md:col-span-3 md:mt-0">
                            <div class="hidden flex-col md:flex">
                                <h3 class="text-xs font-semibold">
                                    Date Received
                                </h3>
                                <div class="text-sm">11th, Jun 2025</div>
                            </div>
                            <div class="relative"
                                 data-headlessui-state="">
                                <button class="flex cursor-pointer items-center gap-2 md:pr-4"
                                        id="headlessui-menu-button-:r1o:"
                                        type="button"
                                        aria-haspopup="menu"
                                        aria-expanded="false"
                                        data-headlessui-state="">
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
                                              d="M12 6.75a.75.75 0 1 1 0-1.5.75.75 0 0 1 0 1.5ZM12 12.75a.75.75 0 1 1 0-1.5.75.75 0 0 1 0 1.5ZM12 18.75a.75.75 0 1 1 0-1.5.75.75 0 0 1 0 1.5Z">
                                        </path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="ml-16 hidden gap-2 px-4 md:flex">
                        <h3 class="text-xs font-semibold">Case File Status:</h3>
                        <div class="text-xs text-green-700">Acknowledged</div>
                    </div>
                </li>
            </ul>
            <div class="mt-2 flex justify-center pb-4">
                <button class="mx-1 rounded bg-blue-500 px-3 py-1 text-white">
                    1
                </button>
            </div>
        </div>
        <div class="sticky top-28 flex h-max flex-col bg-white shadow">
            <div class="border-b-2 p-4">
                <h3>Filter</h3>
            </div>
            <div class="flex h-full flex-col gap-6 p-4">
                <div class="flex flex-col gap-2">
                    <label for="">Status</label><select class="w-full rounded border p-2">
                        <option value="">Select Status</option>
                        <option value="pending"
                                title="Received DPP Case File is pending review">
                            Pending
                        </option>
                        <option value="in_review"
                                title="Received DPP Case File is currently under review">
                            In Review
                        </option>
                        <option value="completed"
                                title="Received DPP Case File review has been completed">
                            Completed
                        </option>
                    </select>
                </div>
            </div>
        </div>
    </div>
</div>
