@extends('layouts.auth-layout')

@section('title', 'Daftar')
@section('content')
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <div class="login-logo">
                    <i class="bi bi-person-workspace"></i>
                </div>
                <h1>Buat Akun Baru</h1>
                <p>Daftar untuk mulai menggunakan Classmate</p>
            </div>

            @if (session('error'))
                <div class="alert alert-danger mb-3"
                    style="background: #fee2e2; color: #991b1b; padding: 1rem; border-radius: 10px; border-left: 4px solid #ef4444;">
                    <i class="bi bi-x-circle me-2"></i>{{ session('error') }}
                </div>
            @endif

            <form action="{{ route('register') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label class="form-label">Nama Pengguna</label>
                    <div class="input-group-custom">
                        <input type="text" name="name" class="form-control ps-5 @error('name') is-invalid @enderror"
                            placeholder="Masukkan nama pengguna" value="{{ old('name') }}" required>
                        <i class="bi bi-person"></i>
                    </div>
                    @error('name')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Daftar Sebagai</label>
                    <div class="input-group-custom">
                        <select name="role" class="form-control ps-5 @error('role') is-invalid @enderror" required>
                            <option value="student" {{ old('role') == 'student' ? 'selected' : '' }}>Siswa</option>
                            <option value="teacher" {{ old('role') == 'teacher' ? 'selected' : '' }}>Guru</option>
                        </select>
                        <i class="bi bi-person-badge"></i>
                    </div>
                    @error('role')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Telepon <span class="text-muted">(Opsional)</span></label>
                    <div class="input-group-custom">
                        <input type="tel" name="phone" class="form-control ps-5 @error('phone') is-invalid @enderror"
                            placeholder="08xxxxxxxxxx" value="{{ old('phone') }}">
                        <i class="bi bi-phone"></i>
                    </div>
                    @error('phone')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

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
                            placeholder="Ulangi password" required>
                        <i class="bi bi-lock-fill"></i>
                        <button type="button" class="password-toggle"
                            onclick="togglePassword('confirmPassword', 'toggleIcon2')">
                            <i class="bi bi-eye" id="toggleIcon2"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary-soft w-100">
                    <i class="bi bi-person-plus"></i>
                    Daftar
                </button>
            </form>

            <div class="divider">
                <span>atau daftar dengan</span>
            </div>

            <div class="social-login">
                <a href="{{ route('auth.google') }}" class="btn btn-primary-outline w-100">
                    <i class="bi bi-google"></i>
                    Daftar dengan Google
                </a>
            </div>

            <div class="register-link">
                Sudah punya akun? <a href="{{ route('login') }}">Masuk sekarang</a>
            </div>
        </div>
    </div>

@endsection
