<div class="flex h-full flex-col gap-4 p-4 md:gap-6 md:p-6">
    <div class="flex flex-col gap-6">
        <div class="h-max bg-white shadow md:col-span-2">
            <div class="border-b-2 border-gray-300 p-4">
                <div class="flex items-center justify-between">
                    <h3>All Inmates</h3>
                    <button
                            class="flex items-center gap-2 rounded-full bg-blue-950 py-2 pl-2 pr-2 text-white md:hidden md:gap-3 md:rounded-none md:pl-4 md:pr-8 md:font-semibold">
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
                                  d="M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM3 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109A12.318 12.318 0 0 1 9.374 21c-2.331 0-4.512-.645-6.374-1.766Z">
                            </path>
                        </svg></button>
                </div>
                <div class="mt-4 flex justify-between">
                    <div class="flex gap-4">
                        <div class="relative w-full md:w-max"><input type="text"
                                   class="w-full rounded border-2 p-2 pr-10 md:w-80"
                                   placeholder="Search by name or case number..."
                                   value="">
                            <div class="absolute right-0 top-0 flex h-full items-center pr-3"><svg
                                     xmlns="http://www.w3.org/2000/svg"
                                     fill="none"
                                     viewBox="0 0 24 24"
                                     stroke-width="1.5"
                                     stroke="currentColor"
                                     aria-hidden="true"
                                     data-slot="icon"
                                     class="h-6 text-gray-400">
                                    <path stroke-linecap="round"
                                          stroke-linejoin="round"
                                          d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z">
                                    </path>
                                </svg></div>
                        </div>
                    </div>
                    @if (auth()->user()->can('create inmate'))
                        <button x-on:click="$dispatch('show-create-inmate')"
                                class="hidden items-center gap-3 rounded-full bg-blue-950 pl-4 pr-8 font-semibold text-white md:flex"><svg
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
                                      d="M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0ZM3 19.235v-.11a6.375 6.375 0 0 1 12.75 0v.109A12.318 12.318 0 0 1 9.374 21c-2.331 0-4.512-.645-6.374-1.766Z">
                                </path>
                            </svg>Add New Inmate
                        </button>
                    @endif
                </div>
            </div>
            <ul class="">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="">
                            <tr>
                                {{-- <th class="w-12 whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700">S/N
                                </th> --}}
                                {{-- <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700"></th> --}}
                                <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700">Full Name
                                </th>
                                <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700">Gender
                                </th>
                                <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700">Date of
                                    Admission</th>
                                <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700">Offence(s)
                                </th>
                                <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700">Date of
                                    Release</th>
                                <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700">Category
                                </th>
                                <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700">Status
                                </th>
                                <th class="whitespace-nowrap px-4 py-3 text-left font-semibold text-gray-700"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 bg-white">
                            @forelse ($this->inmates as $inmate)
                                <tr class="transition-colors hover:bg-gray-50">
                                    {{-- <td class="whitespace-nowrap px-4 py-3 text-gray-700">1</td> --}}
                                    {{-- <td class="whitespace-nowrap px-4 py-3">
                                        <a class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-100 text-blue-900"
                                           wire:navigate
                                           href="{{ route('inmates.detail', ['id' => $inmate->id]) }}">
                                            <img src="https://api.riversstateacjmc.org/uploads/inmates/68b449ceb7289_1756645838_feca744e9be25c997a361c29ac8d0af3.jpg"
                                                 class="h-full w-full rounded-full object-cover object-top">
                                        </a>
                                    </td> --}}
                                    <td class="whitespace-nowrap px-4 py-3">{{ $inmate->name }}</td>
                                    <td class="whitespace-nowrap px-4 py-3">{{ $inmate->gender }}</td>
                                    <td class="whitespace-nowrap px-4 py-3">
                                        {{ $inmate->admitted_at?->format('F jS, Y') }}</td>
                                    <td class="whitespace-nowrap px-4 py-3">
                                        {{ substr(collect($inmate->offences)->pluck('name')->implode(' ,'), 0, 30) }}
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3">
                                        {{ $inmate->released_at?->format('F jS, Y') }}</td>
                                    <td class="whitespace-nowrap px-4 py-3">{{ $inmate->category->name }}</td>
                                    <td class="whitespace-nowrap px-4 py-3">{{ $inmate->status->name }}</td>
                                    <td class="whitespace-nowrap px-4 py-3">
                                        <x-dropdown>
                                            <x-slot name="trigger">
                                                <x-icon name="ellipsis-vertical"
                                                        size="10" />
                                            </x-slot>
                                            <x-dropdown.item wire:navigate
                                                             href="{{ route('inmates.detail', ['id' => $inmate->id]) }}"
                                                             icon="eye"
                                                             label="View" />
                                        </x-dropdown>
                                    </td>
                                </tr>
                            @empty
                                <div class="px-4 py-8 text-center text-gray-500">No inmates found</div>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </ul>
        </div>
    </div>
</div>
