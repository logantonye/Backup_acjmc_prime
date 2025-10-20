<?php

namespace App\Livewire;

use App\Models\BlogPost as BlogPostModel;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.dist')]
class BlogPost extends Component
{
    public BlogPostModel $post;

    public function mount($slug)
    {
        $this->post = BlogPostModel::with(['user', 'images'])
            ->where('slug', $slug)
            ->published()
            ->firstOrFail();
    }

    public function render()
    {
        return view('livewire.blog-post');
    }
}
