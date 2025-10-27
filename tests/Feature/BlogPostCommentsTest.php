<?php

use App\Livewire\App\Blog\Edit as EditComponent;
use App\Livewire\BlogPost;
use App\Models\BlogPost as BlogPostModel;
use App\Models\BlogPostComment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;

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
        'parent_id' => null,
    ]);
});

it('allows visitors to reply to an existing comment', function (): void {
    $post = BlogPostModel::factory()->published()->create();
    $parentComment = BlogPostComment::factory()->for($post, 'post')->create([
        'name' => 'Original Reader',
        'email' => 'reader@example.com',
        'comment' => 'Interesting insights.',
    ]);

    Livewire::test(BlogPost::class, ['slug' => $post->slug])
        ->call('startReply', $parentComment->id)
        ->set('name', 'Reply User')
        ->set('email', 'reply@example.com')
        ->set('comment', 'Thanks for sharing!')
        ->call('submitComment')
        ->assertHasNoErrors();

    $this->assertDatabaseHas('blog_post_comments', [
        'blog_post_id' => $post->id,
        'parent_id' => $parentComment->id,
        'name' => 'Reply User',
        'email' => 'reply@example.com',
        'comment' => 'Thanks for sharing!',
    ]);
});

it('allows admins to reply to comments from the dashboard', function (): void {
    $post = BlogPostModel::factory()->published()->create();
    $comment = BlogPostComment::factory()->for($post, 'post')->create([
        'name' => 'Site Visitor',
        'email' => 'visitor@example.com',
        'comment' => 'Can you clarify a point?',
    ]);

    $admin = User::factory()->create();
    $permission = Permission::firstOrCreate(['name' => 'manage blog']);
    $admin->givePermissionTo($permission);

    $this->actingAs($admin);

    Livewire::test(EditComponent::class, ['id' => $post->id])
        ->call('beginReply', $comment->id)
        ->set('replyBody', 'Thanks for reaching out, here are more details.')
        ->call('submitCommentReply')
        ->assertHasNoErrors();

    $this->assertDatabaseHas('blog_post_comments', [
        'blog_post_id' => $post->id,
        'parent_id' => $comment->id,
        'comment' => 'Thanks for reaching out, here are more details.',
        'name' => $admin->profile->name,
        'email' => $admin->email,
    ]);
});
