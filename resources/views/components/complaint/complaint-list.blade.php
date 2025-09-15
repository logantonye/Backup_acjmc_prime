@props(['complaint', 'index'])

<tr class="transition-colors hover:bg-gray-50">
    <td class="whitespace-nowrap px-4 py-3 text-gray-700">{{ $index }}</td>
    <td class="whitespace-nowrap px-4 py-3">
        <a class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-100 text-blue-900"
           wire:navigate
           href="{{ route('complaints.detail', ['id' => $complaint->id]) }}">
            <svg xmlns="http://www.w3.org/2000/svg"
                 viewBox="0 0 24 24"
                 fill="currentColor"
                 aria-hidden="true"
                 data-slot="icon"
                 class="h-5">
                <path
                      d="M5.625 1.5c-1.036 0-1.875.84-1.875 1.875v17.25c0 1.035.84 1.875 1.875 1.875h12.75c1.035 0 1.875-.84 1.875-1.875V12.75A3.75 3.75 0 0 0 16.5 9h-1.875a1.875 1.875 0 0 1-1.875-1.875V5.25A3.75 3.75 0 0 0 9 1.5H5.625Z">
                </path>
                <path
                      d="M12.971 1.816A5.23 5.23 0 0 1 14.25 5.25v1.875c0 .207.168.375.375.375H16.5a5.23 5.23 0 0 1 3.434 1.279 9.768 9.768 0 0 0-6.963-6.963Z">
                </path>
            </svg>
        </a>
    </td>
    <td class="whitespace-nowrap px-4 py-3">{{ $complaint->title }}</td>
    <td class="whitespace-nowrap px-4 py-3">
        {{ substr($complaint->description, 0, 20) }}{{ strlen($complaint->description) > 20 ? '...' : '' }}</td>
    <td class="whitespace-nowrap px-4 py-3">{{ $complaint->offences->first()->name ?? '' }}</td>
    <td class="whitespace-nowrap px-4 py-3">{{ $complaint->created_at->format('F jS, Yh:i A') }}</td>
    <td class="whitespace-nowrap px-4 py-3">N/A</td>
    <td class="whitespace-nowrap px-4 py-3">{{ $complaint->status->name }}</td>
    <td class="whitespace-nowrap px-4 py-3">N/A</td>
    <td class="px-4 py-3">
        <x-dropdown>
            <x-slot name="trigger">
                <x-icon name="ellipsis-vertical"
                        size="10" />
            </x-slot>
            <x-dropdown.item wire:navigate
                             href="{{ route('complaints.detail', ['id' => $complaint->id]) }}"
                             icon="eye"
                             label="View" />
            @if (auth()->user()->can('transfer complaints'))
                <x-dropdown.item x-on:click="$dispatch('transfer_initiated', {id: {{ $complaint->id }} })"
                                 icon="clipboard"
                                 label="Transfer" />
            @endif
            <x-dropdown.item icon="pencil-square"
                             label="Edit" />
        </x-dropdown>
    </td>
</tr>
