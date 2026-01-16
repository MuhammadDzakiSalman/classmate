<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    /**
     * Redirect ke Google OAuth
     */
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Handle callback dari Google
     */
    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Exception $e) {
            return redirect()->route('login')
                ->with('error', 'Gagal login dengan Google. Silakan coba lagi.');
        }

        // Cari user berdasarkan google_id atau email
        $user = User::where('google_id', $googleUser->getId())
            ->orWhere('email', $googleUser->getEmail())
            ->first();

        if ($user) {
            // Update google_id jika belum ada
            if (! $user->google_id) {
                $user->google_id = $googleUser->getId();
                $user->save();
            }

            // Verifikasi otomatis jika belum
            if (! $user->isVerified()) {
                $user->email_verified_at = now();
                $user->save();
            }

            // Login
            Auth::login($user, true);
            return redirect()->route('home');
        } else {
            // Simpan data Google ke session untuk pembuatan akun setelah pilih role
            session([
                'google_user' => [
                    'name' => $googleUser->getName(),
                    'email' => $googleUser->getEmail(),
                    'google_id' => $googleUser->getId(),
                    'avatar' => $googleUser->getAvatar(),
                ]
            ]);

            // Redirect ke halaman pilih role
            return redirect()->route('auth.select-role');
        }
    }

    /**
     * Tampilkan halaman pilih role
     */
    public function showSelectRole()
    {
        // Pastikan ada data Google di session
        if (!session('google_user')) {
            return redirect()->route('login')
                ->with('error', 'Silakan login dengan Google terlebih dahulu.');
        }

        return view('auth.select-role', [
            'googleUser' => session('google_user'),
        ]);
    }

    /**
     * Proses pilihan role dan buat akun
     */
    public function storeRole(Request $request)
    {
        $validated = $request->validate([
            'role' => ['required', 'in:teacher,student'],
        ]);

        $googleUser = session('google_user');

        if (!$googleUser) {
            return redirect()->route('login')
                ->with('error', 'Sesi telah berakhir. Silakan login ulang dengan Google.');
        }

        // Buat user baru dengan role yang dipilih
        $user = User::create([
            'name' => $googleUser['name'],
            'email' => $googleUser['email'],
            'google_id' => $googleUser['google_id'],
            'avatar' => $googleUser['avatar'],
            'email_verified_at' => now(),
            'role' => $validated['role'],
        ]);

        // Hapus data session
        session()->forget('google_user');

        // Login
        Auth::login($user, true);

        return redirect()->route('home')
            ->with('success', 'Selamat datang di Classmate!');
    }
}

