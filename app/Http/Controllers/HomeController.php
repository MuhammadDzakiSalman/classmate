<?php

namespace App\Http\Controllers;

use App\Models\LeaderboardScore;
use App\Models\Post;
use App\Models\QuizAttempt;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    /**
     * Tampilkan halaman home siswa
     */
    public function index()
    {
        $user = Auth::user();

        // Ambil semua kelas yang diikuti siswa (tidak diarsipkan)
        $classrooms = $user->classrooms()
            ->where('is_archived', false)
            ->withCount('members')
            ->orderByDesc('classroom_members.created_at')
            ->get();

        $classroomIds = $classrooms->pluck('id');

        // Kuis yang belum dikerjakan
        $upcomingQuizzes = Post::whereIn('classroom_id', $classroomIds)
            ->where('type', 'quiz')
            ->whereHas('quiz', function ($q) {
                $q->where(function ($q2) {
                    $q2->whereNull('deadline')
                        ->orWhere('deadline', '>', now());
                });
            })
            ->whereDoesntHave('quiz.attempts', function ($q) use ($user) {
                $q->where('user_id', $user->id)
                    ->whereNotNull('finished_at');
            })
            ->with(['classroom', 'quiz'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Materi terbaru
        $recentMaterials = Post::whereIn('classroom_id', $classroomIds)
            ->where('type', 'material')
            ->with(['classroom'])
            ->orderByDesc('published_at')
            ->take(5)
            ->get();

        // Riwayat kuis yang sudah dikerjakan
        $quizHistory = QuizAttempt::where('user_id', $user->id)
            ->whereNotNull('finished_at')
            ->with(['quiz.post.classroom'])
            ->orderByDesc('finished_at')
            ->take(5)
            ->get();

        // Leaderboard dari semua kelas
        $leaderboards = [];
        foreach ($classrooms->take(3) as $classroom) {
            $leaderboards[$classroom->id] = [
                'classroom' => $classroom,
                'scores' => LeaderboardScore::getLeaderboard($classroom->id, 5),
            ];
        }

        // Total skor siswa di semua kelas
        $totalScore = LeaderboardScore::where('user_id', $user->id)
            ->whereIn('classroom_id', $classroomIds)
            ->sum('total_points');

        return view('home.index', [
            'classrooms' => $classrooms,
            'upcomingQuizzes' => $upcomingQuizzes,
            'recentMaterials' => $recentMaterials,
            'quizHistory' => $quizHistory,
            'leaderboards' => $leaderboards,
            'totalScore' => $totalScore,
        ]);
    }
}
