@props(['report', 'received'])

<tr class="hover:bg-gray-50 transition-colors">
    <td class="px-4 py-3 whitespace-nowrap text-gray-700">{{ $report->id }}</td>
    <td class="px-4 py-3 whitespace-nowrap">
        <a class="h-10 w-10 rounded-full bg-blue-100 text-blue-900 flex items-center justify-center" wire:navigate
            href="{{ route('reports.detail', ['id' => $report->id]) }}">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"
                data-slot="icon" class="h-5">
                <path
                    d="M5.625 1.5c-1.036 0-1.875.84-1.875 1.875v17.25c0 1.035.84 1.875 1.875 1.875h12.75c1.035 0 1.875-.84 1.875-1.875V12.75A3.75 3.75 0 0 0 16.5 9h-1.875a1.875 1.875 0 0 1-1.875-1.875V5.25A3.75 3.75 0 0 0 9 1.5H5.625Z">
                </path>
                <path
                    d="M12.971 1.816A5.23 5.23 0 0 1 14.25 5.25v1.875c0 .207.168.375.375.375H16.5a5.23 5.23 0 0 1 3.434 1.279 9.768 9.768 0 0 0-6.963-6.963Z">
                </path>
            </svg>
        </a>
    </td>
    <td class="px-4 py-3 whitespace-nowrap">{{ $report->type->name }}</td>
    <td class="px-4 py-3 whitespace-nowrap">{{ substr($report->description, 0, 20) }}{{ strlen($report->description) >
        20 ? '...' : '' }}</td>
    <td class="px-4 py-3 whitespace-nowrap">{{ $report->created_at->format('F jS, Y') }}</td>
    <td class="px-4 py-3 whitespace-nowrap">
        <div class="flex items-center gap-1 text-gray-700">
            @if ($report->status === 'pending')
            <x-icon name="clock" class="size-5 text-yellow-500" />
            @else
            <x-icon name="check" class="size-5 text-green-500" />
            @endif
            <span class="text-sm">{{ Str::of($report->status)->title()->toString() }}</span>
        </div>
    </td>
    @if ($received)
    <td class="px-4 py-3 whitespace-nowrap">
        <div class="flex-col hidden md:flex">
            <div class="text-blue-900 text-sm">{{ $report->reportable->fullName() }}</div>
        </div>
    </td>
    @else
    <td class="px-4 py-3 whitespace-nowrap">
        <div class="flex-col hidden md:flex">
            <div class="text-blue-900 text-sm">{{ $report->recipient->profile->fullName() }}</div>
        </div>
    </td>
    @endif
    <td class="px-4 py-3 whitespace-nowrap">
        <a wire:navigate href="{{ route('reports.detail', ['id' => $report->id]) }}"
            class="text-blue-900 hover:text-blue-800">View
        </a>
    </td>
</tr>