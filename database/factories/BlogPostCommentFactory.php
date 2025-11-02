<?php

namespace Database\Factories;

use App\Models\BlogPost;
use App\Models\BlogPostComment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BlogPostComment>
 */
class BlogPostCommentFactory extends Factory
{
    protected $model = BlogPostComment::class;

    public function definition(): array
    {
        return [
            'blog_post_id' => BlogPost::factory(),
            'parent_id' => null,
            'name' => $this->faker->name(),
            'email' => $this->faker->safeEmail(),
            'comment' => $this->faker->sentence(12, true),
        ];
    }

    public function forParent(BlogPostComment $parent): static
    {
        return $this->state(fn () => [
            'blog_post_id' => $parent->blog_post_id,
            'parent_id' => $parent->id,
        ]);
    }
}
