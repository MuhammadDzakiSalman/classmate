@extends('layouts.main-layout')
@section('title', 'Dashboard')
@section('content')
    <div class="container-fluid p-4">
        {{-- Header --}}
        <div class="mb-4">
            <h4 class="fw-bold mb-1">Selamat Datang, {{ Auth::user()->name }}!</h4>
            <p class="text-muted mb-0">Ringkasan aktivitas kelas Anda</p>
        </div>

        {{-- Statistics Cards --}}
        <div class="row g-3 mb-4">
            <div class="col-6 col-lg-3">
                <div class="card border-0 h-100">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-3 p-3 bg-primary-soft text-white flex-shrink-0">
                                <i class="bi bi-building fs-5"></i>
                            </div>
                            <div class="min-w-0">
                                <h4 class="fw-bold mb-0">{{ $totalClassrooms }}</h4>
                                <small class="text-muted">Kelas</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card border-0 h-100">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-3 p-3 flex-shrink-0"
                                style="background: linear-gradient(135deg, #10b981, #34d399);">
                                <i class="bi bi-people text-white fs-5"></i>
                            </div>
                            <div class="min-w-0">
                                <h4 class="fw-bold mb-0">{{ $totalStudents }}</h4>
                                <small class="text-muted">Siswa</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card border-0 h-100">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-3 p-3 flex-shrink-0"
                                style="background: linear-gradient(135deg, #f59e0b, #fbbf24);">
                                <i class="bi bi-puzzle text-white fs-5"></i>
                            </div>
                            <div class="min-w-0">
                                <h4 class="fw-bold mb-0">{{ $totalQuizzes }}</h4>
                                <small class="text-muted">Kuis</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card border-0 h-100">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-3 p-3 flex-shrink-0"
                                style="background: linear-gradient(135deg, #ec4899, #f472b6);">
                                <i class="bi bi-book text-white fs-5"></i>
                            </div>
                            <div class="min-w-0">
                                <h4 class="fw-bold mb-0">{{ $totalMaterials }}</h4>
                                <small class="text-muted">Materi</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            {{-- Kelas Saya --}}
            <div class="col-12 col-xl-6">
                <div class="card border-0 h-100">
                    <div class="card-header bg-transparent border-0 py-3 d-flex justify-content-between align-items-center">
                        <h6 class="fw-bold mb-0"><i class="bi bi-building me-2"></i>Kelas Saya</h6>
                        <button class="btn btn-primary-soft btn-sm" data-bs-toggle="modal"
                            data-bs-target="#createClassroomModal">
                            <i class="bi bi-plus"></i> Buat Kelas
                        </button>
                    </div>
                    <div class="card-body pt-0 overflow-auto" style="max-height: 320px;">
                        @forelse($classrooms as $classroom)
                            <a href="{{ route('classroom.show', $classroom) }}"
                                class="d-flex align-items-center justify-content-between p-3 rounded-3 mb-2 text-decoration-none hover-card"
                                style="background: #f8fafc;">
                                <div class="min-w-0">
                                    <h6 class="fw-semibold mb-1 text-dark text-truncate">{{ $classroom->name }}</h6>
                                    <small class="text-muted">
                                        <i class="bi bi-people me-1"></i>{{ $classroom->members_count }} anggota
                                    </small>
                                </div>
                                <i class="bi bi-chevron-right text-muted flex-shrink-0"></i>
                            </a>
                        @empty
                            <div class="text-center py-5">
                                <i class="bi bi-building text-muted" style="font-size: 3rem;"></i>
                                <p class="text-muted mt-3 mb-0">Belum ada kelas</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- Aktivitas Terbaru --}}
            <div class="col-12 col-xl-6">
                <div class="card border-0 h-100">
                    <div class="card-header bg-transparent border-0 py-3">
                        <h6 class="fw-bold mb-0"><i class="bi bi-clock-history me-2"></i>Aktivitas Siswa</h6>
                    </div>
                    <div class="card-body pt-0 overflow-auto" style="max-height: 320px;">
                        @forelse($recentAttempts as $attempt)
                            <div class="d-flex align-items-start gap-3 p-3 rounded-3 mb-2" style="background: #f8fafc;">
                                <div class="rounded-circle bg-primary-soft text-white d-flex align-items-center justify-content-center flex-shrink-0"
                                    style="width: 40px; height: 40px;">
                                    <i class="bi bi-person"></i>
                                </div>
                                <div class="flex-grow-1 min-w-0">
                                    <div class="d-flex justify-content-between align-items-start gap-2">
                                        <div class="min-w-0">
                                            <span class="fw-semibold">{{ $attempt->user->name }}</span>
                                            <span class="text-muted">mengerjakan kuis</span>
                                        </div>
                                        <small
                                            class="text-muted flex-shrink-0">{{ $attempt->finished_at->diffForHumans() }}</small>
                                    </div>
                                    <small class="text-muted d-block text-truncate">
                                        {{ $attempt->quiz->post->title ?? 'Kuis' }} •
                                        {{ $attempt->quiz->post->classroom->name ?? '' }}
                                    </small>
                                    <span class="badge {{ $attempt->score >= 70 ? 'bg-success' : 'bg-warning' }} mt-1">
                                        Skor: {{ $attempt->score }}/{{ $attempt->total_points }}
                                    </span>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-5">
                                <i class="bi bi-clock-history text-muted" style="font-size: 3rem;"></i>
                                <p class="text-muted mt-3 mb-0">Belum ada aktivitas</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- Kuis Terbaru --}}
            <div class="col-12 col-xl-6">
                <div class="card border-0 h-100">
                    <div class="card-header bg-transparent border-0 py-3">
                        <h6 class="fw-bold mb-0"><i class="bi bi-puzzle me-2"></i>Kuis Terbaru</h6>
                    </div>
                    <div class="card-body pt-0">
                        @forelse($recentQuizzes as $post)
                            <a href="{{ route('post.show', [$post->classroom, $post]) }}"
                                class="d-flex align-items-center gap-3 p-3 rounded-3 mb-2 text-decoration-none hover-card"
                                style="background: #f8fafc;">
                                <div class="rounded-3 p-2 flex-shrink-0"
                                    style="background: linear-gradient(135deg, #f59e0b, #fbbf24);">
                                    <i class="bi bi-puzzle text-white"></i>
                                </div>
                                <div class="flex-grow-1 min-w-0">
                                    <h6 class="fw-semibold mb-0 text-dark text-truncate">{{ $post->title }}</h6>
                                    <small class="text-muted">{{ $post->classroom->name }}</small>
                                </div>
                                <div class="text-end flex-shrink-0">
                                    @if ($post->quiz && $post->quiz->deadline)
                                        @if ($post->quiz->isExpired())
                                            <span class="badge bg-danger">Berakhir</span>
                                        @else
                                            <small class="text-muted">{{ $post->quiz->deadline->format('d M Y') }}</small>
                                        @endif
                                    @endif
                                </div>
                            </a>
                        @empty
                            <div class="text-center py-5">
                                <i class="bi bi-puzzle text-muted" style="font-size: 3rem;"></i>
                                <p class="text-muted mt-3 mb-0">Belum ada kuis</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- Materi Terbaru --}}
            <div class="col-12 col-xl-6">
                <div class="card border-0 h-100">
                    <div class="card-header bg-transparent border-0 py-3">
                        <h6 class="fw-bold mb-0"><i class="bi bi-book me-2"></i>Materi Terbaru</h6>
                    </div>
                    <div class="card-body pt-0">
                        @forelse($recentMaterials as $post)
                            <a href="{{ route('post.show', [$post->classroom, $post]) }}"
                                class="d-flex align-items-center gap-3 p-3 rounded-3 mb-2 text-decoration-none hover-card"
                                style="background: #f8fafc;">
                                <div class="rounded-3 p-2 flex-shrink-0"
                                    style="background: linear-gradient(135deg, #ec4899, #f472b6);">
                                    <i class="bi bi-book text-white"></i>
                                </div>
                                <div class="flex-grow-1 min-w-0">
                                    <h6 class="fw-semibold mb-0 text-dark text-truncate">{{ $post->title }}</h6>
                                    <small class="text-muted">{{ $post->classroom->name }}</small>
                                </div>
                                <small class="text-muted flex-shrink-0">{{ $post->published_at->format('d M Y') }}</small>
                            </a>
                        @empty
                            <div class="text-center py-5">
                                <i class="bi bi-book text-muted" style="font-size: 3rem;"></i>
                                <p class="text-muted mt-3 mb-0">Belum ada materi</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .hover-card {
            transition: all 0.2s ease;
        }

        .hover-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }
    </style>
@endsection
