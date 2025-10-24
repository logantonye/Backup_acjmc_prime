<?php

namespace App\Livewire;

use App\Models\BlogPost as BlogPostModel;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.dist')]
class BlogPost extends Component
{
    public BlogPostModel $post;

    public string $name = '';

    public string $email = '';

    public string $comment = '';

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
        ];
    }

    public function submitComment(): void
    {
        $validated = $this->validate();

        $this->post->comments()->create($validated);

        $this->reset(['name', 'email', 'comment']);
        $this->post->refresh();

        session()->flash('commentSubmitted', 'Thanks for sharing your thoughts!');
    }

    public function render()
    {
        return view('livewire.blog-post', [
            'comments' => $this->post->comments()->latest()->get(),
        ]);
    }
}
