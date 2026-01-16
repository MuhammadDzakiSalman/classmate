@extends('layouts.auth-layout')
@section('title', 'Lupa Password')
@section('content')
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <div class="login-logo">
                    <i class="bi bi-key"></i>
                </div>
                <h1>Lupa Password?</h1>
                <p>Masukkan email Anda untuk menerima link reset password</p>
            </div>

            @if (session('success'))
                <div class="alert alert-success mb-3"
                    style="background: #d1fae5; color: #065f46; padding: 1rem; border-radius: 10px; border-left: 4px solid #10b981;">
                    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger mb-3"
                    style="background: #fee2e2; color: #991b1b; padding: 1rem; border-radius: 10px; border-left: 4px solid #ef4444;">
                    <i class="bi bi-x-circle me-2"></i>{{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('password.email') }}" method="POST" id="forgotForm">
                @csrf
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <div class="input-group-custom">
                        <input type="email" name="email" class="form-control ps-5 @error('email') is-invalid @enderror"
                            placeholder="nama@email.com" value="{{ old('email') }}" required>
                        <i class="bi bi-envelope"></i>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary-soft w-100 mb-3" id="submitBtn">
                    <i class="bi bi-send me-1"></i>
                    <span id="btnText">Kirim Link Reset</span>
                </button>

                <div class="text-center">
                    <a href="{{ route('login') }}" class="text-decoration-none" style="color: var(--accent-color);">
                        <i class="bi bi-arrow-left me-1"></i> Kembali ke halaman login
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const submitBtn = document.getElementById('submitBtn');
            const btnText = document.getElementById('btnText');
            const forgotForm = document.getElementById('forgotForm');
            const COOLDOWN_KEY = 'forgot_password_cooldown';
            const COOLDOWN_DURATION = 5 * 60 * 1000; // 5 minutes in milliseconds

            function updateButtonState() {
                const cooldownEnd = localStorage.getItem(COOLDOWN_KEY);

                if (cooldownEnd && Date.now() < parseInt(cooldownEnd)) {
                    const remainingMs = parseInt(cooldownEnd) - Date.now();
                    const remainingSeconds = Math.ceil(remainingMs / 1000);
                    const minutes = Math.floor(remainingSeconds / 60);
                    const seconds = remainingSeconds % 60;

                    submitBtn.disabled = true;
                    submitBtn.classList.add('btn-secondary');
                    submitBtn.classList.remove('btn-primary-soft');
                    btnText.textContent = `Tunggu ${minutes}:${seconds.toString().padStart(2, '0')}`;

                    setTimeout(updateButtonState, 1000);
                } else {
                    localStorage.removeItem(COOLDOWN_KEY);
                    submitBtn.disabled = false;
                    submitBtn.classList.remove('btn-secondary');
                    submitBtn.classList.add('btn-primary-soft');
                    btnText.textContent = 'Kirim Link Reset';
                }
            }

            forgotForm.addEventListener('submit', function(e) {
                const cooldownEnd = localStorage.getItem(COOLDOWN_KEY);
                if (cooldownEnd && Date.now() < parseInt(cooldownEnd)) {
                    e.preventDefault();
                    return false;
                }

                // Set cooldown
                localStorage.setItem(COOLDOWN_KEY, Date.now() + COOLDOWN_DURATION);
            });

            // Check on page load
            @if (session('success'))
                // If just sent, start countdown
                localStorage.setItem(COOLDOWN_KEY, Date.now() + COOLDOWN_DURATION);
            @endif

            updateButtonState();
        });
    </script>
@endsection
