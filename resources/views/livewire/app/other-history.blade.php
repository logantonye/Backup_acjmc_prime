<div>
    <div class="flex h-full flex-col gap-4 p-4 md:gap-6 md:p-6">
        <!-- Navigation Tabs -->
        <div class="rounded-lg bg-white shadow">
            <div class="border-b border-gray-200">
                <nav class="flex space-x-8 p-4"
                     aria-label="Tabs">
                    <a href="{{ route('history') }}"
                       class="whitespace-nowrap border-b-2 border-transparent px-1 py-2 text-sm font-medium text-gray-500 hover:border-gray-300 hover:text-gray-700">
                        History
                    </a>
                    <a href="{{ route('other-history') }}"
                       class="whitespace-nowrap border-b-2 border-blue-500 px-1 py-2 text-sm font-medium text-blue-600">
                        Divisions History
                    </a>
                </nav>
            </div>
        </div>

        <div class="grid gap-6 md:grid-cols-3">
            <div class="h-max bg-white shadow md:col-span-2">
                <div class="flex flex-col justify-between gap-4 border-b-2 border-gray-300 p-4 md:flex-row">
                    <h3 class="text-xl font-bold text-gray-800">Other History ({{ $this->histories->total() }})</h3>
                    <div class="flex items-center gap-4">
                        <div class="relative">
                            <input wire:model.live="search"
                                   type="text"
                                   placeholder="Search history..."
                                   class="rounded-lg border-2 border-gray-300 py-2 pl-10 pr-4 focus:border-blue-500 focus:outline-none">
                            <div class="absolute left-3 top-1/2 -translate-y-1/2 transform">
                                <x-icon name="magnifying-glass"
                                        class="h-4 w-4 text-gray-400" />
                            </div>
                        </div>
                    </div>
                </div>
                <table class="w-full border-collapse border-t border-gray-300">
                    <thead>
                        <tr class="border-b border-gray-300 bg-gray-100">
                            <th class="p-4 text-left">Profile</th>
                            <th class="p-4 text-left">Category</th>
                            <th class="p-4 text-left">Action</th>
                            <th class="p-4 text-left">Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($this->histories as $history)
                            <tr class="border-b border-gray-300">
                                <td class="p-4">
                                    @if ($history->historyable && method_exists($history->historyable, 'fullName'))
                                        {{ $history->historyable->fullName() }}
                                    @elseif($history->historyable && isset($history->historyable->name))
                                        {{ $history->historyable->name }}
                                    @else
                                        <span class="italic text-gray-500">Unknown Profile</span>
                                    @endif
                                </td>
                                <td class="p-4">{{ $history->category->name }}</td>
                                <td class="p-4">{{ $history->description }}</td>
                                <td class="p-4">{{ $history->created_at->format('F jS, Y, g:i A') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4"
                                    class="p-4 text-center">No history available</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="mt-2 flex justify-center pb-4">
                    {{ $this->histories->links() }}
                </div>
            </div>
            <div class="sticky top-28 flex h-max flex-col bg-white shadow">
                <div class="border-b-2 border-gray-300 p-4">
                    <h3>Filter</h3>
                </div>
                <div class="flex h-full flex-col gap-6 p-4">
                    <div class="flex flex-col gap-2">
                        <label for="categoryFilter">Category</label>
                        <select wire:model.live="selectedCategory"
                                id="categoryFilter"
                                class="border-2">
                            <option value="">All Categories</option>
                            @foreach ($this->categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex flex-col gap-2">
                        <label for="">Date Range</label>
                        <div class="flex flex-col gap-4 md:flex-row">
                            <div class="flex-col">
                                <label for="startDate"
                                       class="text-xs">Start Date</label>
                                <input wire:model.live="startDate"
                                       type="date"
                                       id="startDate"
                                       class="border-2 p-2"
                                       max="{{ date('Y-m-d') }}">
                            </div>
                            <div class="flex-col">
                                <label for="endDate"
                                       class="text-xs">End Date</label>
                                <input wire:model.live="endDate"
                                       type="date"
                                       id="endDate"
                                       class="border-2 p-2"
                                       max="{{ date('Y-m-d') }}"
                                       :min="startDate">
                            </div>
                        </div>
                    </div>

                    <!-- Filter Actions -->
                    <div class="mt-4 flex flex-col gap-2">
                        <button wire:click="resetFilters"
                                type="button"
                                class="rounded bg-gray-500 px-4 py-2 text-white transition-colors hover:bg-gray-600">
                            Clear Filters
                        </button>

                        <!-- Show active filter count -->
                        @if ($selectedCategory || $startDate || $endDate)
                            <div class="text-center text-xs text-blue-600">
                                @php
                                    $activeFilters = collect([$selectedCategory, $startDate, $endDate])
                                        ->filter()
                                        ->count();
                                @endphp
                                {{ $activeFilters }} filter{{ $activeFilters !== 1 ? 's' : '' }} active
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
