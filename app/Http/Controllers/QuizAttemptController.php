<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use App\Models\Post;
use App\Models\Quiz;
use App\Models\QuizAnswer;
use App\Models\QuizAttempt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuizAttemptController extends Controller
{
    /**
     * Mulai mengerjakan kuis
     */
    public function start(Classroom $classroom, Post $post)
    {
        $user = Auth::user();

        // Validasi post adalah quiz
        if (! $post->isQuiz() || ! $post->quiz) {
            abort(404, 'Kuis tidak ditemukan.');
        }

        $quiz = $post->quiz;

        // Cek akses ke kelas
        $member = $classroom->members()->where('user_id', $user->id)->first();
        if (! $member) {
            abort(403, 'Anda tidak memiliki akses ke kelas ini.');
        }

        // Hanya siswa yang bisa mengerjakan kuis
        if ($user->isTeacher()) {
            return redirect()->route('post.show', [$classroom, $post])
                ->with('error', 'Guru tidak dapat mengerjakan kuis.');
        }

        // Cek deadline
        if ($quiz->isExpired()) {
            return redirect()->route('post.show', [$classroom, $post])
                ->with('error', 'Kuis sudah melewati batas waktu.');
        }

        // Cek apakah sudah pernah mengerjakan (kuis hanya bisa dikerjakan sekali)
        $finishedAttempt = QuizAttempt::where('quiz_id', $quiz->id)
            ->where('user_id', $user->id)
            ->whereNotNull('finished_at')
            ->first();

        if ($finishedAttempt) {
            return redirect()->route('quiz.result', [$classroom, $post, $finishedAttempt])
                ->with('info', 'Anda sudah mengerjakan kuis ini.');
        }

        // Cek apakah ada attempt yang belum selesai
        $existingAttempt = QuizAttempt::where('quiz_id', $quiz->id)
            ->where('user_id', $user->id)
            ->whereNull('finished_at')
            ->first();

        if ($existingAttempt) {
            // Lanjutkan attempt yang ada
            return redirect()->route('quiz.take', [$classroom, $post, $existingAttempt]);
        }

        // Buat attempt baru
        $attempt = QuizAttempt::create([
            'quiz_id' => $quiz->id,
            'user_id' => $user->id,
            'score' => 0,
            'total_points' => $quiz->total_points,
            'started_at' => now(),
        ]);

        return redirect()->route('quiz.take', [$classroom, $post, $attempt]);
    }

    /**
     * Halaman pengerjaan kuis
     */
    public function take(Classroom $classroom, Post $post, QuizAttempt $attempt)
    {
        $user = Auth::user();

        // Validasi attempt milik user (gunakan loose comparison untuk menghindari type mismatch)
        if ($attempt->user_id != $user->id) {
            abort(403, 'Anda tidak memiliki akses ke attempt ini.');
        }

        // Cek apakah sudah selesai
        if ($attempt->isFinished()) {
            return redirect()->route('quiz.result', [$classroom, $post, $attempt]);
        }

        $quiz = $post->quiz;
        $quiz->load(['questions.answers']);

        // Ambil jawaban yang sudah ada
        $savedAnswers = $attempt->answers()->pluck('answer_id', 'question_id')->toArray();

        // Hitung waktu tersisa
        $remainingTime = null;
        if ($quiz->duration_minutes) {
            // Cast ke integer untuk menghindari error Carbon
            $endTime = $attempt->started_at->addMinutes((int) $quiz->duration_minutes);
            $remainingTime = max(0, now()->diffInSeconds($endTime, false));

            // Jika waktu habis, auto-submit
            if ($remainingTime <= 0) {
                $this->autoSubmit($attempt);

                return redirect()->route('quiz.result', [$classroom, $post, $attempt]);
            }
        }

        return view('quiz.take', [
            'classroom' => $classroom,
            'post' => $post,
            'quiz' => $quiz,
            'attempt' => $attempt,
            'savedAnswers' => $savedAnswers,
            'remainingTime' => $remainingTime,
        ]);
    }

    /**
     * Simpan jawaban sementara (auto-save)
     */
    public function saveAnswer(Request $request, QuizAttempt $attempt)
    {
        $user = Auth::user();

        // Validasi (gunakan loose comparison untuk menghindari type mismatch)
        if ($attempt->user_id != $user->id || $attempt->isFinished()) {
            return response()->json(['error' => 'Invalid attempt'], 403);
        }

        $validated = $request->validate([
            'question_id' => ['required', 'exists:questions,id'],
            'answer_id' => ['required', 'exists:answers,id'],
        ]);

        // Simpan atau update jawaban
        QuizAnswer::updateOrCreate(
            [
                'attempt_id' => $attempt->id,
                'question_id' => $validated['question_id'],
            ],
            [
                'answer_id' => $validated['answer_id'],
            ]
        );

        return response()->json(['success' => true]);
    }

    /**
     * Submit kuis
     */
    public function submit(Request $request, Classroom $classroom, Post $post, QuizAttempt $attempt)
    {
        $user = Auth::user();

        // Validasi
        if ($attempt->user_id != $user->id) {
            abort(403);
        }

        if ($attempt->isFinished()) {
            return redirect()->route('quiz.result', [$classroom, $post, $attempt]);
        }

        // Simpan semua jawaban dari request
        if ($request->has('answers')) {
            foreach ($request->answers as $questionId => $answerId) {
                if ($answerId) {
                    QuizAnswer::updateOrCreate(
                        [
                            'attempt_id' => $attempt->id,
                            'question_id' => $questionId,
                        ],
                        [
                            'answer_id' => $answerId,
                        ]
                    );
                }
            }
        }

        // Selesaikan kuis
        $attempt->finish();

        return redirect()->route('quiz.result', [$classroom, $post, $attempt])
            ->with('success', 'Kuis berhasil diselesaikan!');
    }

    /**
     * Auto-submit saat waktu habis atau offline
     */
    public function autoSubmit(QuizAttempt $attempt)
    {
        if (! $attempt->isFinished()) {
            $attempt->finish();
        }

        return response()->json([
            'success' => true,
            'redirect' => route('quiz.result', [
                $attempt->quiz->post->classroom,
                $attempt->quiz->post,
                $attempt,
            ]),
        ]);
    }

    /**
     * Halaman hasil kuis
     */
    public function result(Classroom $classroom, Post $post, QuizAttempt $attempt)
    {
        $user = Auth::user();

        // Validasi
        if ($attempt->user_id != $user->id) {
            abort(403);
        }

        // Pastikan sudah selesai
        if (! $attempt->isFinished()) {
            return redirect()->route('quiz.take', [$classroom, $post, $attempt]);
        }

        $quiz = $post->quiz;
        $quiz->load(['questions.answers']);
        $attempt->load(['answers.answer']);

        // Hitung skor 1-100
        $scorePercentage = $attempt->total_points > 0
            ? round(($attempt->score / $attempt->total_points) * 100)
            : 0;

        return view('quiz.result', [
            'classroom' => $classroom,
            'post' => $post,
            'quiz' => $quiz,
            'attempt' => $attempt,
            'scorePercentage' => $scorePercentage,
        ]);
    }
}
