<?php

namespace Database\Factories;

use App\Models\Post;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Quiz>
 */
class QuizFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'post_id' => Post::factory()->quiz(),
            'duration_minutes' => fake()->randomElement([15, 30, 45, 60, 90]),
            'deadline' => fake()->dateTimeBetween('now', '+2 weeks'),
            'total_points' => 0, // Will be calculated from questions
            'shuffle_questions' => fake()->boolean(70),
            'show_result' => true,
        ];
    }

    /**
     * Indicate that the quiz has no deadline.
     */
    public function noDeadline(): static
    {
        return $this->state(fn (array $attributes) => [
            'deadline' => null,
        ]);
    }

    /**
     * Indicate that the quiz is expired.
     */
    public function expired(): static
    {
        return $this->state(fn (array $attributes) => [
            'deadline' => fake()->dateTimeBetween('-1 week', '-1 day'),
        ]);
    }
}
