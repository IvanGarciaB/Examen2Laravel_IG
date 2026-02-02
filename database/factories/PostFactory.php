<?php

namespace Database\Factories;

use App\Models\PostIG;
use App\Models\UserIG;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PostIG>
 */
class PostFactory extends Factory
{
     protected $model = PostIG::class;

    public function definition(): array
    {
        return [
            'user_id' => UserIG::factory(),
            'title' => $this->faker->sentence(6, true),
            'body' => $this->faker->paragraphs(3, true),
            'published_at' => $this->faker->optional(0.8)->dateTimeBetween('-6 months', 'now'),
        ];
    }
}