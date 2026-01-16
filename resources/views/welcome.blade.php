<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Classmate - Platform Pembelajaran Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Grandstander:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/styles.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/welcome.css') }}">

</head>

<body class="landing-body">
    <nav class="landing-navbar" id="mainNav">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center px-3">
                <a class="navbar-brand" href="/">
                    <i class="bi bi-mortarboard-fill me-2"></i><span class="brand-text">Classmate</span>
                </a>
                <div class="d-flex gap-2">
                    <a href="{{ route('login') }}" class="btn btn-landing-outline">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-landing">Daftar</a>
                </div>
            </div>
        </div>
    </nav>

    <section class="hero-section">
        <div class="floating-shapes">
            <div class="shape shape-1"></div>
            <div class="shape shape-2"></div>
            <div class="shape shape-3"></div>
            <div class="shape shape-4"></div>
        </div>

        <div class="container hero-content">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <h1 class="hero-title">
                        Belajar Lebih Seru<br>
                        Dengan <span>Classmate</span>
                    </h1>
                    <p class="hero-subtitle">
                        Platform pembelajaran digital yang menghubungkan guru dan siswa.
                        Buat kelas virtual, bagikan materi menarik, dan uji pemahaman dengan kuis interaktif.
                    </p>
                    <div class="d-flex gap-3 flex-wrap">
                        <a href="{{ route('register') }}" class="btn btn-hero">
                            <i class="bi bi-rocket-takeoff-fill"></i> Mulai Gratis
                        </a>
                        <a href="#features" class="btn btn-hero-ghost">
                            <i class="bi bi-info-circle"></i> Lihat Fitur
                        </a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="hero-image-container">
                        <div class="hero-card">
                            <div class="d-flex align-items-center gap-3 mb-3">
                                <div class="bg-primary-soft d-flex align-items-center justify-content-center"
                                    style="width: 50px; height: 50px;">
                                    <i class="bi bi-person-fill text-white fs-5"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-bold">Kelas Matematika</h6>
                                    <small class="text-muted">12 siswa aktif</small>
                                </div>
                            </div>
                            <div class="d-flex gap-2 mb-3">
                                <span class="badge bg-success bg-opacity-10 text-success px-3 py-2">
                                    <i class="bi bi-book me-1"></i>5 Materi
                                </span>
                                <span class="badge bg-warning bg-opacity-10 text-warning px-3 py-2">
                                    <i class="bi bi-puzzle me-1"></i>3 Kuis
                                </span>
                            </div>
                            <div class="progress" style="height: 8px;">
                                <div class="progress-bar bg-success" style="width: 75%"></div>
                            </div>
                            <small class="text-muted">75% siswa sudah mengerjakan kuis</small>
                        </div>

                        <div class="hero-card-small hero-card-1">
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-trophy-fill text-warning fs-4"></i>
                                <div>
                                    <div class="fw-bold text-success">+95</div>
                                    <small class="text-muted">Skor Tertinggi</small>
                                </div>
                            </div>
                        </div>

                        <div class="hero-card-small hero-card-2">
                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-check-circle-fill text-success fs-4"></i>
                                <div>
                                    <div class="fw-bold">Kuis Selesai!</div>
                                    <small class="text-muted">Baru saja</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="wave-divider">
            <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120"
                preserveAspectRatio="none">
                <path
                    d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V120H0V95.8C57.1,118.92,150.53,91.64,321.39,56.44Z"
                    class="shape-fill"></path>
            </svg>
        </div>
    </section>

    <section class="features-section" id="features">
        <div class="container">
            <div class="text-center">
                <span class="section-badge">✨ Fitur Unggulan</span>
                <h2 class="section-title">Semua yang Kamu Butuhkan</h2>
                <p class="section-subtitle">Pengalaman belajar yang menyenangkan dengan fitur-fitur modern</p>
            </div>

            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <div class="feature-icon purple">
                            <i class="bi bi-people-fill"></i>
                        </div>
                        <h4 class="feature-title">Kelola Kelas</h4>
                        <p class="feature-desc">Buat dan kelola kelas dengan mudah. Undang siswa dengan kode unik yang
                            bisa dibagikan.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <div class="feature-icon pink">
                            <i class="bi bi-file-earmark-richtext-fill"></i>
                        </div>
                        <h4 class="feature-title">Materi Belajar</h4>
                        <p class="feature-desc">Upload dan bagikan materi pembelajaran dalam berbagai format file
                            dengan
                            mudah.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <div class="feature-icon amber">
                            <i class="bi bi-puzzle-fill"></i>
                        </div>
                        <h4 class="feature-title">Kuis Interaktif</h4>
                        <p class="feature-desc">Buat kuis dengan gambar, timer countdown, dan sistem penilaian
                            otomatis.
                        </p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="feature-card">
                        <div class="feature-icon green">
                            <i class="bi bi-trophy-fill"></i>
                        </div>
                        <h4 class="feature-title">Leaderboard</h4>
                        <p class="feature-desc">Motivasi siswa dengan sistem peringkat dan skor yang update secara
                            real-time.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="how-section">
        <div class="container">
            <div class="text-center mb-5">
                <span class="section-badge">🚀 Cara Kerja</span>
                <h2 class="section-title">Mudah untuk Memulai</h2>
                <p class="section-subtitle">Hanya 3 langkah untuk memulai perjalanan belajar</p>
            </div>

            <div class="row">
                <div class="col-lg-4">
                    <div class="step-card">
                        <div class="step-connector d-none d-lg-block"></div>
                        <div class="step-number">1</div>
                        <h5 class="step-title">Daftar Akun</h5>
                        <p class="step-desc">Buat akun sebagai guru atau siswa secara gratis</p>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="step-card">
                        <div class="step-connector d-none d-lg-block"></div>
                        <div class="step-number">2</div>
                        <h5 class="step-title">Buat atau Gabung Kelas</h5>
                        <p class="step-desc">Guru membuat kelas, siswa bergabung dengan kode</p>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="step-card">
                        <div class="step-number">3</div>
                        <h5 class="step-title">Mulai Belajar</h5>
                        <p class="step-desc">Akses materi dan kerjakan kuis kapan saja</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="cta-section">
        <div class="container">
            <div class="cta-card">
                <h2 class="cta-title">Siap untuk Memulai?</h2>
                <p class="cta-subtitle">Bergabung sekarang dan rasakan pengalaman belajar yang berbeda!</p>
                <a href="{{ route('register') }}" class="btn btn-hero position-relative" style="z-index: 1;">
                    <i class="bi bi-person-plus-fill"></i> Daftar Gratis Sekarang
                </a>
            </div>
        </div>
    </section>

    <footer class="landing-footer">
        <div class="container">
            <div class="footer-brand">
                <i class="bi bi-mortarboard-fill me-2"></i>Classmate
            </div>
            <p class="footer-text">&copy; {{ date('Y') }} Classmate. Platform pembelajaran digital.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('assets/js/welcome.js') }}"></script>
</body>

</html>
