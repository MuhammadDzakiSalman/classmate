<?php

namespace Database\Factories;

use App\Models\Classroom;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'classroom_id' => Classroom::factory(),
            'user_id' => User::factory(),
            'type' => fake()->randomElement(['material', 'quiz']),
            'title' => fake()->sentence(4),
            'description' => fake()->paragraph(),
            'published_at' => fake()->dateTimeBetween('-1 month', 'now'),
        ];
    }

    /**
     * Indicate that the post is a material.
     */
    public function material(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'material',
        ]);
    }

    /**
     * Indicate that the post is a quiz.
     */
    public function quiz(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'quiz',
        ]);
    }
}
