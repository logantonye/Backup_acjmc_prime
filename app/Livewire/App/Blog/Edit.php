<?php

namespace App\Livewire\App\Blog;

use App\Concerns\WithTempUploadedFiles;
use App\Models\BlogPost;
use Livewire\Component;
use Livewire\WithFileUploads;

class Edit extends Component
{
    use WithTempUploadedFiles, WithFileUploads;

    public BlogPost $post;
    public $title = '';
    public $content = '';
    public $published = false;
    public $images = [];
    public $existingImages = [];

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
            'published_at' => $this->published && !$this->post->published_at ? now() : $this->post->published_at,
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
            \Storage::disk('public')->delete($image->path);
            $image->delete();
            $this->existingImages = $this->post->images->toArray();
            flash()->success('Image removed successfully');
        }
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
        return view('livewire.app.blog.edit');
    }
}
