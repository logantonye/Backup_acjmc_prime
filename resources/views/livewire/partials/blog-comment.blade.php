@php($level = $level ?? 0)
@php($activeCommentId = $activeCommentId ?? null)
@php($replyAction = $replyAction ?? 'startReply')
@php($isActive = $activeCommentId === $comment->id)

<div class="{{ $level == 1 ? 'border-l border-gray-200 pl-4' : '' }}">
    <article wire:key="comment-{{ $comment->id }}"
             class="{{ $isActive ? 'border-blue-200 ring-1 ring-blue-200' : 'border-gray-200' }} rounded-lg border bg-white p-4 shadow-sm">
        <div class="flex items-start justify-between">
            <p class="text-sm font-semibold text-blue-950">{{ $comment->name }}</p>
            <time datetime="{{ $comment->created_at->format('Y-m-d') }}"
                  class="text-xs text-gray-400">
                {{ $comment->created_at->diffForHumans() }}
            </time>
        </div>

        <p class="wrap-break-word mt-3 hyphens-auto text-sm text-gray-700">{{ $comment->comment }}</p>

        <div class="mt-3 flex justify-end">
            <button type="button"
                    wire:click="{{ $replyAction }}({{ $comment->id }})"
                    class="text-xs font-semibold text-blue-950 hover:underline">
                Reply
            </button>
        </div>
    </article>

    @if ($comment->replies && $comment->replies->isNotEmpty())
        <div class="mt-4 space-y-4">
            @foreach ($comment->replies as $reply)
                @include('livewire.partials.blog-comment', [
                    'comment' => $reply,
                    'activeCommentId' => $activeCommentId,
                    'replyAction' => $replyAction,
                    'level' => $level + 1,
                ])
            @endforeach
        </div>
    @endif
</div>
