<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use App\Models\LeaderboardScore;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use OpenApi\Attributes as OA;

class ClassroomController extends Controller
{
    #[OA\Post(
        path: "/classroom",
        tags: ["Classroom"],
        summary: "Buat kelas baru",
        description: "Membuat kelas baru. Hanya untuk user dengan role teacher.",
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["name"],
                properties: [
                    new OA\Property(property: "name", type: "string", maxLength: 255, example: "Matematika Kelas 10"),
                    new OA\Property(property: "description", type: "string", maxLength: 1000, example: "Kelas untuk materi matematika dasar")
                ]
            )
        ),
        responses: [
            new OA\Response(response: 302, description: "Redirect ke halaman kelas"),
            new OA\Response(response: 422, description: "Validation error")
        ]
    )]
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);

        $classroom = Classroom::create([
            'teacher_id' => Auth::id(),
            'name' => $validated['name'],
            'description' => $validated['description'],
        ]);

        $classroom->members()->attach(Auth::id(), [
            'role' => 'teacher',
            'joined_at' => now(),
        ]);

        return redirect()->route('classroom.show', $classroom)
            ->with('success', 'Kelas berhasil dibuat!');
    }

    #[OA\Get(
        path: "/classroom/{classroom}",
        tags: ["Classroom"],
        summary: "Lihat detail kelas",
        description: "Menampilkan halaman detail kelas beserta posts, members, dan leaderboard",
        parameters: [
            new OA\Parameter(name: "classroom", in: "path", required: true, description: "ID Kelas", schema: new OA\Schema(type: "integer")),
            new OA\Parameter(name: "search", in: "query", description: "Cari post", schema: new OA\Schema(type: "string")),
            new OA\Parameter(name: "search_member", in: "query", description: "Cari member", schema: new OA\Schema(type: "string")),
            new OA\Parameter(name: "tab", in: "query", description: "Tab aktif", schema: new OA\Schema(type: "string", enum: ["postingan", "anggota"]))
        ],
        responses: [
            new OA\Response(response: 200, description: "Halaman kelas"),
            new OA\Response(response: 403, description: "Tidak memiliki akses")
        ]
    )]
    public function show(Request $request, Classroom $classroom)
    {
        $user = Auth::user();
        $isMember = $classroom->members()->where('user_id', $user->id)->exists();

        if (! $isMember) {
            abort(403, 'Anda tidak memiliki akses ke kelas ini.');
        }

        $search = $request->get('search');
        $searchMember = $request->get('search_member');
        $tab = $request->get('tab', 'postingan');

        $classroom->load(['teacher']);

        $postsQuery = $classroom->posts()
            ->orderByDesc('published_at')
            ->with('user');

        if ($search) {
            $postsQuery->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    });
            });
        }

        $posts = $postsQuery->get();

        $membersQuery = $classroom->members();

        if ($searchMember) {
            $membersQuery->where('name', 'like', "%{$searchMember}%");
        }

        $members = $membersQuery->get();

        $leaderboard = LeaderboardScore::getLeaderboard($classroom->id, 5);

        $userRole = $classroom->members()
            ->where('user_id', $user->id)
            ->first()
            ->pivot
            ->role;

        return view('classroom.show', [
            'classroom' => $classroom,
            'posts' => $posts,
            'members' => $members,
            'leaderboard' => $leaderboard,
            'userRole' => $userRole,
            'isTeacher' => $userRole === 'teacher',
            'search' => $search,
            'searchMember' => $searchMember,
            'tab' => $tab,
        ]);
    }

    #[OA\Post(
        path: "/classroom/join",
        tags: ["Classroom"],
        summary: "Gabung ke kelas",
        description: "Bergabung ke kelas menggunakan kode kelas 6 karakter",
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["code"],
                properties: [
                    new OA\Property(property: "code", type: "string", minLength: 6, maxLength: 6, example: "ABC123")
                ]
            )
        ),
        responses: [
            new OA\Response(response: 302, description: "Redirect ke halaman kelas"),
            new OA\Response(response: 422, description: "Kode tidak valid")
        ]
    )]
    public function join(Request $request)
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'size:6'],
        ]);

        $classroom = Classroom::where('code', strtoupper($validated['code']))->first();

        if (! $classroom) {
            return back()->withErrors(['code' => 'Kode kelas tidak ditemukan.']);
        }

        $user = Auth::user();

        if ($classroom->members()->where('user_id', $user->id)->exists()) {
            return redirect()->route('classroom.show', $classroom)
                ->with('info', 'Anda sudah menjadi anggota kelas ini.');
        }

        $classroom->members()->attach($user->id, [
            'role' => 'student',
            'joined_at' => now(),
        ]);

        LeaderboardScore::create([
            'classroom_id' => $classroom->id,
            'user_id' => $user->id,
            'total_points' => 0,
        ]);

        return redirect()->route('classroom.show', $classroom)
            ->with('success', 'Berhasil bergabung ke kelas '.$classroom->name.'!');
    }

    public static function getUserClassrooms()
    {
        if (! Auth::check()) {
            return collect();
        }

        return Auth::user()->classrooms()
            ->where('is_archived', false)
            ->orderByDesc('classroom_members.created_at')
            ->get();
    }

    #[OA\Post(
        path: "/classroom/{classroom}/archive",
        tags: ["Classroom"],
        summary: "Arsipkan kelas",
        description: "Mengarsipkan kelas (hanya untuk guru)",
        parameters: [
            new OA\Parameter(name: "classroom", in: "path", required: true, schema: new OA\Schema(type: "integer"))
        ],
        responses: [
            new OA\Response(response: 302, description: "Redirect ke home"),
            new OA\Response(response: 403, description: "Hanya guru yang dapat mengarsipkan")
        ]
    )]
    public function archive(Classroom $classroom)
    {
        $user = Auth::user();

        if ($classroom->teacher_id != $user->id) {
            abort(403, 'Hanya guru yang dapat mengarsipkan kelas.');
        }

        $classroom->is_archived = true;
        $classroom->save();

        return redirect()->route('home')
            ->with('success', 'Kelas "'.$classroom->name.'" berhasil diarsipkan.');
    }

    #[OA\Post(
        path: "/classroom/{classroom}/unarchive",
        tags: ["Classroom"],
        summary: "Batalkan arsip kelas",
        description: "Mengaktifkan kembali kelas yang diarsipkan (hanya untuk guru)",
        parameters: [
            new OA\Parameter(name: "classroom", in: "path", required: true, schema: new OA\Schema(type: "integer"))
        ],
        responses: [
            new OA\Response(response: 302, description: "Redirect ke classroom"),
            new OA\Response(response: 403, description: "Hanya guru yang dapat membatalkan arsip")
        ]
    )]
    public function unarchive(Classroom $classroom)
    {
        $user = Auth::user();

        if ($classroom->teacher_id != $user->id) {
            abort(403, 'Hanya guru yang dapat membatalkan arsip kelas.');
        }

        $classroom->is_archived = false;
        $classroom->save();

        return redirect()->route('classroom.show', $classroom)
            ->with('success', 'Kelas "'.$classroom->name.'" berhasil diaktifkan kembali.');
    }

    public static function getArchivedClassrooms()
    {
        if (! Auth::check()) {
            return collect();
        }

        return Auth::user()->classrooms()
            ->where('is_archived', true)
            ->orderByDesc('classroom_members.created_at')
            ->get();
    }

    #[OA\Get(
        path: "/archive",
        tags: ["Classroom"],
        summary: "Kelas yang diarsipkan",
        description: "Menampilkan daftar kelas yang diarsipkan",
        responses: [
            new OA\Response(response: 200, description: "Halaman kelas arsip")
        ]
    )]
    public function archived()
    {
        $archivedClassrooms = self::getArchivedClassrooms();

        return view('classroom.archived', [
            'classrooms' => $archivedClassrooms,
        ]);
    }
}
