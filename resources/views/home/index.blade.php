@extends('layouts.main-layout')
@section('title', 'Home')
@section('content')
    <div class="container-fluid p-4">
        <div
            class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-3 mb-4">
            <div>
                <h4 class="fw-bold mb-1">Halo, {{ Auth::user()->name }}! 👋</h4>
                <p class="text-muted mb-0">Siap belajar hari ini?</p>
            </div>
            <div class="d-flex align-items-center gap-2 px-3 py-2 rounded-3 bg-primary-soft text-white">
                <i class="bi bi-trophy"></i>
                <span class="fw-bold">{{ $totalScore }} Poin</span>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-12 col-xl-6">
                <div class="card border-0 h-100">
                    <div class="card-header bg-transparent border-0 py-3">
                        <h6 class="fw-bold mb-0">
                            <i class="bi bi-puzzle text-warning me-2"></i>Kuis Menunggu
                            @if ($upcomingQuizzes->count() > 0)
                                <span class="badge bg-warning text-dark ms-1">{{ $upcomingQuizzes->count() }}</span>
                            @endif
                        </h6>
                    </div>
                    <div class="card-body pt-0">
                        @forelse($upcomingQuizzes as $post)
                            <a href="{{ route('post.show', [$post->classroom, $post]) }}"
                                class="d-block p-3 rounded-3 mb-2 text-decoration-none hover-card"
                                style="background: linear-gradient(135deg, rgba(245, 158, 11, 0.08), rgba(251, 191, 36, 0.08));">
                                <div class="d-flex align-items-center gap-3">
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
                                            <small class="text-danger">
                                                <i class="bi bi-clock me-1"></i>{{ $post->quiz->deadline->diffForHumans() }}
                                            </small>
                                        @else
                                            <span class="badge bg-success">Tanpa batas</span>
                                        @endif
                                    </div>
                                </div>
                            </a>
                        @empty
                            <div class="text-center py-5">
                                <i class="bi bi-check-circle text-success" style="font-size: 3rem;"></i>
                                <p class="text-muted mt-3 mb-0">Semua kuis sudah dikerjakan! 🎉</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- Kelas Saya --}}
            <div class="col-12 col-xl-6">
                <div class="card border-0 h-100">
                    <div class="card-header bg-transparent border-0 py-3 d-flex justify-content-between align-items-center">
                        <h6 class="fw-bold mb-0"><i class="bi bi-building me-2"></i>Kelas Saya</h6>
                        @if ($classrooms->count() > 0)
                            <button class="btn btn-primary-soft btn-sm" data-bs-toggle="modal"
                                data-bs-target="#createClassroomModal">
                                <i class="bi bi-plus"></i> Gabung
                            </button>
                        @endif
                    </div>
                    <div class="card-body pt-0 overflow-auto" style="max-height: 320px;">
                        @forelse($classrooms as $classroom)
                            <a href="{{ route('classroom.show', $classroom) }}"
                                class="d-flex align-items-center justify-content-between p-3 rounded-3 mb-2 text-decoration-none hover-card"
                                style="background: #f8fafc;">
                                <div class="min-w-0">
                                    <h6 class="fw-semibold mb-1 text-dark text-truncate">{{ $classroom->name }}</h6>
                                    <small class="text-muted">
                                        <i class="bi bi-person me-1"></i>{{ $classroom->teacher->name }}
                                    </small>
                                </div>
                                <i class="bi bi-chevron-right text-muted flex-shrink-0"></i>
                            </a>
                        @empty
                            <div class="text-center py-5">
                                <i class="bi bi-building text-muted" style="font-size: 3rem;"></i>
                                <p class="text-muted mt-3 mb-2">Belum bergabung ke kelas</p>
                                <button class="btn btn-primary-soft btn-sm" data-bs-toggle="modal"
                                    data-bs-target="#createClassroomModal">
                                    <i class="bi bi-plus me-1"></i>Gabung Kelas
                                </button>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            {{-- Riwayat Kuis --}}
            <div class="col-12 col-xl-6">
                <div class="card border-0 h-100">
                    <div class="card-header bg-transparent border-0 py-3">
                        <h6 class="fw-bold mb-0"><i class="bi bi-clock-history me-2"></i>Riwayat Kuis</h6>
                    </div>
                    <div class="card-body pt-0">
                        @forelse($quizHistory as $attempt)
                            <div class="d-flex align-items-center gap-3 p-3 rounded-3 mb-2" style="background: #f8fafc;">
                                <div
                                    class="rounded-3 p-2 flex-shrink-0 {{ $attempt->score >= 70 ? 'bg-success' : 'bg-warning' }}">
                                    <i class="bi bi-trophy text-white"></i>
                                </div>
                                <div class="flex-grow-1 min-w-0">
                                    <h6 class="fw-semibold mb-0 text-truncate">{{ $attempt->quiz->post->title ?? 'Kuis' }}
                                    </h6>
                                    <small class="text-muted">{{ $attempt->quiz->post->classroom->name ?? '' }}</small>
                                </div>
                                <div class="text-end flex-shrink-0">
                                    <span
                                        class="fw-bold d-block {{ $attempt->score >= 70 ? 'text-success' : 'text-warning' }}">
                                        {{ $attempt->score }}/{{ $attempt->total_points }}
                                    </span>
                                    <small class="text-muted">{{ $attempt->finished_at->diffForHumans() }}</small>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-5">
                                <i class="bi bi-clock-history text-muted" style="font-size: 3rem;"></i>
                                <p class="text-muted mt-3 mb-0">Belum ada kuis yang dikerjakan</p>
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
                                <small class="text-muted flex-shrink-0">{{ $post->published_at->diffForHumans() }}</small>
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

            {{-- Leaderboard --}}
            @if (count($leaderboards) > 0)
                <div class="col-12">
                    <div class="card border-0">
                        <div class="card-header bg-transparent border-0 py-3">
                            <h6 class="fw-bold mb-0"><i class="bi bi-trophy text-warning me-2"></i>Leaderboard Kelas</h6>
                        </div>
                        <div class="card-body pt-0">
                            <div class="row g-3">
                                @foreach ($leaderboards as $data)
                                    <div class="col-12 col-md-6 col-lg-4">
                                        <div class="p-3 rounded-3 h-100" style="background: #f8fafc;">
                                            <h6 class="fw-bold mb-3 text-truncate">{{ $data['classroom']->name }}</h6>
                                            @forelse($data['scores'] as $index => $score)
                                                <div
                                                    class="d-flex align-items-center justify-content-between py-2 {{ !$loop->last ? 'border-bottom' : '' }}">
                                                    <div class="d-flex align-items-center gap-2 min-w-0">
                                                        <span
                                                            class="badge rounded-circle d-flex align-items-center justify-content-center flex-shrink-0 {{ $index === 0 ? 'bg-warning' : ($index === 1 ? 'bg-secondary' : ($index === 2 ? 'bg-danger' : 'bg-light text-dark')) }}"
                                                            style="width: 24px; height: 24px;">
                                                            {{ $index + 1 }}
                                                        </span>
                                                        <span
                                                            class="text-truncate {{ $score->user_id === Auth::id() ? 'fw-bold text-primary' : '' }}">
                                                            {{ $score->user->name }}
                                                            @if ($score->user_id === Auth::id())
                                                                <small>(Kamu)</small>
                                                            @endif
                                                        </span>
                                                    </div>
                                                    <span class="fw-bold flex-shrink-0">{{ $score->total_points }}</span>
                                                </div>
                                            @empty
                                                <p class="text-muted small mb-0">Belum ada data</p>
                                            @endforelse
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            @endif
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

        .min-w-0 {
            min-width: 0;
        }
    </style>
@endsection
