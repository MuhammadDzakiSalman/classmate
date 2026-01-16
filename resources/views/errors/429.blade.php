<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>429 - Terlalu Banyak Permintaan | Classmate</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f59e0b 0%, #ef4444 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .error-container {
            text-align: center;
            color: #fff;
            max-width: 500px;
        }

        .error-code {
            font-size: 150px;
            font-weight: 800;
            line-height: 1;
            text-shadow: 4px 4px 0 rgba(0, 0, 0, 0.1);
            margin-bottom: 10px;
            animation: pulse 2s ease-in-out infinite;
        }

        .error-icon {
            font-size: 80px;
            margin-bottom: 20px;
            animation: shake 0.5s ease-in-out infinite;
        }

        .error-title {
            font-size: 28px;
            font-weight: 600;
            margin-bottom: 15px;
        }

        .error-message {
            font-size: 16px;
            opacity: 0.9;
            margin-bottom: 30px;
            line-height: 1.6;
        }

        .countdown-box {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 30px;
            backdrop-filter: blur(10px);
        }

        .countdown-label {
            font-size: 14px;
            opacity: 0.9;
            margin-bottom: 10px;
        }

        .countdown-timer {
            font-size: 48px;
            font-weight: 700;
            font-family: 'Courier New', monospace;
        }

        .btn-home {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: #fff;
            color: #ef4444;
            padding: 15px 35px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 600;
            font-size: 16px;
            transition: all 0.3s ease;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .btn-home:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.3);
        }

        .btn-home i {
            font-size: 20px;
        }

        .decoration {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
        }

        .decoration-1 {
            width: 300px;
            height: 300px;
            top: -100px;
            left: -100px;
        }

        .decoration-2 {
            width: 200px;
            height: 200px;
            bottom: -50px;
            right: -50px;
        }

        .decoration-3 {
            width: 100px;
            height: 100px;
            top: 50%;
            right: 10%;
        }

        @keyframes pulse {

            0%,
            100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.05);
            }
        }

        @keyframes shake {

            0%,
            100% {
                transform: translateX(0);
            }

            25% {
                transform: translateX(-5px);
            }

            75% {
                transform: translateX(5px);
            }
        }

        @media (max-width: 576px) {
            .error-code {
                font-size: 100px;
            }

            .error-icon {
                font-size: 50px;
            }

            .error-title {
                font-size: 22px;
            }

            .countdown-timer {
                font-size: 36px;
            }
        }
    </style>
</head>

<body>
    <div class="decoration decoration-1"></div>
    <div class="decoration decoration-2"></div>
    <div class="decoration decoration-3"></div>

    <div class="error-container">
        <div class="error-icon">
            <i class="bi bi-shield-exclamation"></i>
        </div>
        <div class="error-code">429</div>
        <h1 class="error-title">Terlalu Banyak Permintaan!</h1>
        <p class="error-message">
            Anda telah melakukan terlalu banyak permintaan dalam waktu singkat.
            Ini adalah perlindungan untuk menjaga keamanan sistem kami.
        </p>

        <div class="countdown-box">
            <div class="countdown-label">Coba lagi dalam:</div>
            <div class="countdown-timer" id="countdown">--:--</div>
        </div>

        <a href="{{ url('/') }}" class="btn-home">
            <i class="bi bi-house-door"></i>
            Kembali ke Beranda
        </a>
    </div>

    <script>
        // Get retry-after from headers or default to 60 seconds
        let retryAfter = {{ $exception->getHeaders()['Retry-After'] ?? 60 }};
        const countdownEl = document.getElementById('countdown');

        function updateCountdown() {
            if (retryAfter <= 0) {
                countdownEl.textContent = '00:00';
                location.reload();
                return;
            }

            const minutes = Math.floor(retryAfter / 60);
            const seconds = retryAfter % 60;
            countdownEl.textContent = `${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;
            retryAfter--;
            setTimeout(updateCountdown, 1000);
        }

        updateCountdown();
    </script>
</body>

</html>
