<div wire:poll.30s="pollForNewMessages">
    @if ($count > 0)
        <x-mini-badge sm
                      negative
                      rounded
                      label="{{ $count }}" />
    @endif
</div>
