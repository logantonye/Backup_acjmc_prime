<?php

namespace App\Livewire\App\Blog;

use App\Concerns\WithTempUploadedFiles;
use App\Models\BlogPost;
use App\Models\BlogPostComment;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Component;
use Livewire\WithFileUploads;

class Edit extends Component
{
    use WithFileUploads, WithTempUploadedFiles;

    public BlogPost $post;

    public $title = '';

    public $content = '';

    public $published = false;

    public $images = [];

    public $existingImages = [];

    public $replyBody = '';

    public $replyingToCommentId = null;

    public $replyingToCommentAuthor = null;

    public $replyingToCommentExcerpt = null;

    public function mount($id)
    {
        $this->authorize('manage blog');

        $this->post = BlogPost::with('images')->findOrFail($id);
        $this->title = $this->post->title;
        $this->content = $this->post->content;
        $this->published = $this->post->published;
        $this->existingImages = $this->post->images->toArray();
    }

    public function rules()
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'published' => ['boolean'],
            'images' => ['nullable', 'array'],
            'images.*' => ['image', 'max:5120'], // 5MB max
        ];
    }

    public function update()
    {
        $this->validate();

        $this->post->update([
            'title' => $this->title,
            'content' => $this->content,
            'published' => $this->published,
            'published_at' => $this->published && ! $this->post->published_at ? now() : $this->post->published_at,
        ]);

        // Handle new image uploads
        $this->saveImages($this->post);

        flash()->success('Blog post updated successfully');

        return $this->redirect(route('app.blog.posts'), navigate: true);
    }

    public function removeExistingImage($imageId)
    {
        $image = $this->post->images()->find($imageId);
        if ($image) {
            Storage::disk('public')->delete($image->path);
            $image->delete();
            $this->existingImages = $this->post->images->toArray();
            flash()->success('Image removed successfully');
        }
    }

    public function beginReply($commentId): void
    {
        $comment = BlogPostComment::query()
            ->where('blog_post_id', $this->post->id)
            ->findOrFail($commentId);

        $this->replyingToCommentId = $comment->id;
        $this->replyingToCommentAuthor = $comment->name;
        $this->replyingToCommentExcerpt = Str::limit($comment->comment, 100);
        $this->replyBody = '';
    }

    public function cancelCommentReply(): void
    {
        $this->replyingToCommentId = null;
        $this->replyingToCommentAuthor = null;
        $this->replyingToCommentExcerpt = null;
        $this->replyBody = '';
    }

    public function submitCommentReply(): void
    {
        $this->authorize('manage blog');

        $validated = $this->validate([
            'replyBody' => ['required', 'string', 'max:1000'],
            'replyingToCommentId' => [
                'required',
                Rule::exists('blog_post_comments', 'id')->where(fn ($query) => $query->where('blog_post_id', $this->post->id)),
            ],
        ]);

        $user = auth()->user();
        $authorName = $user?->profile->name ?? $user?->name ?? 'ACJMC';
        $authorEmail = $user?->email ?? 'admin@example.com';

        $this->post->comments()->create([
            'name' => $authorName,
            'email' => $authorEmail,
            'comment' => $validated['replyBody'],
            'parent_id' => $validated['replyingToCommentId'],
        ]);

        $this->cancelCommentReply();
        $this->post->refresh();

        flash()->success('Reply posted successfully');
    }

    private function saveImages($post)
    {
        if (empty($this->images)) {
            return;
        }

        foreach ($this->images as $image) {
            if ($image) {
                $path = $image->store('blog-images', 'public');
                $post->images()->create([
                    'path' => $path,
                ]);
            }
        }
    }

    public function render()
    {
        $comments = $this->post->rootComments()
            ->with([
                'replies' => fn ($query) => $query->with('replies'),
            ])
            ->orderByDesc('created_at')
            ->get();

        return view('livewire.app.blog.edit', compact('comments'));
    }
}
