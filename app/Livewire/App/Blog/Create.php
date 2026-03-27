<?php

namespace App\Livewire\App\Blog;

use App\Concerns\WithTempUploadedFiles;
use App\Models\BlogPost;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithFileUploads;

class Create extends Component
{
    use WithFileUploads, WithTempUploadedFiles;

    public $title = '';

    public $content = '';

    public $published = false;

    public $images = [];

    public function mount()
    {
        $this->authorize('manage blog');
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

    public function save()
    {
        $this->validate();

        $post = BlogPost::create([
            'title' => $this->title,
            'content' => $this->content,
            'published' => $this->published,
            'published_at' => $this->published ? now() : null,
            'user_id' => Auth::id(),
        ]);

        // Handle image uploads
        $this->saveImages($post);

        flash()->success('Blog post created successfully');

        return $this->redirect(route('app.blog.posts'), navigate: true);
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
        return view('livewire.app.blog.create');
    }
}
