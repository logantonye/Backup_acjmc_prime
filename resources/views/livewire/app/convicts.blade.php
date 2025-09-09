<div class="md:p-6 p-4 flex flex-col gap-4 md:gap-6 h-full">
    <div class="flex flex-col gap-6">
        <div class="bg-white shadow md:col-span-2 h-max">
            <div class="border-b-2 border-gray-300 p-4">
                <div class="flex justify-between items-center">
                    <h3>All Convicts</h3>
                    <button
                        class="bg-blue-950 md:pr-8 md:pl-4 pl-2 pr-2 py-2 rounded-full md:rounded-none text-white md:font-semibold flex gap-2 md:gap-3 items-center md:hidden"
                    >
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke-width="1.5"
                            stroke="currentColor"
                            aria-hidden="true"
                            data-slot="icon"
                            class="h-6"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM3 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109A12.318 12.318 0 0 1 9.374 21c-2.331 0-4.512-.645-6.374-1.766Z"
                            ></path>
                        </svg>
                    </button>
                </div>
                <div class="flex justify-between mt-4">
                    <div class="flex gap-4">
                        <div class="relative w-full md:w-max">
                            <input
                                type="text"
                                class="md:w-80 w-full border-2 pr-10 p-2 rounded"
                                placeholder="Search by name or case number..."
                                value=""
                            />
                            <div
                                class="absolute top-0 right-0 h-full flex items-center pr-3"
                            >
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke-width="1.5"
                                    stroke="currentColor"
                                    aria-hidden="true"
                                    data-slot="icon"
                                    class="h-6 text-gray-400"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"
                                    ></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                    @if (auth()->user()->can('create convict'))
                        <button x-on:click="$dispatch('show-create-convict')"
                        class="bg-blue-950 pr-8 pl-4 text-white font-semibold md:flex gap-3 items-center hidden rounded-full"
                        >
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke-width="1.5"
                            stroke="currentColor"
                            aria-hidden="true"
                            data-slot="icon"
                            class="h-6"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM3 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109A12.318 12.318 0 0 1 9.374 21c-2.331 0-4.512-.645-6.374-1.766Z"
                            ></path></svg
                        >Add New Convict
                    </button>
                    @endif
                </div>
                <div class="flex gap-4 items-center overflow-x-auto mt-4">
                    <div class="flex items-center">
                        <h4 class="cursor-pointer whitespace-nowrap text-black">
                            All
                        </h4>
                        <span class="mx-2 text-gray-400">|</span>
                    </div>
                    @foreach ($this->categories as $category)
                        <div class="flex items-center">
                        <h4
                            class="cursor-pointer whitespace-nowrap text-gray-400"
                        >
                            {{ $category->name }}
                        </h4>
                        <span class="mx-2 text-gray-400">|</span>
                    </div>
                    @endforeach
                </div>
            </div>
            <ul class="">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="">
                            <tr>
                                {{-- <th
                                    class="px-4 py-3 text-left font-semibold text-gray-700 whitespace-nowrap w-12"
                                >
                                    ID
                                </th> --}}
                                <th
                                    class="px-4 py-3 text-left font-semibold text-gray-700 whitespace-nowrap"
                                ></th>
                                <th
                                    class="px-4 py-3 text-left font-semibold text-gray-700 whitespace-nowrap"
                                >
                                    First Name
                                </th>
                                <th
                                    class="px-4 py-3 text-left font-semibold text-gray-700 whitespace-nowrap"
                                >
                                    Last Name
                                </th>
                                <th
                                    class="px-4 py-3 text-left font-semibold text-gray-700 whitespace-nowrap"
                                >
                                    Other Name(s)
                                </th>
                                <th
                                    class="px-4 py-3 text-left font-semibold text-gray-700 whitespace-nowrap"
                                >
                                    Gender
                                </th>
                                <th
                                    class="px-4 py-3 text-left font-semibold text-gray-700 whitespace-nowrap"
                                >
                                    Date of Birth
                                </th>
                                <th
                                    class="px-4 py-3 text-left font-semibold text-gray-700 whitespace-nowrap"
                                >
                                    Category
                                </th>
                                <th
                                    class="px-4 py-3 text-left font-semibold text-gray-700 whitespace-nowrap"
                                >
                                    Offence(s)
                                </th>
                                {{-- <th
                                    class="px-4 py-3 text-left font-semibold text-gray-700 whitespace-nowrap"
                                >
                                    Created By
                                </th> --}}
                                <th
                                    class="px-4 py-3 text-left font-semibold text-gray-700 whitespace-nowrap"
                                ></th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-100">
                            @foreach ($this->convicts as $convict)
                                <tr class="hover:bg-gray-50 transition-colors">
                                {{-- <td
                                    class="px-4 py-3 whitespace-nowrap text-gray-700"
                                >
                                    {{ $convict->id }}
                                </td> --}}
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <a
                                        class="h-10 w-10 rounded-full bg-blue-100 text-blue-900 flex items-center justify-center"
                                       wire:navigate href="{{ route('convicts.detail', ['id' => $convict->id]) }}"
                                        ><svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            viewBox="0 0 24 24"
                                            fill="currentColor"
                                            aria-hidden="true"
                                            data-slot="icon"
                                            class="h-5"
                                        >
                                            <path
                                                fill-rule="evenodd"
                                                d="M7.5 6a4.5 4.5 0 1 1 9 0 4.5 4.5 0 0 1-9 0ZM3.751 20.105a8.25 8.25 0 0 1 16.498 0 .75.75 0 0 1-.437.695A18.683 18.683 0 0 1 12 22.5c-2.786 0-5.433-.608-7.812-1.7a.75.75 0 0 1-.437-.695Z"
                                                clip-rule="evenodd"
                                            ></path></svg
                                    ></a>
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    {{ $convict->fname }}
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    {{ $convict->lname }}
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    {{ $convict->mname }}
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    {{ $convict->gender }}
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    {{ $convict->dob?->format('F jS, Y') }}
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    {{ $convict->category->name }}
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    {{ substr($convict->offences->pluck('name')->implode(' ,'),0, 20) }}...
                                </td>
                                {{-- <td class="px-4 py-3 whitespace-nowrap">
                                    magistrate-court
                                </td> --}}
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <x-dropdown>
                                        <x-slot name="trigger">
                                            <x-icon name="ellipsis-vertical" size="10" />
                                        </x-slot>
                                        <x-dropdown.item wire:navigate
                                            href="{{ route('convicts.detail', ['id' => $convict->id]) }}" icon="eye"
                                            label="View" />
                                    </x-dropdown>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </ul>
        </div>
    </div>
</div>
