<<<<<<< HEAD
@props(['report', 'iteration'])

<tr class="transition-colors hover:bg-gray-50">
    <td class="whitespace-nowrap px-4 py-3 text-gray-700">{{ $iteration }}</td>
=======
@props(['report'])

<tr class="transition-colors hover:bg-gray-50">
    <td class="whitespace-nowrap px-4 py-3 text-gray-700">{{ $report->id }}</td>
>>>>>>> main
    <td class="whitespace-nowrap px-4 py-3">
        <a class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-100 text-blue-900"
           wire:navigate
           href="{{ route('reports.detail', ['id' => $report->id]) }}">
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
    <td class="px-4 py-3 max-w-[150px]">
        <div class="truncate">{{ $report->type->name }}</div>
    </td>
    <td class="px-4 py-3 max-w-[200px]">
        <div class="truncate">{{ $report->description }}</div>
    </td>
    <td class="whitespace-nowrap px-4 py-3 max-w-[120px]">
        <div class="truncate">{{ $report->created_at->format('M j, Y') }}</div>
    </td>
    <td class="px-4 py-3 max-w-[130px]">
        <div class="flex items-center gap-1 text-gray-700">
            @if ($report->status === 'not_opened')
                <x-icon name="clock"
                        class="size-5 text-yellow-500" />
            @else
                <x-icon name="check"
                        class="size-5 text-green-500" />
            @endif
            <span class="truncate text-sm">{{ Str::of($report->status)->replace('_', ' ')->title()->toString() }}</span>
        </div>
    </td>
    <td class="px-4 py-3 max-w-[140px]">
        <div class="flex flex-col truncate">
            @if ($report->started_at && $report->ended_at)
                <div class="text-sm text-gray-700">{{ $report->started_at->format('M j, Y') }}</div>
                <div class="text-xs text-gray-500">to</div>
                <div class="text-sm text-gray-700">{{ $report->ended_at->format('M j, Y') }}</div>
            @elseif ($report->started_at)
                <div class="text-sm text-gray-700">{{ $report->started_at->format('M j, Y') }}</div>
                <div class="text-xs text-gray-500">onwards</div>
            @elseif ($report->ended_at)
                <div class="text-sm text-gray-700">Until {{ $report->ended_at->format('M j, Y') }}</div>
            @else
                <div class="text-sm text-gray-400">N/A</div>
            @endif
        </div>
    </td>
    <td class="px-4 py-3 max-w-[150px]">
        <div class="truncate text-sm text-blue-900">{{ $report->recipient->profile->fullName() }}</div>
    </td>
    <td class="whitespace-nowrap px-4 py-3">
        <a wire:navigate
           href="{{ route('reports.detail', ['id' => $report->id]) }}"
           class="text-blue-900 hover:text-blue-800">View
        </a>
    </td>
</tr>
