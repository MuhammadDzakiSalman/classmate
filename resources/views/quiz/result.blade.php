@extends('layouts.main-layout')

@section('title', 'Hasil Kuis - ' . $post->title)

@section('content')
    <div class="container-fluid p-4">
        {{-- Header --}}
        <div class="d-flex align-items-center mb-4 gap-3">
            <div>
                <h4 class="mb-0 fw-bold">Hasil Kuis</h4>
                <p class="text-muted mb-0 small">{{ $post->title }}</p>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-12 col-lg-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center p-4">
                        <div class="position-relative d-inline-block mb-4">
                            <svg width="180" height="180" viewBox="0 0 180 180">
                                <circle cx="90" cy="90" r="80" fill="none" stroke="#e2e8f0"
                                    stroke-width="12" />
                                <circle cx="90" cy="90" r="80" fill="none"
                                    stroke="{{ $scorePercentage >= 70 ? '#10b981' : ($scorePercentage >= 50 ? '#f59e0b' : '#ef4444') }}"
                                    stroke-width="12" stroke-linecap="round"
                                    stroke-dasharray="{{ (2 * 3.14159 * 80 * $scorePercentage) / 100 }} {{ 2 * 3.14159 * 80 }}"
                                    transform="rotate(-90 90 90)" />
                            </svg>
                            <div class="position-absolute top-50 start-50 translate-middle text-center">
                                <div
                                    class="fs-1 fw-bold {{ $scorePercentage >= 70 ? 'text-success' : ($scorePercentage >= 50 ? 'text-warning' : 'text-danger') }}">
                                    {{ $scorePercentage }}
                                </div>
                                <div class="text-muted small">dari 100</div>
                            </div>
                        </div>

                        @if ($scorePercentage >= 70)
                            <div class="alert alert-success mb-3">
                                <i class="bi bi-trophy-fill me-2"></i>
                                <strong>Selamat!</strong> Kamu mendapatkan skor sempurna.
                            </div>
                        @elseif ($scorePercentage >= 50)
                            <div class="alert alert-warning mb-3">
                                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                <strong>Hampir!</strong> Coba pelajari lagi materinya.
                            </div>
                        @else
                            <div class="alert alert-danger mb-3">
                                <i class="bi bi-x-circle-fill me-2"></i>
                                <strong>Perlu Belajar Lagi</strong>
                            </div>
                        @endif

                        <div class="row text-center g-3">
                            <div class="col-6">
                                <div class="bg-light rounded-3 p-3">
                                    <div class="fw-bold text-primary fs-4">{{ $attempt->score }}</div>
                                    <div class="text-muted small">Skor</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="bg-light rounded-3 p-3">
                                    <div class="fw-bold text-primary fs-4">{{ $attempt->total_points }}</div>
                                    <div class="text-muted small">Total Poin</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="bg-light rounded-3 p-3">
                                    <div class="fw-bold text-success fs-4">
                                        {{ $attempt->answers->where('is_correct', true)->count() }}
                                    </div>
                                    <div class="text-muted small">Benar</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="bg-light rounded-3 p-3">
                                    <div class="fw-bold text-danger fs-4">
                                        {{ $attempt->answers->where('is_correct', false)->count() }}
                                    </div>
                                    <div class="text-muted small">Salah</div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 text-muted small">
                            <div><i class="bi bi-clock me-1"></i> Mulai: {{ $attempt->started_at->format('d M Y, H:i') }}
                            </div>
                            <div><i class="bi bi-check-circle me-1"></i> Selesai:
                                {{ $attempt->finished_at->format('d M Y, H:i') }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-8">
                <div class="card border-0 shadow-sm rounded-top-3">
                    <div class="card-header bg-white border-0 py-3 rounded-top-3">
                        <h5 class="mb-0 fw-bold"><i class="bi bi-list-check me-2"></i>Review Jawaban</h5>
                    </div>
                    <div class="card-body p-0">
                        @if ($quiz->show_result)
                            @foreach ($quiz->questions as $index => $question)
                                @php
                                    $userAnswer = $attempt->answers->where('question_id', $question->id)->first();
                                    $isCorrect = $userAnswer && $userAnswer->is_correct;
                                    $correctAnswer = $question->answers->where('is_correct', true)->first();
                                @endphp
                                <div class="p-4 {{ !$loop->last ? 'border-bottom' : '' }}">
                                    <div class="d-flex gap-3">
                                        <div class="flex-shrink-0">
                                            <div class="rounded-circle d-flex align-items-center justify-content-center {{ $isCorrect ? 'bg-success' : 'bg-danger' }} text-white"
                                                style="width: 32px; height: 32px; font-size: 14px;">
                                                {{ $index + 1 }}
                                            </div>
                                        </div>
                                        <div class="flex-grow-1 min-w-0">
                                            <p class="mb-3 fw-medium">{{ $question->question_text }}</p>

                                            @if ($question->question_image)
                                                <div class="mb-3">
                                                    <img src="{{ $question->question_image_url }}" alt="Gambar Soal"
                                                        class="img-fluid rounded-3 border"
                                                        style="max-height: 200px; object-fit: contain;">
                                                </div>
                                            @endif

                                            @foreach ($question->answers as $answer)
                                                @php
                                                    $isUserChoice =
                                                        $userAnswer && $userAnswer->answer_id == $answer->id;
                                                    $isCorrectAnswer = $answer->is_correct;
                                                @endphp
                                                <div
                                                    class="p-2 px-3 rounded-3 mb-2
                                                    {{ $isCorrectAnswer ? 'bg-success bg-opacity-10 border border-success' : '' }}
                                                    {{ $isUserChoice && !$isCorrect ? 'bg-danger bg-opacity-10 border border-danger' : '' }}
                                                    {{ !$isCorrectAnswer && !$isUserChoice ? 'bg-light' : '' }}">
                                                    <div class="d-flex align-items-start gap-2">
                                                        @if ($isCorrectAnswer)
                                                            <i class="bi bi-check-circle-fill text-success mt-1"></i>
                                                        @elseif ($isUserChoice && !$isCorrect)
                                                            <i class="bi bi-x-circle-fill text-danger mt-1"></i>
                                                        @else
                                                            <i class="bi bi-circle text-muted mt-1"></i>
                                                        @endif
                                                        <div class="flex-grow-1">
                                                            <span
                                                                class="{{ $isCorrectAnswer ? 'text-success fw-medium' : '' }} {{ $isUserChoice && !$isCorrect ? 'text-danger' : '' }}">
                                                                {{ $answer->answer_text }}
                                                            </span>
                                                            @if ($answer->answer_image)
                                                                <div class="mt-2">
                                                                    <img src="{{ $answer->answer_image_url }}"
                                                                        alt="Gambar Jawaban"
                                                                        class="img-fluid rounded border"
                                                                        style="max-height: 120px; object-fit: contain;">
                                                                </div>
                                                            @endif
                                                        </div>
                                                        @if ($isUserChoice)
                                                            <span class="badge bg-secondary flex-shrink-0">Jawabanmu</span>
                                                        @endif
                                                    </div>
                                                </div>
                                            @endforeach

                                            <div class="mt-2 small">
                                                <span class="badge {{ $isCorrect ? 'bg-success' : 'bg-danger' }}">
                                                    {{ $isCorrect ? '+' . $question->points . ' poin' : '0 poin' }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="text-center py-5 text-muted">
                                <i class="bi bi-eye-slash fs-1 mb-3 d-block"></i>
                                <p class="mb-0">Guru tidak mengizinkan review jawaban untuk kuis ini.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mt-4">
            <a href="{{ route('post.show', [$classroom, $post]) }}" class="btn btn-primary-soft px-4">
                <i class="bi bi-arrow-left me-2"></i>Kembali
            </a>
        </div>
    </div>

    <canvas id="confetti-canvas"
        style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; pointer-events: none; z-index: 9999;"></canvas>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const canvas = document.getElementById('confetti-canvas');
            const ctx = canvas.getContext('2d');
            canvas.width = window.innerWidth;
            canvas.height = window.innerHeight;

            const colors = ['#6366f1', '#10b981', '#f59e0b', '#ef4444', '#ec4899', '#8b5cf6'];
            const confettiCount = 150;
            const confetti = [];

            class Confetto {
                constructor() {
                    this.x = Math.random() * canvas.width;
                    this.y = Math.random() * canvas.height - canvas.height;
                    this.w = Math.random() * 10 + 5;
                    this.h = Math.random() * 6 + 3;
                    this.color = colors[Math.floor(Math.random() * colors.length)];
                    this.speed = Math.random() * 3 + 2;
                    this.angle = Math.random() * Math.PI * 2;
                    this.spin = Math.random() * 0.2 - 0.1;
                    this.opacity = 1;
                }

                update() {
                    this.y += this.speed;
                    this.x += Math.sin(this.angle) * 2;
                    this.angle += this.spin;
                    if (this.y > canvas.height) {
                        this.opacity -= 0.02;
                    }
                }

                draw() {
                    ctx.save();
                    ctx.translate(this.x, this.y);
                    ctx.rotate(this.angle);
                    ctx.globalAlpha = this.opacity;
                    ctx.fillStyle = this.color;
                    ctx.fillRect(-this.w / 2, -this.h / 2, this.w, this.h);
                    ctx.restore();
                }
            }

            for (let i = 0; i < confettiCount; i++) {
                confetti.push(new Confetto());
            }

            let animationId;

            function animate() {
                ctx.clearRect(0, 0, canvas.width, canvas.height);

                let allFaded = true;
                confetti.forEach(c => {
                    c.update();
                    c.draw();
                    if (c.opacity > 0) allFaded = false;
                });

                if (!allFaded) {
                    animationId = requestAnimationFrame(animate);
                } else {
                    canvas.style.display = 'none';
                }
            }

            animate();

            // Stop after 5 seconds
            setTimeout(() => {
                cancelAnimationFrame(animationId);
                canvas.style.display = 'none';
            }, 5000);
        });
    </script>
@endsection
