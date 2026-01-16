@extends('layouts.main-layout')
@section('title', $post->title . ' - ' . $classroom->name)
@section('content')
    <div class="container-fluid p-4">
        {{-- Breadcrumb --}}
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a class="breadcrumb-primary-soft text-decoration-none"
                        href="{{ route('classroom.show', $classroom) }}">{{ $classroom->name }}</a>
                </li>
                <li class="breadcrumb-item active">{{ $post->title }}</li>
            </ol>
        </nav>

        <div class="row">
            <div class="col-12">
                {{-- Score Card (Hanya untuk Kuis yang sudah dikerjakan) --}}
                @if ($post->isQuiz() && isset($latestAttempt) && $latestAttempt)
                    <div class="card mb-3 border-0 rounded-3"
                        style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="text-white">
                                    <h6 class="mb-1 opacity-75">Skor Kamu</h6>
                                    <h2 class="mb-0 fw-bold">{{ $latestAttempt->score }} /
                                        {{ $latestAttempt->total_points }}</h2>
                                </div>
                                <div
                                    class="bg-white bg-opacity-25 rounded-circle p-4 d-flex align-items-center justify-content-center">
                                    <i
                                        class="bi bi-trophy fs-2 text-white d-flex align-items-center justify-content-center"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- Post Detail Card --}}
                <div class="card border-0 rounded-3">
                    <div class="card-body p-4">
                        {{-- Header --}}
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-primary-soft text-white rounded-circle d-flex align-items-center justify-content-center"
                                    style="width: 50px; height: 50px;">
                                    <i class="bi bi-{{ $post->isQuiz() ? 'puzzle' : 'book' }} fs-4"></i>
                                </div>
                                <div>
                                    <h4 class="fw-bold mb-1">{{ $post->title }}</h4>
                                    <p class="text-muted mb-0">
                                        <small>{{ $post->classroom->name }} •
                                            {{ $post->published_at?->format('d M Y, H:i') }}</small>
                                    </p>
                                </div>
                            </div>
                        </div>

                        {{-- Description --}}
                        @if ($post->description)
                            <p class="mb-4">{{ $post->description }}</p>
                        @endif

                        {{-- Material: Download Button --}}
                        @if ($post->isMaterial() && isset($material))
                            <a href="{{ $material->file_url }}"
                                class="btn btn-primary-soft d-inline-flex align-items-center gap-2 mb-3"
                                download="{{ $material->file_name }}">
                                <i class="bi bi-download"></i>
                                <span>{{ $material->file_name }}</span>
                            </a>
                        @endif

                        {{-- Quiz: Info & Start Button --}}
                        @if ($post->isQuiz() && isset($quiz))
                            <div class="d-flex flex-wrap gap-3 mb-4">
                                <div class="bg-primary-soft text-white px-3 py-2 rounded-3 d-flex align-items-center gap-2">
                                    <i class="bi bi-list-ol"></i>
                                    <span class="fw-bold">{{ $questionsCount }} Soal</span>
                                </div>
                                @if ($quiz->duration_minutes)
                                    <div
                                        class="bg-primary-soft text-white px-3 py-2 rounded-3 d-flex align-items-center gap-2">
                                        <i class="bi bi-clock"></i>
                                        <span class="fw-bold">{{ $quiz->duration_minutes }} Menit</span>
                                    </div>
                                @endif
                                @if ($quiz->total_points)
                                    <div
                                        class="bg-primary-soft text-white px-3 py-2 rounded-3 d-flex align-items-center gap-2">
                                        <i class="bi bi-star"></i>
                                        <span class="fw-bold">{{ $quiz->total_points }} Poin</span>
                                    </div>
                                @endif
                            </div>

                            @if ($quiz->deadline)
                                <div class="alert {{ $quiz->isExpired() ? 'alert-danger' : 'alert-warning' }} mb-4"
                                    style="background: {{ $quiz->isExpired() ? '#fee2e2' : '#fef3c7' }}; border: none; border-left: 4px solid {{ $quiz->isExpired() ? '#ef4444' : '#f59e0b' }};">
                                    <i class="bi bi-calendar-event me-2"></i>
                                    <strong>Deadline:</strong> {{ $quiz->deadline->format('d M Y, H:i') }}
                                    @if ($quiz->isExpired())
                                        <span class="text-danger ms-2">(Sudah berakhir)</span>
                                    @endif
                                </div>
                            @endif

                            {{-- Tombol kuis hanya untuk siswa --}}
                            @if (!$isTeacher)
                                <div class="text-end">
                                    @if (!$quiz->isExpired())
                                        @if (!$hasAttempted)
                                            <a href="{{ route('quiz.start', [$classroom, $post]) }}"
                                                class="btn btn-primary-soft btn-lg">
                                                <i class="bi bi-play-fill me-1"></i>Mulai Kuis
                                            </a>
                                        @else
                                            <span class="text-success fw-medium">
                                                <i class="bi bi-check-circle me-1"></i>Kuis sudah dikerjakan
                                            </span>
                                        @endif
                                    @else
                                        <button class="btn btn-secondary" disabled>
                                            <i class="bi bi-lock me-1"></i>Kuis Sudah Berakhir
                                        </button>
                                    @endif
                                </div>
                            @endif
                        @endif
                    </div>
                </div>
            </div>

            {{-- Daftar Skor Siswa (hanya untuk guru) --}}
            @if ($isTeacher && isset($studentScores))
                <div class="col-12 mt-4">
                    <div class="card border-0">
                        <div class="card-header bg-transparent border-0 py-3">
                            <h6 class="fw-bold mb-0">
                                <i class="bi bi-people me-2"></i>Skor Siswa
                                <span class="badge bg-primary-soft text-white ms-2">{{ $studentScores->count() }}
                                    siswa</span>
                            </h6>
                        </div>
                        <div class="card-body pt-0">
                            @if ($studentScores->count() > 0)
                                <div class="d-flex flex-column gap-2">
                                    @foreach ($studentScores as $index => $item)
                                        <div class="d-flex align-items-center justify-content-between p-3 rounded-3 gap-2"
                                            style="background: #f8fafc;">
                                            <div class="d-flex align-items-center gap-2 gap-md-3 min-w-0">
                                                {{-- Rank --}}
                                                <div class="d-flex align-items-center justify-content-center rounded-circle flex-shrink-0
                                                    {{ $index === 0 ? 'bg-warning text-dark' : ($index === 1 ? 'bg-secondary text-white' : ($index === 2 ? 'text-white' : 'bg-light text-dark')) }}"
                                                    style="width: 28px; height: 28px; {{ $index === 2 ? 'background: #cd7f32;' : '' }}">
                                                    <span class="fw-bold small">{{ $index + 1 }}</span>
                                                </div>
                                                {{-- Avatar (hide on very small screens) --}}
                                                <div class="rounded-circle bg-primary-soft text-white d-none d-sm-flex align-items-center justify-content-center flex-shrink-0"
                                                    style="width: 36px; height: 36px;">
                                                    <i class="bi bi-person small"></i>
                                                </div>
                                                {{-- Name --}}
                                                <span class="fw-medium text-truncate">{{ $item['user']->name }}</span>
                                            </div>
                                            <div class="d-flex align-items-center gap-2 flex-shrink-0">
                                                {{-- Status --}}
                                                @if ($item['has_attempted'])
                                                    <span class="badge bg-success d-none d-sm-inline-block">Selesai</span>
                                                    <i class="bi bi-check-circle-fill text-success d-sm-none"></i>
                                                @else
                                                    <span class="badge bg-secondary d-none d-sm-inline-block">Belum</span>
                                                    <i class="bi bi-dash-circle text-secondary d-sm-none"></i>
                                                @endif
                                                {{-- Score --}}
                                                <div class="text-end">
                                                    @if ($item['has_attempted'])
                                                        <span
                                                            class="fw-bold {{ $item['score'] >= 70 ? 'text-success' : 'text-warning' }}">
                                                            {{ $item['score'] }}<small
                                                                class="text-muted">/{{ $item['total_points'] }}</small>
                                                        </span>
                                                    @else
                                                        <span class="fw-bold text-muted">0</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-5 text-muted">
                                    <i class="bi bi-people" style="font-size: 3rem;"></i>
                                    <p class="mt-3 mb-0">Belum ada siswa di kelas ini</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
