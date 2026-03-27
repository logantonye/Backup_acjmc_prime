<?php

namespace App\Livewire;

use App\Models\BlogPost as BlogPostModel;
use App\Models\BlogPostComment;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.dist')]
class BlogPost extends Component
{
    public BlogPostModel $post;

    public string $name = '';

    public string $email = '';

    public string $comment = '';

    public ?int $replyingTo = null;

    public ?string $replyingToName = null;

    public ?string $replyingToExcerpt = null;

    public function mount($slug)
    {
        $this->post = BlogPostModel::with(['user', 'images'])
            ->where('slug', $slug)
            ->published()
            ->firstOrFail();
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'comment' => ['required', 'string', 'max:1000'],
            'replyingTo' => [
                'nullable',
                Rule::exists('blog_post_comments', 'id')->where(fn ($query) => $query->where('blog_post_id', $this->post->id)),
            ],
        ];
    }

    public function startReply(int $commentId): void
    {
        $comment = BlogPostComment::query()
            ->where('blog_post_id', $this->post->id)
            ->findOrFail($commentId);

        $this->replyingTo = $comment->id;
        $this->replyingToName = $comment->name;
        $this->replyingToExcerpt = Str::limit($comment->comment, 100);

        $this->dispatch('comment-form-scroll');
    }

    public function cancelReply(): void
    {
        $this->replyingTo = null;
        $this->replyingToName = null;
        $this->replyingToExcerpt = null;
    }

    public function submitComment(): void
    {
        $validated = $this->validate();

        $this->post->comments()->create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'comment' => $validated['comment'],
            'parent_id' => $validated['replyingTo'] ?? null,
        ]);

        $this->reset(['name', 'email', 'comment']);
        $this->cancelReply();
        $this->post->refresh();

        session()->flash('commentSubmitted', 'Thanks for sharing your thoughts!');
    }

    public function render()
    {
        $comments = $this->post->rootComments()
            ->with([
                'replies' => fn ($query) => $query->with('replies'),
            ])
            // ->orderAsc('created_at')
            ->get();

        return view('livewire.blog-post', compact('comments'));
    }
}
