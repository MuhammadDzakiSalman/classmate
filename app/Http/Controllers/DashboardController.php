<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use App\Models\Post;
use App\Models\QuizAttempt;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Tampilkan halaman dashboard guru
     */
    public function index()
    {
        $user = Auth::user();

        // Pastikan user adalah guru
        if (!$user->isTeacher()) {
            return redirect()->route('home');
        }

        // Ambil semua kelas yang dimiliki guru (tidak diarsipkan)
        $classrooms = Classroom::where('teacher_id', $user->id)
            ->where('is_archived', false)
            ->withCount('members')
            ->orderByDesc('created_at')
            ->get();

        // Hitung total statistik
        $totalClassrooms = $classrooms->count();
        $totalStudents = $classrooms->sum('members_count') - $totalClassrooms; // Kurangi guru dari member count
        
        // Ambil semua post dari kelas-kelas guru
        $classroomIds = $classrooms->pluck('id');
        
        $totalMaterials = Post::whereIn('classroom_id', $classroomIds)
            ->where('type', 'material')
            ->count();
            
        $totalQuizzes = Post::whereIn('classroom_id', $classroomIds)
            ->where('type', 'quiz')
            ->count();

        // Ambil kuis terbaru
        $recentQuizzes = Post::whereIn('classroom_id', $classroomIds)
            ->where('type', 'quiz')
            ->with(['classroom', 'quiz'])
            ->orderByDesc('published_at')
            ->take(5)
            ->get();

        // Ambil materi terbaru
        $recentMaterials = Post::whereIn('classroom_id', $classroomIds)
            ->where('type', 'material')
            ->with(['classroom'])
            ->orderByDesc('published_at')
            ->take(5)
            ->get();

        // Ambil aktivitas terbaru (attempt kuis dari siswa)
        $quizIds = Post::whereIn('classroom_id', $classroomIds)
            ->where('type', 'quiz')
            ->with('quiz')
            ->get()
            ->pluck('quiz.id')
            ->filter();

        $recentAttempts = QuizAttempt::whereIn('quiz_id', $quizIds)
            ->whereNotNull('finished_at')
            ->with(['user', 'quiz.post.classroom'])
            ->orderByDesc('finished_at')
            ->take(10)
            ->get();

        return view('dashboard.index', [
            'totalClassrooms' => $totalClassrooms,
            'totalStudents' => max(0, $totalStudents),
            'totalMaterials' => $totalMaterials,
            'totalQuizzes' => $totalQuizzes,
            'classrooms' => $classrooms,
            'recentQuizzes' => $recentQuizzes,
            'recentMaterials' => $recentMaterials,
            'recentAttempts' => $recentAttempts,
        ]);
    }
}
