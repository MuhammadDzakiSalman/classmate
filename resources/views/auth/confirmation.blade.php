@extends('layouts.auth-layout')

@section('title', 'Konfirmasi Email')
@section('content')
    <div class="login-container">
        <div class="login-card" style="max-width: 500px;">
            <div class="login-header">
                <div class="login-logo" style="font-size: 3rem;">
                    ✉️
                </div>
                <h1>Cek Email Anda</h1>
                <p>Kami telah mengirim link verifikasi</p>
            </div>

            @if (session('warning'))
                <div class="alert alert-warning mb-4"
                    style="background: #fef3c7; color: #92400e; padding: 1rem; border-radius: 10px; border-left: 4px solid #f59e0b;">
                    <i class="bi bi-exclamation-triangle me-2"></i>{{ session('warning') }}
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger mb-4"
                    style="background: #fee2e2; color: #991b1b; padding: 1rem; border-radius: 10px; border-left: 4px solid #ef4444;">
                    <i class="bi bi-x-circle me-2"></i>{{ session('error') }}
                </div>
            @endif

            @if (session('success'))
                <div class="alert alert-success mb-4"
                    style="background: #d1fae5; color: #065f46; padding: 1rem; border-radius: 10px; border-left: 4px solid #10b981;">
                    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                </div>
            @endif

            <div class="confirmation-info"
                style="background: #f3f4f6; padding: 1.5rem; border-radius: 12px; margin-bottom: 1.5rem;">
                <p style="margin: 0; color: #4b5563; text-align: center;">
                    Kami telah mengirim email verifikasi ke:<br>
                    <strong style="color: #1f2937; font-size: 1.1rem;">{{ $email }}</strong>
                </p>
            </div>

            <div
                style="background: #fef3c7; padding: 1rem; border-radius: 10px; margin-bottom: 1.5rem; border-left: 4px solid #f59e0b;">
                <p style="margin: 0; color: #92400e; font-size: 0.9rem;">
                    <i class="bi bi-clock me-2"></i>
                    <strong>Link akan kadaluarsa dalam 10 menit.</strong><br>
                    Periksa folder spam jika email tidak ditemukan.
                </p>
            </div>

            <div class="divider">
                <span>belum menerima email?</span>
            </div>

            <form action="{{ route('auth.resend') }}" method="POST" id="resendForm">
                @csrf
                <input type="hidden" name="email" value="{{ $email }}">
                <button type="submit" class="btn btn-primary-outline w-100" id="resendBtn">
                    <i class="bi bi-arrow-repeat me-2"></i>
                    <span id="btnText">Kirim Ulang Email</span>
                </button>
            </form>

            <div class="register-link mt-4">
                <a href="{{ route('login') }}"><i class="bi bi-arrow-left me-1"></i> Kembali ke halaman login</a>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const resendBtn = document.getElementById('resendBtn');
            const btnText = document.getElementById('btnText');
            const resendForm = document.getElementById('resendForm');
            const COOLDOWN_KEY = 'resend_email_cooldown';
            const COOLDOWN_DURATION = 5 * 60 * 1000; // 5 minutes in milliseconds

            function updateButtonState() {
                const cooldownEnd = localStorage.getItem(COOLDOWN_KEY);

                if (cooldownEnd && Date.now() < parseInt(cooldownEnd)) {
                    const remainingMs = parseInt(cooldownEnd) - Date.now();
                    const remainingSeconds = Math.ceil(remainingMs / 1000);
                    const minutes = Math.floor(remainingSeconds / 60);
                    const seconds = remainingSeconds % 60;

                    resendBtn.disabled = true;
                    resendBtn.classList.add('btn-secondary');
                    resendBtn.classList.remove('btn-primary-outline');
                    btnText.textContent = `Tunggu ${minutes}:${seconds.toString().padStart(2, '0')}`;

                    setTimeout(updateButtonState, 1000);
                } else {
                    localStorage.removeItem(COOLDOWN_KEY);
                    resendBtn.disabled = false;
                    resendBtn.classList.remove('btn-secondary');
                    resendBtn.classList.add('btn-primary-outline');
                    btnText.textContent = 'Kirim Ulang Email';
                }
            }

            resendForm.addEventListener('submit', function(e) {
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
