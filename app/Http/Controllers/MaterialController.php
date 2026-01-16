<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use App\Models\Material;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class MaterialController extends Controller
{
    /**
     * Tampilkan form buat materi
     */
    public function create(Classroom $classroom)
    {
        // Pastikan user adalah guru kelas ini
        $this->authorizeTeacher($classroom);

        return view('classroom.create-material', [
            'classroom' => $classroom,
        ]);
    }

    /**
     * Simpan materi baru
     */
    public function store(Request $request, Classroom $classroom)
    {
        // Pastikan user adalah guru kelas ini
        $this->authorizeTeacher($classroom);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'file' => ['nullable', 'file', 'max:10240'], // Max 10MB, optional
        ]);

        // Buat post
        $post = Post::create([
            'classroom_id' => $classroom->id,
            'user_id' => Auth::id(),
            'type' => 'material',
            'title' => $validated['title'],
            'description' => $validated['description'],
            'published_at' => now(),
        ]);

        // Upload file jika ada
        $materialData = ['post_id' => $post->id];

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $path = $file->store('materials/' . $classroom->id, 'public');

            $materialData['file_path'] = $path;
            $materialData['file_name'] = $file->getClientOriginalName();
            $materialData['file_type'] = $file->getClientMimeType();
        }

        // Buat material
        Material::create($materialData);

        return redirect()->route('classroom.show', $classroom)
            ->with('success', 'Materi berhasil diposting!');
    }

    /**
     * Cek apakah user adalah guru kelas
     */
    private function authorizeTeacher(Classroom $classroom)
    {
        $user = Auth::user();
        $member = $classroom->members()->where('user_id', $user->id)->first();

        if (!$member || $member->pivot->role !== 'teacher') {
            abort(403, 'Anda tidak memiliki akses untuk membuat materi di kelas ini.');
        }
    }
}
