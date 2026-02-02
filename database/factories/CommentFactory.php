<?php

namespace Database\Factories;

use App\Models\CommentIG;
use App\Models\PostIG;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CommentIG>
 */
class CommentFactory extends Factory
{
     protected $model = CommentIG::class;

    public function definition(): array
    {
        return [
            'post_id' => PostIG::factory(),
            'author_name' => $this->faker->name(),
            'author_email' => $this->faker->safeEmail(),
            'body' => $this->faker->sentences(2, true),
            'approved' => $this->faker->boolean(90),
        ];
    }
}