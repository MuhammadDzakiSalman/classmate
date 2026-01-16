<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use App\Models\Post;
use App\Models\QuizAttempt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PostController extends Controller
{
    /**
     * Menampilkan semua postingan dari kelas yang diikuti/dimiliki user
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $search = $request->get('search');
        $tab = $request->get('tab', 'material');

        // Ambil semua classroom IDs yang user ikuti/miliki
        $classroomIds = $user->classrooms()
            ->where('is_archived', false)
            ->pluck('classrooms.id');

        // Base query untuk materials
        $materialsQuery = Post::whereIn('classroom_id', $classroomIds)
            ->where('type', 'material')
            ->with(['user', 'classroom', 'material'])
            ->orderByDesc('published_at');

        // Base query untuk quizzes
        $quizzesQuery = Post::whereIn('classroom_id', $classroomIds)
            ->where('type', 'quiz')
            ->with(['user', 'classroom', 'quiz'])
            ->orderByDesc('published_at');

        // Apply search filter jika ada
        if ($search) {
            $materialsQuery->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    });
            });

            $quizzesQuery->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    });
            });
        }

        // Paginate
        $materials = $materialsQuery->paginate(10, ['*'], 'material_page');
        $quizzes = $quizzesQuery->paginate(10, ['*'], 'quiz_page');

        return view('post.index', [
            'materials' => $materials,
            'quizzes' => $quizzes,
            'search' => $search,
            'tab' => $tab,
        ]);
    }

    /**
     * Menampilkan detail post (materi atau kuis)
     */
    public function show(Classroom $classroom, Post $post)
    {
        // Pastikan post milik classroom ini
        if ($post->classroom_id != $classroom->id) {
            abort(404);
        }

        // Pastikan user adalah member kelas
        $user = Auth::user();
        $member = $classroom->members()->where('user_id', $user->id)->first();

        if (! $member) {
            abort(403, 'Anda tidak memiliki akses ke kelas ini.');
        }

        $isTeacher = $member->pivot->role === 'teacher';

        // Load relasi
        $post->load(['user', 'material', 'quiz.questions']);

        $data = [
            'classroom' => $classroom,
            'post' => $post,
            'isTeacher' => $isTeacher,
        ];

        // Jika post adalah kuis, ambil data tambahan
        if ($post->isQuiz() && $post->quiz) {
            // Ambil attempt terakhir user (jika ada)
            $latestAttempt = QuizAttempt::where('quiz_id', $post->quiz->id)
                ->where('user_id', $user->id)
                ->orderByDesc('created_at')
                ->first();

            $data['quiz'] = $post->quiz;
            $data['questionsCount'] = $post->quiz->questions->count();
            $data['latestAttempt'] = $latestAttempt;
            $data['hasAttempted'] = $latestAttempt !== null;
            $data['canRetake'] = true; // Bisa diatur logika retake

            // Jika guru, ambil daftar skor semua siswa
            if ($isTeacher) {
                // Ambil semua siswa di kelas
                $students = $classroom->members()
                    ->wherePivot('role', 'student')
                    ->with(['quizAttempts' => function ($q) use ($post) {
                        $q->where('quiz_id', $post->quiz->id)
                            ->whereNotNull('finished_at')
                            ->orderByDesc('finished_at');
                    }])
                    ->get();

                // Format data skor siswa
                $studentScores = $students->map(function ($student) {
                    $attempt = $student->quizAttempts->first();

                    return [
                        'user' => $student,
                        'score' => $attempt ? $attempt->score : 0,
                        'total_points' => $attempt ? $attempt->total_points : 0,
                        'has_attempted' => $attempt !== null,
                        'finished_at' => $attempt ? $attempt->finished_at : null,
                    ];
                })->sortByDesc('score')->values();

                $data['studentScores'] = $studentScores;
            }
        }

        // Jika post adalah materi
        if ($post->isMaterial() && $post->material) {
            $data['material'] = $post->material;
        }

        return view('post.detail', $data);
    }
}
