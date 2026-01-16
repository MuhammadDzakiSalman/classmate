<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Classroom>
 */
class ClassroomFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        $name = fake()->randomElement([
            'Matematika Kelas X',
            'Bahasa Indonesia Kelas XI',
            'Fisika Dasar',
            'Kimia Organik',
            'Biologi SMA',
            'Bahasa Inggris Advanced',
            'Sejarah Indonesia',
            'Pemrograman Web',
            'Database Management',
            'Algoritma & Struktur Data',
            'Kalkulus I',
            'Statistika Dasar',
        ]);

        return [
            'teacher_id' => User::factory(),
            'name' => $name,
            'code' => strtoupper(Str::random(6)),
            'slug' => Str::slug($name) . '-' . strtolower(Str::random(8)),
            'description' => fake()->paragraph(),
            'is_archived' => false,
        ];
    }

    /**
     * Indicate that the classroom is archived.
     */
    public function archived(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_archived' => true,
        ]);
    }
}
