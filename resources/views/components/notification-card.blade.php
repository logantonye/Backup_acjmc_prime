@props(['notification'])

<div x-data="{ notification: @js($notification) }"
     wire:click="markAsRead(notification.id)"
     class="@if (!$notification->is_read) bg-blue-100 @endif flex flex-col border-b border-gray-300 p-4 hover:bg-gray-100">
    <div class="flex gap-2">
        <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-blue-950 text-white">
            <x-icon name="bell"
                    class="h-5" />
        </div>
        <div class="flex flex-col gap-2">
            <div class="flex flex-col">
                <p class="text-md font-medium">{{ $notification->title }}</p>
                <p class="text-xs text-gray-600">{{ $notification->message }}</p>
            </div>
            <div class="shrink-0 text-xs text-gray-400">
                {{ $notification->created_at?->diffForHumans() }}
            </div>
        </div>
    </div>
</div>
