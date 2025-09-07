<div>
    <div class="md:p-6 p-4 flex flex-col gap-4 md:gap-6 h-full">
        <div class="grid md:grid-cols-3 gap-6">
            <div class="bg-white shadow md:col-span-2 h-max">
                <div class="border-b-2 border-gray-300 flex md:flex-row flex-col gap-4 p-4 justify-between">
                    <h3 class="text-xl font-bold text-gray-800">History ({{ $this->histories->total() }})</h3>
                    <div class="flex gap-4 items-center">
                        <div class="relative">
                            <input wire:model.live="search" type="text" placeholder="Search history..."
                                class="border-2 border-gray-300 rounded-lg pl-10 pr-4 py-2 focus:border-blue-500 focus:outline-none">
                            <div class="absolute left-3 top-1/2 transform -translate-y-1/2">
                                <x-icon name="magnifying-glass" class="w-4 h-4 text-gray-400" />
                            </div>
                        </div>
                    </div>
                </div>
                <table class="w-full border-collapse border-t border-gray-300">
                    <thead>
                        <tr class="bg-gray-100 border-b border-gray-300">
                            <th class="p-4 text-left">Category</th>
                            <th class="p-4 text-left">Action</th>
                            <th class="p-4 text-left">Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($this->histories as $history)
                        <tr class="border-b border-gray-300">
                            <td class="p-4">{{ $history->category->name }}</td>
                            <td class="p-4">{{ $history->description }}</td>
                            <td class="p-4">{{ $history->created_at->format('F jS, Y, g:i A') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="p-4 text-center">No history available</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="flex justify-center mt-2 pb-4">
                    {{ $this->histories->links() }}
                </div>
            </div>
            <div class="bg-white shadow flex flex-col h-max sticky top-28">
                <div class="border-b-2 border-gray-300 p-4">
                    <h3>Filter</h3>
                </div>
                <div class="h-full flex flex-col gap-6 p-4">
                    <div class="flex flex-col gap-2">
                        <label for="categoryFilter">Category</label>
                        <select wire:model.live="selectedCategory" id="categoryFilter" class="border-2">
                            <option value="">All Categories</option>
                            @foreach ($this->categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex flex-col gap-2">
                        <label for="">Date Range</label>
                        <div class="flex md:flex-row flex-col gap-4">
                            <div class="flex-col">
                                <label for="startDate" class="text-xs">Start Date</label>
                                <input wire:model.live="startDate" type="date" id="startDate" class="border-2 p-2"
                                    max="{{ date('Y-m-d') }}">
                            </div>
                            <div class="flex-col">
                                <label for="endDate" class="text-xs">End Date</label>
                                <input wire:model.live="endDate" type="date" id="endDate" class="border-2 p-2"
                                    max="{{ date('Y-m-d') }}" :min="startDate">
                            </div>
                        </div>
                    </div>

                    <!-- Filter Actions -->
                    <div class="flex flex-col gap-2 mt-4">
                        <button wire:click="resetFilters" type="button"
                            class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600 transition-colors">
                            Clear Filters
                        </button>

                        <!-- Show active filter count -->
                        @if($selectedCategory || $startDate || $endDate)
                        <div class="text-xs text-blue-600 text-center">
                            @php
                            $activeFilters = collect([$selectedCategory, $startDate, $endDate])->filter()->count();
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