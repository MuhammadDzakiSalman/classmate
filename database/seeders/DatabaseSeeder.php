<?php

namespace Database\Seeders;

use App\Models\Answer;
use App\Models\Classroom;
use App\Models\LeaderboardScore;
use App\Models\Material;
use App\Models\Post;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\QuizAnswer;
use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create teachers
        $teacher1 = User::create([
            'name' => 'Guru Demo',
            'email' => 'guru@demo.com',
            'password' => Hash::make('password'),
            'role' => 'teacher',
            'email_verified_at' => now(),
        ]);

        $teacher2 = User::create([
            'name' => 'Pak Budi',
            'email' => 'budi@demo.com',
            'password' => Hash::make('password'),
            'role' => 'teacher',
            'email_verified_at' => now(),
        ]);

        // Create students
        $students = [];
        $studentNames = [
            'Ahmad Rizki',
            'Siti Nurhaliza',
            'Budi Santoso',
            'Dewi Lestari',
            'Eko Prasetyo',
            'Fitri Handayani',
            'Gilang Ramadhan',
            'Hana Permata',
            'Irwan Setiawan',
            'Julia Putri',
        ];

        foreach ($studentNames as $index => $name) {
            $students[] = User::create([
                'name' => $name,
                'email' => 'siswa'.($index + 1).'@demo.com',
                'password' => Hash::make('password'),
                'role' => 'student',
                'email_verified_at' => now(),
            ]);
        }

        // Create classrooms
        $classrooms = [
            [
                'teacher' => $teacher1,
                'name' => 'Matematika Kelas X-A',
                'description' => 'Kelas Matematika untuk siswa kelas X-A. Materinya mencakup aljabar, geometri, dan trigonometri dasar.',
            ],
            [
                'teacher' => $teacher1,
                'name' => 'Fisika Dasar',
                'description' => 'Pembelajaran fisika dasar meliputi mekanika, termodinamika, dan gelombang.',
            ],
            [
                'teacher' => $teacher2,
                'name' => 'Pemrograman Web',
                'description' => 'Kelas pemrograman web menggunakan HTML, CSS, JavaScript dan PHP Laravel.',
            ],
            [
                'teacher' => $teacher2,
                'name' => 'Database Management',
                'description' => 'Pembelajaran tentang database relasional, SQL, dan normalisasi data.',
            ],
        ];

        foreach ($classrooms as $classData) {
            $classroom = Classroom::create([
                'teacher_id' => $classData['teacher']->id,
                'name' => $classData['name'],
                'description' => $classData['description'],
            ]);

            // Add teacher as member
            $classroom->members()->attach($classData['teacher']->id, [
                'role' => 'teacher',
                'joined_at' => now(),
            ]);

            // Add random students (5-8 per class)
            $selectedStudents = collect($students)->random(rand(5, 8));
            foreach ($selectedStudents as $student) {
                $classroom->members()->attach($student->id, [
                    'role' => 'student',
                    'joined_at' => now()->subDays(rand(1, 30)),
                ]);
            }

            // Create materials for each classroom
            $materialTitles = [
                'Pengenalan Konsep Dasar',
                'Materi Bab 1: Teori Fundamental',
                'Panduan Praktikum',
                'Rangkuman Materi Semester 1',
            ];

            foreach (array_slice($materialTitles, 0, rand(2, 4)) as $title) {
                $post = Post::create([
                    'classroom_id' => $classroom->id,
                    'user_id' => $classData['teacher']->id,
                    'type' => 'material',
                    'title' => $title,
                    'description' => fake()->paragraph(),
                    'published_at' => now()->subDays(rand(1, 20)),
                ]);

                Material::create([
                    'post_id' => $post->id,
                    // file_path, file_name, file_type are optional
                ]);
            }

            // Create quizzes for each classroom
            $quizTitles = [
                'Kuis Harian: Bab 1',
                'Ulangan Tengah Semester',
                'Quiz Pemahaman Konsep',
            ];

            foreach (array_slice($quizTitles, 0, rand(1, 3)) as $quizIndex => $title) {
                $post = Post::create([
                    'classroom_id' => $classroom->id,
                    'user_id' => $classData['teacher']->id,
                    'type' => 'quiz',
                    'title' => $title,
                    'description' => 'Kuis untuk mengukur pemahaman materi yang telah dipelajari.',
                    'published_at' => now()->subDays(rand(1, 15)),
                ]);

                $quiz = Quiz::create([
                    'post_id' => $post->id,
                    'duration_minutes' => fake()->randomElement([15, 30, 45, 60]),
                    'deadline' => now()->addDays(rand(3, 14)),
                    'shuffle_questions' => true,
                    'show_result' => true,
                ]);

                // Create questions for quiz
                $questionCount = rand(3, 5);
                $totalPoints = 0;

                for ($q = 1; $q <= $questionCount; $q++) {
                    $points = fake()->randomElement([10, 15, 20]);
                    $totalPoints += $points;

                    $question = Question::create([
                        'quiz_id' => $quiz->id,
                        'question_text' => fake()->sentence().' Apa jawaban yang benar?',
                        'question_type' => 'multiple_choice',
                        'points' => $points,
                        'order' => $q,
                    ]);

                    // Create 4 answers, 1 correct
                    $correctIndex = rand(0, 3);
                    for ($a = 0; $a < 4; $a++) {
                        Answer::create([
                            'question_id' => $question->id,
                            'answer_text' => fake()->sentence(3),
                            'is_correct' => $a === $correctIndex,
                            'order' => $a + 1,
                        ]);
                    }
                }

                $quiz->update(['total_points' => $totalPoints]);

                // Create quiz attempts for some students
                $classStudents = $classroom->students;
                $attemptingStudents = $classStudents->random(min($classStudents->count(), rand(2, 5)));

                foreach ($attemptingStudents as $student) {
                    $score = rand(30, $totalPoints);

                    $attempt = QuizAttempt::create([
                        'quiz_id' => $quiz->id,
                        'user_id' => $student->id,
                        'started_at' => now()->subDays(rand(1, 10)),
                        'finished_at' => now()->subDays(rand(0, 9)),
                        'score' => $score,
                        'total_points' => $totalPoints,
                    ]);

                    // Create quiz answers
                    foreach ($quiz->questions as $question) {
                        $selectedAnswer = $question->answers->random();
                        QuizAnswer::create([
                            'quiz_attempt_id' => $attempt->id,
                            'question_id' => $question->id,
                            'answer_id' => $selectedAnswer->id,
                            'is_correct' => $selectedAnswer->is_correct,
                            'points_earned' => $selectedAnswer->is_correct ? $question->points : 0,
                        ]);
                    }

                    // Update leaderboard
                    LeaderboardScore::updateOrCreate(
                        [
                            'user_id' => $student->id,
                            'classroom_id' => $classroom->id,
                        ],
                        [
                            'total_points' => $score,
                            'quizzes_completed' => 1,
                        ]
                    );
                }
            }
        }

        $this->command->info('Database seeded successfully!');
        $this->command->info('');
        $this->command->info('Demo Accounts:');
        $this->command->info('Teacher: guru@demo.com / password');
        $this->command->info('Teacher: budi@demo.com / password');
        $this->command->info('Student: siswa1@demo.com - siswa10@demo.com / password');
    }
}
