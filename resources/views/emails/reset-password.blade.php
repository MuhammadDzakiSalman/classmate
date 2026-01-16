<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Reset Password - Classmate</title>
</head>

<body
    style="font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f5f5f5; margin: 0; padding: 20px;">
    <div
        style="max-width: 600px; margin: 0 auto; background-color: #ffffff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);">
        <!-- Header -->
        <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 30px; text-align: center;">
            <h1 style="color: #ffffff; margin: 0; font-size: 24px;">
                🔐 Reset Password
            </h1>
        </div>

        <!-- Content -->
        <div style="padding: 30px;">
            <p style="color: #333; font-size: 16px; margin-bottom: 20px;">
                Halo <strong>{{ $user->name }}</strong>,
            </p>

            <p style="color: #666; font-size: 14px; line-height: 1.6; margin-bottom: 20px;">
                Kami menerima permintaan untuk mereset password akun Classmate Anda.
                Klik tombol di bawah ini untuk membuat password baru.
            </p>

            <!-- Button -->
            <div style="text-align: center; margin: 30px 0;">
                <a href="{{ $resetUrl }}"
                    style="display: inline-block; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: #ffffff; text-decoration: none; padding: 15px 40px; border-radius: 50px; font-weight: bold; font-size: 16px;">
                    Reset Password
                </a>
            </div>

            <p style="color: #666; font-size: 14px; line-height: 1.6; margin-bottom: 10px;">
                Link ini akan kadaluarsa dalam <strong>1 jam</strong>.
            </p>

            <p style="color: #999; font-size: 12px; line-height: 1.6; margin-bottom: 0;">
                Jika Anda tidak meminta reset password, abaikan email ini.
                Akun Anda tetap aman.
            </p>

            <hr style="border: none; border-top: 1px solid #eee; margin: 30px 0;">

            <p style="color: #999; font-size: 12px; text-align: center; margin: 0;">
                Jika tombol tidak berfungsi, salin dan tempel link berikut ke browser:<br>
                <a href="{{ $resetUrl }}" style="color: #667eea; word-break: break-all;">{{ $resetUrl }}</a>
            </p>
        </div>

        <!-- Footer -->
        <div style="background-color: #f8f9fa; padding: 20px; text-align: center;">
            <p style="color: #999; font-size: 12px; margin: 0;">
                © {{ date('Y') }} Classmate. All rights reserved.
            </p>
        </div>
    </div>
</body>

</html>
