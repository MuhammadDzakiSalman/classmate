<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Email - Classmate</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f0f2f5;
            line-height: 1.6;
        }

        .container {
            max-width: 720px;
            margin: 0 auto;
            padding: 20px;
        }

        .card {
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }

        .header {
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            padding: 40px 30px;
            text-align: center;
        }

        .logo {
            font-size: 48px;
            color: #ffffff;
            margin-bottom: 10px;
        }

        .header h1 {
            color: #ffffff;
            margin: 0;
            font-size: 24px;
            font-weight: 600;
        }

        .content {
            padding: 40px 30px;
        }

        .greeting {
            font-size: 20px;
            color: #1f2937;
            margin-bottom: 20px;
        }

        .message {
            color: #4b5563;
            font-size: 16px;
            margin-bottom: 30px;
        }

        .button {
            display: inline-block;
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            color: #ffffff !important;
            text-decoration: none;
            padding: 16px 40px;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            text-align: center;
        }

        .button:hover {
            opacity: 0.9;
        }

        .button-container {
            text-align: center;
            margin: 30px 0;
        }

        .warning {
            background: #fef3c7;
            border-left: 4px solid #f59e0b;
            padding: 15px 20px;
            border-radius: 8px;
            margin: 25px 0;
        }

        .warning p {
            margin: 0;
            color: #92400e;
            font-size: 14px;
        }

        .link-fallback {
            background: #f3f4f6;
            padding: 15px;
            border-radius: 8px;
            margin-top: 25px;
            word-break: break-all;
        }

        .link-fallback p {
            margin: 0 0 10px;
            color: #6b7280;
            font-size: 14px;
        }

        .link-fallback a {
            color: #6366f1;
            font-size: 12px;
        }

        .footer {
            padding: 30px;
            text-align: center;
            background: #f9fafb;
            border-top: 1px solid #e5e7eb;
        }

        .footer p {
            margin: 0;
            color: #9ca3af;
            font-size: 14px;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="card">
            <div class="header">
                <div class="logo">🎓</div>
                <h1>CLASSMATE</h1>
            </div>

            <div class="content">
                <p class="greeting">Halo, {{ $user->name }}! 👋</p>

                <p class="message">
                    Terima kasih telah mendaftar di Classmate. Untuk menyelesaikan pendaftaran dan mulai
                    menggunakan layanan kami, silakan verifikasi email Anda dengan mengklik tombol di bawah ini.
                </p>

                <div class="button-container">
                    <a href="{{ $verificationUrl }}" class="button">
                        ✉️ Verifikasi Email Saya
                    </a>
                </div>

                <div class="warning">
                    <p>
                        ⚠️ <strong>Penting:</strong> Link verifikasi ini akan kadaluarsa dalam <strong>10
                            menit</strong>.
                        Jika link sudah tidak berlaku, Anda dapat meminta link baru dari halaman login.
                    </p>
                </div>

                <div class="link-fallback">
                    <p>Jika tombol di atas tidak berfungsi, salin dan tempel link berikut ke browser Anda:</p>
                    <a href="{{ $verificationUrl }}">{{ $verificationUrl }}</a>
                </div>
            </div>

            <div class="footer">
                <p>
                    Jika Anda tidak mendaftar di Classmate, abaikan email ini.<br>
                    © {{ date('Y') }} Classmate. All rights reserved.
                </p>
            </div>
        </div>
    </div>
</body>

</html>
