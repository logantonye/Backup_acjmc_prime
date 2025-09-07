<div>
    <div class="md:p-6 p-4 flex flex-col gap-4 md:gap-6 h-full">
        <div class="grid md:grid-cols-3 gap-6">
            <div class="bg-white shadow md:col-span-2 h-max">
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
                        <label for="division">Category</label>
                        <select id="division" class="border-2">
                            <option value="">Select</option>
                            @foreach ($this->categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex flex-col gap-2"><label for="">Date</label>
                        <div class="flex md:flex-row flex-col gap-4">
                            <div class="flex-col"><label for="" class="text-xs">Start Date</label>
                                <input type="date" class="border-2 p-2" max="{{ date('Y-m-d') }}">
                            </div>
                            <div class="flex-col"><label for="" class="text-xs">End Date</label>
                                <input type="date" class="border-2 p-2" max="{{ date('Y-m-d') }}">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>