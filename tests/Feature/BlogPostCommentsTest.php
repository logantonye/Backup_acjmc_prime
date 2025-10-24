<?php

use App\Livewire\BlogPost;
use App\Models\BlogPost as BlogPostModel;
use App\Models\BlogPostComment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

it('allows visitors to submit comments with name and email', function (): void {
    $post = BlogPostModel::factory()->published()->create();

    Livewire::test(BlogPost::class, ['slug' => $post->slug])
        ->set('name', 'Jane Doe')
        ->set('email', 'jane@example.com')
        ->set('comment', 'Great read!')
        ->call('submitComment')
        ->assertHasNoErrors();
    expect(BlogPostComment::query()->where('blog_post_id', $post->id)->count())->toBe(1);

    $this->assertDatabaseHas('blog_post_comments', [
        'blog_post_id' => $post->id,
        'name' => 'Jane Doe',
        'email' => 'jane@example.com',
        'comment' => 'Great read!',
    ]);
});
