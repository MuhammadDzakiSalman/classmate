<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\VerificationEmail;
use App\Models\EmailVerificationToken;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    /**
     * Tampilkan halaman registrasi
     */
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    /**
     * Handle registrasi
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'role' => ['required', 'in:teacher,student'],
        ]);

        // Buat user baru (belum terverifikasi)
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
        ]);

        // Generate token verifikasi (expired 10 menit)
        $token = EmailVerificationToken::generateFor($user);

        // Kirim email verifikasi
        Mail::to($user->email)->send(new VerificationEmail($user, $token));

        // Redirect ke halaman konfirmasi
        return redirect()->route('auth.confirmation')
            ->with('email', $user->email)
            ->with('success', 'Pendaftaran berhasil! Silakan cek email Anda untuk verifikasi.');
    }

    /**
     * Tampilkan halaman konfirmasi
     */
    public function showConfirmation(Request $request)
    {
        $email = $request->session()->get('email') ?? old('email');
        
        if (!$email) {
            return redirect()->route('login');
        }

        return view('auth.confirmation', [
            'email' => $email,
        ]);
    }

    /**
     * Verifikasi email dari link
     */
    public function verify(string $token)
    {
        $verificationToken = EmailVerificationToken::findValidToken($token);

        if (!$verificationToken) {
            return redirect()->route('login')
                ->with('error', 'Link verifikasi tidak valid atau sudah kadaluarsa. Silakan minta link baru.');
        }

        $user = $verificationToken->user;
        
        // Verifikasi email
        $user->email_verified_at = now();
        $user->save();

        // Hapus token
        $verificationToken->delete();

        // Login user
        Auth::login($user);

        return redirect()->route('home')
            ->with('success', 'Email berhasil diverifikasi! Selamat datang di Classmate.');
    }

    /**
     * Kirim ulang email verifikasi
     */
    public function resendVerification(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email', 'exists:users,email'],
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->with('error', 'Email tidak terdaftar.');
        }

        if ($user->isVerified()) {
            return redirect()->route('login')
                ->with('info', 'Email sudah terverifikasi. Silakan login.');
        }

        // Generate token baru
        $token = EmailVerificationToken::generateFor($user);

        // Kirim email
        Mail::to($user->email)->send(new VerificationEmail($user, $token));

        return back()
            ->with('email', $user->email)
            ->with('success', 'Email verifikasi berhasil dikirim ulang.');
    }
}
