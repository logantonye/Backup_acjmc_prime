@props(['notification'])

<div wire:click="markAsRead({{ $notification->id }})"
    class="border-b border-gray-300 @if (!$notification->is_read) bg-gray-200 @endif hover:bg-gray-100 p-4 flex flex-col">
    <div class="flex gap-2">
        <div class="h-8 w-8 rounded-full bg-blue-950 text-white flex justify-center items-center shrink-0">
            <x-icon name="bell" class="h-5" />
        </div>
        <div class="flex flex-col gap-2">
            <div class="flex flex-col">
                <p class="text-md font-medium">{{ $notification->title }}</p>
                <p class="text-xs text-gray-600">{{ $notification->message }}</p>
            </div>
            <div class="text-xs text-gray-400 shrink-0">
                {{ $notification->created_at->diffForHumans() }}
            </div>
        </div>
    </div>
</div>