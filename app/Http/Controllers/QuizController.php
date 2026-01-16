<?php

namespace App\Http\Controllers;

use App\Models\Answer;
use App\Models\Classroom;
use App\Models\Post;
use App\Models\Question;
use App\Models\Quiz;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class QuizController extends Controller
{
    /**
     * Tampilkan form buat kuis
     */
    public function create(Classroom $classroom)
    {
        // Pastikan user adalah guru kelas ini
        $this->authorizeTeacher($classroom);

        return view('classroom.create-quizzes', [
            'classroom' => $classroom,
        ]);
    }

    /**
     * Simpan kuis baru
     */
    public function store(Request $request, Classroom $classroom)
    {
        // Pastikan user adalah guru kelas ini
        $this->authorizeTeacher($classroom);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'duration' => ['nullable', 'integer', 'min:1'],
            'deadline' => ['required', 'date', 'after:now'],
            'questions' => ['required', 'array', 'min:1'],
            'questions.*.text' => ['required', 'string'],
            'questions.*.image' => ['nullable', 'image', 'max:2048'],
            'questions.*.answers' => ['required', 'array', 'min:1'],
            'questions.*.answers.*.text' => ['nullable', 'string'],
            'questions.*.answers.*.image' => ['nullable', 'image', 'max:2048'],
            'questions.*.answers.*.is_correct' => ['required', 'boolean'],
        ]);

        // Validasi: setiap jawaban harus memiliki minimal text atau image
        foreach ($validated['questions'] as $qIndex => $question) {
            foreach ($question['answers'] as $aIndex => $answer) {
                $hasText = ! empty($answer['text']);
                $hasImage = $request->hasFile("questions.{$qIndex}.answers.{$aIndex}.image");

                if (! $hasText && ! $hasImage) {
                    return back()->withErrors([
                        "questions.{$qIndex}.answers.{$aIndex}" => 'Soal '.($qIndex + 1).', Jawaban '.($aIndex + 1).' harus memiliki teks atau gambar.',
                    ])->withInput();
                }
            }
        }

        // Validasi: setiap soal harus memiliki tepat 1 jawaban benar
        foreach ($validated['questions'] as $qIndex => $question) {
            $correctCount = collect($question['answers'])->where('is_correct', true)->count();
            if ($correctCount !== 1) {
                return back()->withErrors([
                    "questions.{$qIndex}.answers" => 'Soal '.($qIndex + 1).' harus memiliki tepat 1 jawaban benar.',
                ])->withInput();
            }
        }

        DB::beginTransaction();
        try {
            // Buat post
            $post = Post::create([
                'classroom_id' => $classroom->id,
                'user_id' => Auth::id(),
                'type' => 'quiz',
                'title' => $validated['title'],
                'description' => $validated['description'],
                'published_at' => now(),
            ]);

            // Buat quiz
            $quiz = Quiz::create([
                'post_id' => $post->id,
                'duration_minutes' => $validated['duration'],
                'deadline' => $validated['deadline'],
                'total_points' => 0,
                'shuffle_questions' => false,
                'show_result' => true,
            ]);

            // Hitung poin per soal (total 100 dibagi jumlah soal)
            $questionCount = count($validated['questions']);
            $pointsPerQuestion = floor(100 / $questionCount);
            $totalPoints = 100; // Total poin selalu 100

            // Buat questions dan answers
            foreach ($validated['questions'] as $qIndex => $questionData) {
                // Upload gambar soal jika ada
                $questionImage = null;
                if ($request->hasFile("questions.{$qIndex}.image")) {
                    $questionImage = $request->file("questions.{$qIndex}.image")
                        ->store("quizzes/{$quiz->id}/questions", 'public');
                }

                // Soal terakhir mendapat sisa poin untuk memastikan total = 100
                $points = ($qIndex === $questionCount - 1)
                    ? 100 - ($pointsPerQuestion * ($questionCount - 1))
                    : $pointsPerQuestion;

                $question = Question::create([
                    'quiz_id' => $quiz->id,
                    'question_text' => $questionData['text'],
                    'question_image' => $questionImage,
                    'points' => $points,
                    'order' => $qIndex,
                ]);

                // Buat answers
                foreach ($questionData['answers'] as $aIndex => $answerData) {
                    // Upload gambar jawaban jika ada
                    $answerImage = null;
                    if ($request->hasFile("questions.{$qIndex}.answers.{$aIndex}.image")) {
                        $answerImage = $request->file("questions.{$qIndex}.answers.{$aIndex}.image")
                            ->store("quizzes/{$quiz->id}/answers", 'public');
                    }

                    Answer::create([
                        'question_id' => $question->id,
                        'answer_text' => $answerData['text'] ?? null,
                        'answer_image' => $answerImage,
                        'is_correct' => $answerData['is_correct'],
                        'order' => $aIndex,
                    ]);
                }
            }

            // Update total points
            $quiz->update(['total_points' => $totalPoints]);

            DB::commit();

            return redirect()->route('classroom.show', $classroom)
                ->with('success', 'Kuis berhasil dibuat dengan '.count($validated['questions']).' soal!');
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->withErrors(['error' => 'Terjadi kesalahan saat menyimpan kuis: '.$e->getMessage()])->withInput();
        }
    }

    /**
     * Cek apakah user adalah guru kelas
     */
    private function authorizeTeacher(Classroom $classroom)
    {
        $user = Auth::user();
        $member = $classroom->members()->where('user_id', $user->id)->first();

        if (! $member || $member->pivot->role !== 'teacher') {
            abort(403, 'Anda tidak memiliki akses untuk membuat kuis di kelas ini.');
        }
    }
}
