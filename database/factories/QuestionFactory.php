<?php

namespace Database\Factories;

use App\Models\Quiz;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Question>
 */
class QuestionFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'quiz_id' => Quiz::factory(),
            'question_text' => fake()->sentence() . '?',
            'question_type' => 'multiple_choice',
            'points' => fake()->randomElement([5, 10, 15, 20]),
            'order' => fake()->numberBetween(1, 10),
        ];
    }
}
