@extends('layouts.auth-layout')

@section('title', 'Pilih Role')
@section('content')
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <div class="login-logo">
                    <i class="bi bi-person-check"></i>
                </div>
                <h1>Satu Langkah Lagi!</h1>
                <p>Pilih role Anda untuk melanjutkan</p>
            </div>

            <div class="text-center mb-4">
                <img src="{{ $googleUser['avatar'] }}" alt="Avatar" class="rounded-circle mb-3"
                    style="width: 80px; height: 80px; object-fit: cover;">
                <h5 class="fw-bold mb-1">{{ $googleUser['name'] }}</h5>
                <p class="text-muted small mb-0">{{ $googleUser['email'] }}</p>
            </div>

            <form action="{{ route('auth.store-role') }}" method="POST">
                @csrf

                <div class="d-grid gap-3 mb-4">
                    <label class="role-option">
                        <input type="radio" name="role" value="student" checked>
                        <div class="role-card">
                            <div class="role-icon" style="background: linear-gradient(135deg, #10b981, #34d399);">
                                <i class="bi bi-mortarboard"></i>
                            </div>
                            <div class="role-info">
                                <h6 class="mb-1">Siswa</h6>
                                <small class="text-muted">Bergabung ke kelas dan kerjakan kuis</small>
                            </div>
                            <i class="bi bi-check-circle-fill role-check"></i>
                        </div>
                    </label>

                    <label class="role-option">
                        <input type="radio" name="role" value="teacher">
                        <div class="role-card">
                            <div class="role-icon" style="background: linear-gradient(135deg, #6366f1, #8b5cf6);">
                                <i class="bi bi-person-workspace"></i>
                            </div>
                            <div class="role-info">
                                <h6 class="mb-1">Guru</h6>
                                <small class="text-muted">Buat kelas dan kelola kuis</small>
                            </div>
                            <i class="bi bi-check-circle-fill role-check"></i>
                        </div>
                    </label>
                </div>

                @error('role')
                    <div class="text-danger small mb-3">{{ $message }}</div>
                @enderror

                <button type="submit" class="btn btn-primary-soft w-100">
                    <i class="bi bi-arrow-right me-1"></i>
                    Lanjutkan
                </button>
            </form>

            <div class="text-center mt-4">
                <a href="{{ route('login') }}" class="text-muted small">
                    <i class="bi bi-arrow-left me-1"></i>Kembali ke halaman login
                </a>
            </div>
        </div>
    </div>

    <style>
        .role-option {
            cursor: pointer;
            margin: 0;
        }

        .role-option input[type="radio"] {
            display: none;
        }

        .role-card {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 1.25rem;
            background: #f8fafc;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            transition: all 0.2s ease;
        }

        .role-option:hover .role-card {
            border-color: #6366f1;
            background: #f0f4ff;
        }

        .role-option input:checked+.role-card {
            border-color: #6366f1;
            background: linear-gradient(135deg, rgba(99, 102, 241, 0.1), rgba(139, 92, 246, 0.1));
        }

        .role-option input:checked+.role-card .role-check {
            display: block;
            color: #6366f1;
        }

        .role-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            flex-shrink: 0;
        }

        .role-info {
            flex: 1;
        }

        .role-info h6 {
            font-weight: 600;
            color: #1e293b;
        }

        .role-check {
            display: none;
            font-size: 1.5rem;
        }
    </style>
@endsection
