<?php

namespace App\Livewire\App\Blog;

use App\Models\BlogPost;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class BlogPosts extends Component
{
    use WithPagination;

    #[Url]
    public string $search = '';

    #[Url]
    public string $statusFilter = 'all';

    public function mount()
    {
        $this->authorize('manage blog');
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedStatusFilter(): void
    {
        $this->resetPage();
    }

    public function togglePublished($postId)
    {
        $post = BlogPost::findOrFail($postId);
        $post->published = ! $post->published;
        $post->published_at = $post->published ? now() : null;
        $post->save();

        flash()->success($post->published ? 'Post published successfully' : 'Post unpublished successfully');
    }

    public function deletePost($postId)
    {
        $post = BlogPost::findOrFail($postId);
        $post->images()->delete();
        $post->delete();

        flash()->success('Post deleted successfully');
    }

    public function render()
    {
        $posts = BlogPost::with(['user', 'images'])
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('title', 'like', '%'.$this->search.'%')
                        ->orWhere('content', 'like', '%'.$this->search.'%');
                });
            })
            ->when($this->statusFilter !== 'all', function ($query) {
                if ($this->statusFilter === 'published') {
                    $query->where('published', true);
                } else {
                    $query->where('published', false);
                }
            })
            ->latest()
            ->paginate(20);

        return view('livewire.app.blog.blog-posts', compact('posts'));
    }
}
