@props(['report'])

<tr class="transition-colors hover:bg-gray-50">
    <td class="whitespace-nowrap px-4 py-3 text-gray-700">{{ $report->id }}</td>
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
    <td class="whitespace-nowrap px-4 py-3">{{ $report->type->name }}</td>
    <td class="whitespace-nowrap px-4 py-3">
        {{ substr($report->description, 0, 20) }}{{ strlen($report->description) > 20 ? '...' : '' }}</td>
    <td class="whitespace-nowrap px-4 py-3">{{ $report->created_at->format('F jS, Y') }}</td>
    <td class="whitespace-nowrap px-4 py-3">
        <div class="flex items-center gap-1 text-gray-700">
            @if ($report->status === 'not_opened')
                <x-icon name="clock"
                        class="size-5 text-yellow-500" />
            @else
                <x-icon name="check"
                        class="size-5 text-green-500" />
            @endif
            <span class="text-sm">{{ Str::of($report->status)->replace('_', ' ')->title()->toString() }}</span>
        </div>
    </td>
    <td class="whitespace-nowrap px-4 py-3">
        <div class="hidden flex-col md:flex">
            @if ($report->report_direction === 'received')
                <div class="text-sm text-blue-900">{{ $report->reportable->fullName() }}</div>
                <div class="text-xs text-gray-500">From</div>
            @else
                <div class="text-sm text-blue-900">{{ $report->recipient->profile->fullName() }}</div>
                <div class="text-xs text-gray-500">To</div>
            @endif
        </div>
    </td>
    <td class="whitespace-nowrap px-4 py-3">
        <span
              class="{{ $report->report_direction === 'sent' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800' }} inline-flex items-center rounded-full px-2 py-1 text-xs font-medium">
            @if ($report->report_direction === 'sent')
                <svg xmlns="http://www.w3.org/2000/svg"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke-width="1.5"
                     stroke="currentColor"
                     class="mr-1 h-3 w-3">
                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M6 12 3.269 3.125A59.769 59.769 0 0 1 21.485 12 59.768 59.768 0 0 1 3.27 20.875L5.999 12Zm0 0h7.5" />
                </svg>
                Sent
            @else
                <svg xmlns="http://www.w3.org/2000/svg"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke-width="1.5"
                     stroke="currentColor"
                     class="mr-1 h-3 w-3">
                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M9 8.25H7.5a2.25 2.25 0 0 0-2.25 2.25v9a2.25 2.25 0 0 0 2.25 2.25h9a2.25 2.25 0 0 0 2.25-2.25v-9a2.25 2.25 0 0 0-2.25-2.25H15M9 12l2 2 4-4m6-2a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
                Received
            @endif
        </span>
    </td>
    <td class="whitespace-nowrap px-4 py-3">
        <a wire:navigate
           href="{{ route('reports.detail', ['id' => $report->id]) }}"
           class="text-blue-900 hover:text-blue-800">View
        </a>
    </td>
</tr>
