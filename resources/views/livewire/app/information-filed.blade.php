<div class="flex h-full flex-col gap-4 p-4 md:gap-6 md:p-6">
    <div class="grid gap-6 md:grid-cols-3">
        <div class="h-max bg-white shadow md:col-span-2">
            <div class="border-b-2 border-gray-300 p-4">
                <div class="flex items-center justify-between">
                    <h3>Information Filed</h3>
                </div>
            </div>
            <div class="border-b border-gray-300 p-4">
                <form class="flex gap-4">
                    <div class="relative flex-1">
                        <input type="text"
                               placeholder="Search by remand number, CCR number, parties, or court number..."
                               class="w-full rounded border py-2 pl-10 pr-4"
                               value="">
                        <svg xmlns="http://www.w3.org/2000/svg"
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
                            class="rounded bg-blue-950 px-4 py-2 text-white">Search</button>
                </form>
            </div>
            <ul class="divide-y"></ul>
            <div class="mt-2 flex justify-center pb-4"><button
                        class="mx-1 rounded bg-blue-500 px-3 py-1 text-white">1</button></div>
        </div>
        <div class="sticky top-28 flex h-max flex-col bg-white shadow">
            <div class="border-b-2 border-gray-300 p-4">
                <h3>Filter</h3>
            </div>
            <div class="flex h-full flex-col gap-6 p-4">
                <div class="flex flex-col gap-2">
                    <label for="">Status</label>
                    <select class="w-full rounded border p-2">
                        <option value="">Select Status</option>
                        <option value="pending"
                                title="Legal Advice is pending review">Pending</option>
                        <option value="in_review"
                                title="Legal Advice is currently under review">In Review</option>
                        <option value="completed"
                                title="Legal Advice review has been completed">Completed</option>
                    </select>
                </div>
            </div>
        </div>
    </div>
</div>
