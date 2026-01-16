@extends('layouts.auth-layout')
@section('title', 'Login')
@section('content')
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <div class="login-logo">
                    <i class="bi bi-person-workspace"></i>
                </div>
                <h1>Selamat Datang!</h1>
                <p>Masuk ke akun Classmate Anda</p>
            </div>

            @if (session('success'))
                <div class="alert alert-success mb-3"
                    style="background: #d1fae5; color: #065f46; padding: 1rem; border-radius: 10px; border-left: 4px solid #10b981;">
                    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger mb-3"
                    style="background: #fee2e2; color: #991b1b; padding: 1rem; border-radius: 10px; border-left: 4px solid #ef4444;">
                    <i class="bi bi-x-circle me-2"></i>{{ session('error') }}
                </div>
            @endif

            @if (session('info'))
                <div class="alert alert-info mb-3"
                    style="background: #dbeafe; color: #1e40af; padding: 1rem; border-radius: 10px; border-left: 4px solid #3b82f6;">
                    <i class="bi bi-info-circle me-2"></i>{{ session('info') }}
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <div class="input-group-custom">
                        <input type="email" name="email" class="form-control ps-5 @error('email') is-invalid @enderror"
                            placeholder="nama@email.com" value="{{ old('email') }}" required>
                        <i class="bi bi-envelope"></i>
                    </div>
                    @error('email')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Password</label>
                    <div class="input-group-custom">
                        <input type="password" name="password"
                            class="form-control ps-5 @error('password') is-invalid @enderror" id="password"
                            placeholder="Masukkan password" required>
                        <i class="bi bi-lock"></i>
                        <button type="button" class="password-toggle" onclick="togglePassword()">
                            <i class="bi bi-eye" id="toggleIcon"></i>
                        </button>
                    </div>
                    @error('password')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-options">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="remember" name="remember">
                        <label class="form-check-label" for="remember">Ingat saya</label>
                    </div>
                    <a href="{{ route('password.forgot') }}" class="forgot-password">Lupa password?</a>
                </div>

                <button type="submit" class="btn btn-primary-soft w-100">
                    <i class="bi bi-box-arrow-in-right"></i>
                    Masuk
                </button>
            </form>

            <div class="divider">
                <span>atau masuk dengan</span>
            </div>

            <div class="social-login">
                <a href="{{ route('auth.google') }}" class="btn btn-primary-outline w-100">
                    <i class="bi bi-google"></i>
                    Masuk dengan Google
                </a>
            </div>

            <div class="register-link">
                Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const password = document.getElementById('password');
            const toggleIcon = document.getElementById('toggleIcon');

            if (password.type === 'password') {
                password.type = 'text';
                toggleIcon.classList.remove('bi-eye');
                toggleIcon.classList.add('bi-eye-slash');
            } else {
                password.type = 'password';
                toggleIcon.classList.remove('bi-eye-slash');
                toggleIcon.classList.add('bi-eye');
            }
        }
    </script>
@endsection
