@extends('layouts.auth-layout')
@section('title', 'Reset Password')
@section('content')
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <div class="login-logo">
                    <i class="bi bi-shield-lock"></i>
                </div>
                <h1>Reset Password</h1>
                <p>Buat password baru untuk akun Anda</p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger mb-3"
                    style="background: #fee2e2; color: #991b1b; padding: 1rem; border-radius: 10px; border-left: 4px solid #ef4444;">
                    <i class="bi bi-x-circle me-2"></i>{{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('password.update') }}" method="POST">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">
                <input type="hidden" name="email" value="{{ $email }}">

                <div class="form-group">
                    <label class="form-label">Password Baru</label>
                    <div class="input-group-custom">
                        <input type="password" name="password"
                            class="form-control ps-5 @error('password') is-invalid @enderror" id="password"
                            placeholder="Masukkan password baru" required>
                        <i class="bi bi-lock"></i>
                        <button type="button" class="password-toggle" onclick="togglePassword('password', 'toggleIcon1')">
                            <i class="bi bi-eye" id="toggleIcon1"></i>
                        </button>
                    </div>
                    @error('password')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Konfirmasi Password</label>
                    <div class="input-group-custom">
                        <input type="password" name="password_confirmation" class="form-control ps-5" id="confirmPassword"
                            placeholder="Ulangi password baru" required>
                        <i class="bi bi-lock-fill"></i>
                        <button type="button" class="password-toggle"
                            onclick="togglePassword('confirmPassword', 'toggleIcon2')">
                            <i class="bi bi-eye" id="toggleIcon2"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary-soft w-100 mb-3">
                    <i class="bi bi-check-lg me-1"></i>
                    Simpan Password
                </button>

                <div class="text-center">
                    <a href="{{ route('login') }}" class="text-decoration-none" style="color: var(--accent-color);">
                        <i class="bi bi-arrow-left me-1"></i> Kembali ke halaman login
                    </a>
                </div>
            </form>
        </div>
    </div>

@endsection
