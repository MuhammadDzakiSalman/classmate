<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use OpenApi\Attributes as OA;

class LoginController extends Controller
{
    #[OA\Get(
        path: "/login",
        tags: ["Authentication"],
        summary: "Form Login",
        description: "Menampilkan halaman form login",
        responses: [
            new OA\Response(response: 200, description: "Halaman login")
        ]
    )]
    public function showLoginForm()
    {
        return view('auth.login');
    }

    #[OA\Post(
        path: "/login",
        tags: ["Authentication"],
        summary: "Login",
        description: "Autentikasi user dengan email dan password",
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ["email", "password"],
                properties: [
                    new OA\Property(property: "email", type: "string", format: "email", example: "user@example.com"),
                    new OA\Property(property: "password", type: "string", format: "password"),
                    new OA\Property(property: "remember", type: "boolean", example: true)
                ]
            )
        ),
        responses: [
            new OA\Response(response: 302, description: "Redirect ke home"),
            new OA\Response(response: 422, description: "Validation error")
        ]
    )]
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $user = User::where('email', $credentials['email'])->first();

        if (!$user) {
            throw ValidationException::withMessages([
                'email' => ['Email tidak terdaftar.'],
            ]);
        }

        if ($user->isGoogleUser() && !$user->password) {
            throw ValidationException::withMessages([
                'email' => ['Akun ini terdaftar melalui Google. Silakan login menggunakan Google.'],
            ]);
        }

        if (!$user->isVerified()) {
            return redirect()->route('auth.confirmation')
                ->with('email', $user->email)
                ->with('warning', 'Email belum diverifikasi. Silakan cek email Anda.');
        }

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->route('home');
        }

        throw ValidationException::withMessages([
            'password' => ['Password salah.'],
        ]);
    }

    #[OA\Post(
        path: "/logout",
        tags: ["Authentication"],
        summary: "Logout",
        description: "Logout user dan invalidate session",
        responses: [
            new OA\Response(response: 302, description: "Redirect ke login")
        ]
    )]
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
