<div x-data
     class="flex h-full flex-col gap-4 p-4 md:gap-6 md:p-6">
    @can('send dpp legal advice')
        <div class="rounded-lg bg-white shadow">
            <div class="border-b border-gray-200">
                <nav class="flex space-x-8 p-4"
                     aria-label="Tabs">
                    <a wire:navigate
                       class="whitespace-nowrap border-b-2 border-blue-500 px-1 py-2 text-sm font-medium text-blue-600">
                        For Chief Registrar
                    </a>
                    <a wire:navigate
                       href="{{ route('dpp-legal-advice', 'sent') }}"
                       class="whitespace-nowrap border-b-2 border-transparent px-1 py-2 text-sm font-medium text-gray-500 hover:border-gray-300 hover:text-gray-700">
                        For Other Divisions
                        @if ($count = auth()->user()->profile->dppLegalAdvices()->whereNull('sent_at')->whereNull('status_id')->count() > 0)
                            <x-mini-badge sm
                                          negative
                                          rounded
                                          label="{{ $count }}" />
                        @endif
                    </a>
                </nav>
            </div>
        </div>
    @endcan

    @can('view dpp legal advice')
        <div class="rounded-lg bg-white shadow">
            <div class="border-b border-gray-200">
                <nav class="flex space-x-8 p-4"
                     aria-label="Tabs">
                    <a wire:navigate
                       class="whitespace-nowrap border-b-2 border-blue-500 px-1 py-2 text-sm font-medium text-blue-600">
                        For Chief Registrar
                    </a>
                    <a wire:navigate
                       href="{{ route('dpp-legal-advice', 'view') }}"
                       class="whitespace-nowrap border-b-2 border-transparent px-1 py-2 text-sm font-medium text-gray-500 hover:border-gray-300 hover:text-gray-700">
                        For Other Divisions
                    </a>
                </nav>
            </div>
        </div>
    @endcan
    <div class="grid gap-6 md:grid-cols-3">
        <div class="h-max bg-white shadow md:col-span-3">
            <div class="border-b-2 border-gray-300 p-4">
                <div class="flex items-center justify-between">
                    @if ($type == 'sent')
                        <h3>Sent Legal Advice</h3>
                    @elseif ($type == 'forwarded')
                        <h3>Forwarded Legal Advice</h3>
                    @elseif($type == 'received')
                        <h3>Received Legal Advice</h3>
                    @else
                        <h3>Legal Advice</h3>
                    @endif
                </div>
            </div>
            <div class="border-b border-gray-300 p-4">
                <div class="flex flex-col gap-4 md:flex-row md:items-center">
                    <div class="relative flex-1">
                        <input type="text"
                               wire:model.live.debounce.500ms="search"
                               placeholder="Search by remand #, CCR #, parties, or court number..."
                               class="w-full rounded border py-2 pl-10 pr-4">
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
                                  d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                        </svg>
                        <div wire:loading.delay.shortest
                             wire:target="search,startDate,endDate,status"
                             class="absolute right-2 top-1/2 -translate-y-1/2 text-xs text-gray-400">...</div>
                    </div>
                    <div class="w-full md:w-48">
                        <select wire:model.live="status"
                                class="w-full rounded border p-2 text-sm">
                            <option value="">All Status</option>
                            <option value="ack">Acknowledged</option>
                            <option value="unack">Unacknowledged</option>
                        </select>
                    </div>
                    <div class="flex flex-wrap items-center gap-2 text-sm text-gray-500">
                        <span class="font-semibold uppercase tracking-wide">Date</span>
                        <input type="date"
                               wire:model.live="startDate"
                               class="rounded border px-3 py-2 focus:border-blue-900 focus:outline-none"
                               max="{{ $endDate ?? now()->toDateString() }}">
                        <span class="text-gray-400">to</span>
                        <input type="date"
                               wire:model.live="endDate"
                               class="rounded border px-3 py-2 focus:border-blue-900 focus:outline-none"
                               min="{{ $startDate ?? '' }}">
                        <button type="button"
                                wire:click="clearDateFilters"
                                class="rounded border px-3 py-2 font-medium text-gray-600 transition hover:border-blue-900 hover:text-blue-900">
                            Clear
                        </button>
                    </div>
                </div>
            </div>
            <ul class="divide-y">
                @forelse ($this->legalAdvices as $advice)
                    <li class="flex flex-col gap-2 border-b border-gray-300 py-4">
                        <div class="flex grid-cols-1 flex-wrap justify-between gap-4 px-4 md:grid md:grid-cols-8">
                            <div class="col-span-1 flex items-center gap-4 md:col-span-4">
                                <a class="flex h-12 w-12 items-center justify-center rounded-full bg-blue-100 text-blue-950"
                                   wire:navigate
                                   href="{{ route('legal-advices.detail', ['id' => $advice->id]) }}">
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
                                    </svg>
                                </a>
                                <a class="flex flex-col"
                                   wire:navigate
                                   href="{{ route('legal-advices.detail', ['id' => $advice->id]) }}">
                                    <h3 class="text-xs font-semibold">
                                        {{ $advice->court_name }} - {{ $advice->court_number }}
                                        ({{ $advice->remand_application_number }})
                                    </h3>
                                    <p class="text-xs text-gray-500 md:text-sm">
                                        {{ $advice->parties->map(fn($party) => $party->fullName())->implode(', ') }}
                                    </p>
                                </a>
                            </div>
                            <div class="col-span-1 hidden flex-col md:col-span-2 md:flex">
                                <h3 class="text-xs font-semibold">Status</h3>
                                @if (is_null($advice->status_id))
                                    <span
                                          class="mt-1 inline-flex items-center gap-1 rounded-full bg-yellow-100 px-2 py-0.5 text-[10px] font-medium text-yellow-800">
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                             fill="none"
                                             viewBox="0 0 24 24"
                                             stroke-width="1.5"
                                             stroke="currentColor"
                                             class="size-3">
                                            <path stroke-linecap="round"
                                                  stroke-linejoin="round"
                                                  d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                        </svg>
                                        Draft
                                    </span>
                                @else
                                    <span
                                          class="mt-1 inline-flex items-center gap-1 rounded-full bg-green-100 px-2 py-0.5 text-[10px] font-medium text-green-800">
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                             viewBox="0 0 20 20"
                                             fill="currentColor"
                                             class="h-3 w-3">
                                            <path fill-rule="evenodd"
                                                  d="M16.704 4.153a.75.75 0 01.143 1.052l-7.5 9.5a.75.75 0 01-1.127.075l-4-4a.75.75 0 011.06-1.06l3.353 3.353 6.973-8.835a.75.75 0 011.098-.085z"
                                                  clip-rule="evenodd" />
                                        </svg>
                                        {{ $advice->status?->name }}
                                    </span>
                                @endif
                            </div>
                            {{-- <div
                                 class="col-span-1 mt-2 flex flex-col items-start justify-center text-sm md:col-span-2 md:mt-0">
                                <h3 class="text-xs font-semibold">Read Receipt</h3>
                                <div class="text-sm text-green-700">Opened</div>
                            </div> --}}
                            <div class="col-span-1 mt-2 flex items-center justify-between gap-6 md:col-span-2 md:mt-0">
                                <div class="hidden flex-col md:flex">
                                    @if ($type == 'sent')
                                        <h3 class="text-xs font-semibold">
                                            Date Sent
                                        </h3>
                                        <div class="text-sm">{{ $advice->sent_at?->format('F jS, Y') }}</div>
                                    @elseif($type == 'forwarded')
                                        <h3 class="text-xs font-semibold">
                                            Date Received
                                        </h3>
                                        <div class="text-sm">{{ $advice->sent_at?->format('F jS, Y') }}</div>
                                    @elseif ($type == 'received')
                                        <h3 class="text-xs font-semibold">
                                            Date Received
                                        </h3>
                                        <div class="text-sm">{{ $advice->forwarded_at?->format('F jS, Y') }}</div>
                                    @endif
                                </div>
                                <div class="relative">
                                    <x-dropdown>
                                        <x-slot name="trigger">
                                            <x-icon name="ellipsis-vertical"
                                                    size="10" />
                                        </x-slot>
                                        <x-dropdown.item wire:navigate
                                                         href="{{ route('legal-advices.detail', ['id' => $advice->id]) }}"
                                                         icon="eye"
                                                         label="View" />
                                    </x-dropdown>
                                </div>
                            </div>
                        </div>
                        {{-- <div class="ml-16 hidden gap-2 px-4 md:flex">
                        <h3 class="text-xs font-semibold">Legal Advice Status:</h3>
                        <div class="text-xs text-green-700">Acknowledged</div>
                    </div> --}}
                    </li>
                @empty
                    <li class="mt-2 flex w-full items-center justify-center">
                        <span>No legal advice found</span>
                    </li>
                @endforelse
            </ul>
            <div class="mt-2 flex justify-center pb-4">
                {{ $this->legalAdvices->links() }}
            </div>
        </div>
        {{-- <div class="sticky top-28 flex h-max flex-col bg-white shadow">
            <div class="border-b-2 border-gray-300 p-4">
                <h3>Filter</h3>
            </div>
            <div class="flex h-full flex-col gap-6 p-4">
                <div class="flex flex-col gap-2">
                    <label for="">Status</label><select class="w-full rounded border p-2">
                        <option value="">Select Status</option>
                    </select>
                </div>
            </div>
        </div> --}}
    </div>
</div>
