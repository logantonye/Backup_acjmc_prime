@props(['return'])

<li class="flex flex-col gap-2 py-4">
    <div class="flex grid-cols-1 flex-wrap justify-between gap-4 md:grid md:grid-cols-7">
        <div class="col-span-1 flex items-center gap-4 md:col-span-2">
            <a class="flex h-12 w-12 items-center justify-center rounded-full bg-blue-100 text-blue-950"
               wire:navigate
               href="{{ route('returns.detail', ['id' => $return->id]) }}">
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
               href="{{ route('returns.detail', ['id' => $return->id]) }}">
                <h3 class="text-xs font-semibold">{{ $return->title }}</h3>
                <p class="text-xs text-gray-500 md:text-sm">
                    {{ substr($return->description, 0, 20) }}{{ strlen($return->description) > 20 ? '...' : '' }}</p>
            </a>
        </div>
        <div class="col-span-1 mt-2 flex flex-col items-start justify-center text-sm md:col-span-2 md:mt-0">
            <h3 class="text-xs font-semibold">Date</h3>
            {{ $return->created_at->format('M d, Y') }}
        </div>
        <div class="col-span-1 mt-2 flex items-center justify-between gap-6 md:col-span-3 md:mt-0">
            <div class="hidden flex-col md:flex">
                <h3 class="text-xs font-semibold">Status</h3>
                <div class="flex items-center gap-1 text-gray-700">
                    @if ($return->status === 'not_opened')
                        <x-icon name="clock"
                                class="size-5 text-yellow-500" />
                    @else
                        <x-icon name="check"
                                class="size-5 text-green-500" />
                    @endif
                    <span class="text-sm">{{ Str::of($return->status)->replace('_', ' ')->title()->toString() }}</span>
                </div>
            </div>
            <div class="relative"
                 data-headlessui-state="">
                <x-dropdown>
                    <x-slot name="trigger">
                        <x-icon name="ellipsis-vertical"
                                size="10" />
                    </x-slot>
                    <x-dropdown.item wire:navigate
                                     href="{{ route('returns.detail', ['id' => $return->id]) }}"
                                     icon="eye"
                                     label="View" />
                </x-dropdown>
            </div>
        </div>
    </div>
</li>
