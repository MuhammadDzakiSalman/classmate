@extends('layouts.main-layout')
@section('title', $classroom->name)
@section('content')
    <div class="container-fluid p-4">
        {{-- Alert Messages --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert"
                style="background: #d1fae5; color: #065f46; border: none; border-left: 4px solid #10b981;">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- Info Kelas --}}
        <div class="row g-3 mb-4">
            <div class="col-12 col-xl-6">
                <div class="card h-100 border-0 overflow-hidden"
                    style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <div class="card-body p-4 d-flex flex-column justify-content-between text-white">
                        <div>
                            <div class="d-flex align-items-start justify-content-between mb-3">
                                <div>
                                    <h4 class="fw-bold mb-1">{{ $classroom->name }}</h4>
                                    <div class="d-flex align-items-center gap-2 opacity-75">
                                        <i class="bi bi-person-circle"></i>
                                        <span>{{ $classroom->teacher->name }}</span>
                                    </div>
                                </div>
                                @if ($isTeacher)
                                    <div class="dropdown">
                                        <button class="btn btn-light btn-sm rounded-circle d-flex justify-content-center"
                                            type="button" data-bs-toggle="dropdown" style="width: 36px; height: 36px;">
                                            <i class="bi bi-three-dots-vertical"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                            <li>
                                                <button type="button" class="dropdown-item" data-bs-toggle="modal"
                                                    data-bs-target="#arsipkan-kelas-modal">
                                                    <i class="bi bi-archive me-2"></i>Arsipkan Kelas
                                                </button>
                                            </li>
                                        </ul>
                                    </div>
                                @endif
                            </div>
                            <p class="mb-0 opacity-75" style="max-width: 500px;">
                                {{ $classroom->description ?: 'Tidak ada deskripsi kelas.' }}
                            </p>
                        </div>
                        <div class="mt-4">
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <div class="d-flex align-items-center gap-2 px-3 py-2 rounded-pill"
                                    style="background: rgba(255,255,255,0.2); cursor: pointer; backdrop-filter: blur(10px);"
                                    onclick="copyCode('{{ $classroom->code }}')" title="Klik untuk salin kode">
                                    <i class="bi bi-key"></i>
                                    <span class="fw-semibold">{{ $classroom->code }}</span>
                                    <i class="bi bi-copy small"></i>
                                </div>
                                <div class="d-flex align-items-center gap-2 px-3 py-2 rounded-pill"
                                    style="background: rgba(255,255,255,0.2);">
                                    <i class="bi bi-people-fill"></i>
                                    <span>{{ $classroom->members_count }} Anggota</span>
                                </div>
                                <div class="d-flex align-items-center gap-2 px-3 py-2 rounded-pill"
                                    style="background: rgba(255,255,255,0.2);">
                                    <i class="bi bi-puzzle-fill"></i>
                                    <span>{{ $classroom->quizzes_count }} Kuis</span>
                                </div>
                                <div class="d-flex align-items-center gap-2 px-3 py-2 rounded-pill"
                                    style="background: rgba(255,255,255,0.2);">
                                    <i class="bi bi-book-fill"></i>
                                    <span>{{ $classroom->materials_count }} Materi</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-xl-6">
                <div class="card h-100 border-0">
                    <div class="card-header bg-transparent border-0 py-3 d-flex align-items-center gap-2">
                        <i class="bi bi-trophy-fill text-warning fs-5"></i>
                        <h6 class="fw-bold mb-0">Leaderboard</h6>
                    </div>
                    <div class="card-body pt-0 overflow-auto" style="height: 280px;">
                        @forelse($leaderboard as $index => $score)
                            <div class="d-flex align-items-center justify-content-between p-3 rounded-3 mb-2"
                                style="background: {{ $index === 0 ? 'linear-gradient(135deg, rgba(255,193,7,0.15), rgba(255,193,7,0.05))' : ($index === 1 ? 'linear-gradient(135deg, rgba(192,192,192,0.15), rgba(192,192,192,0.05))' : ($index === 2 ? 'linear-gradient(135deg, rgba(205,127,50,0.15), rgba(205,127,50,0.05))' : '#f8fafc')) }};">
                                <div class="d-flex align-items-center gap-3">
                                    @if ($score->rank <= 3)
                                        <div class="d-flex align-items-center justify-content-center rounded-circle flex-shrink-0"
                                            style="width: 40px; height: 40px; background: {{ $score->rank === 1 ? 'linear-gradient(135deg, #ffd700, #ffb700)' : ($score->rank === 2 ? 'linear-gradient(135deg, #c0c0c0, #a0a0a0)' : 'linear-gradient(135deg, #cd7f32, #b8690e)') }};">
                                            <i class="bi bi-trophy-fill text-white"></i>
                                        </div>
                                    @else
                                        <div class="d-flex align-items-center justify-content-center rounded-circle bg-light flex-shrink-0"
                                            style="width: 40px; height: 40px;">
                                            <span class="fw-bold text-muted">{{ $score->rank }}</span>
                                        </div>
                                    @endif
                                    <div class="min-w-0">
                                        <span class="fw-semibold d-block text-truncate">
                                            {{ $score->user->name }}
                                            @if ($score->user_id === Auth::id())
                                                <small class="fw-normal">(Kamu)</small>
                                            @endif
                                        </span>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center gap-1 flex-shrink-0">
                                    <i class="bi bi-star-fill text-warning small"></i>
                                    <span class="fw-bold">{{ $score->total_points }}</span>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-5">
                                <i class="bi bi-trophy text-muted" style="font-size: 3rem;"></i>
                                <p class="text-muted mt-3 mb-0">Belum ada data leaderboard</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        {{-- Tabs --}}
        <div>
            <ul class="nav nav-tabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <a class="nav-link {{ ($tab ?? 'postingan') === 'postingan' ? 'active' : '' }}" role="tab"
                        data-bs-toggle="tab" href="#tab-postingan">Postingan</a>
                </li>
                <li class="nav-item" role="presentation">
                    <a class="nav-link {{ ($tab ?? 'postingan') === 'anggota' ? 'active' : '' }}" role="tab"
                        data-bs-toggle="tab" href="#tab-anggota">Anggota</a>
                </li>
            </ul>
            <div class="tab-content">
                {{-- Tab Postingan --}}
                <div id="tab-postingan" class="tab-pane {{ ($tab ?? 'postingan') === 'postingan' ? 'active' : '' }}"
                    role="tabpanel">
                    <div class="py-4">
                        <div class="row mb-4 g-2">
                            <div class="col-12 col-md-6 d-flex align-items-center justify-content-start gap-2">
                                <h4 class="fw-bold mb-0">Postingan</h4>
                                @if ($isTeacher)
                                    <button class="btn btn-primary-soft d-flex gap-1 align-items-center" type="button"
                                        data-bs-target="#pilih-postingan" data-bs-toggle="modal">
                                        <i class="bi bi-plus"></i>Buat
                                    </button>
                                @endif
                            </div>
                            <div class="col-12 col-md-6 d-flex align-items-center">
                                <form action="{{ route('classroom.show', $classroom) }}" method="GET" class="w-100">
                                    <div class="input-group">
                                        <input name="search" class="form-control rounded-start-3 bg-white"
                                            type="text" placeholder="Cari postingan..."
                                            value="{{ $search }}" />
                                        <button class="btn btn-primary-soft text-nowrap rounded-end-3" type="submit">
                                            <i class="bi bi-search"></i>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        @if ($search)
                            <div class="mb-3">
                                <span class="text-muted">Hasil pencarian: <strong>"{{ $search }}"</strong></span>
                                <a href="{{ route('classroom.show', $classroom) }}"
                                    class="btn btn-sm btn-primary-outline ms-2">
                                    <i class="bi bi-x"></i> Reset
                                </a>
                            </div>
                        @endif

                        @forelse($posts as $post)
                            <a class="post-card card text-decoration-none border-0 mb-1"
                                href="{{ route('post.show', [$classroom, $post]) }}">
                                <div class="d-flex align-items-center border-0">
                                    <div class="post-card-body card-body d-flex w-100 justify-content-between">
                                        <div class="d-flex gap-3 align-items-center overflow-hidden">
                                            <div class="d-flex justify-content-center align-items-center flex-shrink-0">
                                                <i class="bi bi-{{ $post->type === 'quiz' ? 'puzzle' : 'book' }} bg-primary-soft text-light rounded-circle fs-4 d-flex align-items-center justify-content-center"
                                                    style="width: 50px; height: 50px;"></i>
                                            </div>
                                            <div class="min-w-0">
                                                <h6 class="fw-bold mb-0 text-truncate">{{ $post->title }}</h6>
                                                <p class="mb-0 text-muted small text-truncate">
                                                    {{ $post->description ?: 'Tidak ada deskripsi' }}</p>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-center align-items-center px-2 flex-shrink-0">
                                            <p class="mb-0 text-muted small text-end">
                                                {{ $post->published_at?->format('H:i') }}</p>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        @empty
                            <div class="text-center text-muted py-5">
                                <i class="bi bi-inbox fs-1"></i>
                                <p class="mb-0 mt-2">Belum ada postingan</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                {{-- Tab Anggota --}}
                <div id="tab-anggota" class="tab-pane {{ ($tab ?? 'postingan') === 'anggota' ? 'active' : '' }}"
                    role="tabpanel">
                    <div class="py-4">
                        <div class="row mb-4 g-2">
                            <div class="col-12 col-md-6 d-flex align-items-center justify-content-start">
                                <h4 class="fw-bold mb-0">Anggota ({{ $members->count() }})</h4>
                            </div>
                            <div class="col-12 col-md-6 d-flex align-items-center">
                                <form action="{{ route('classroom.show', $classroom) }}" method="GET" class="w-100">
                                    <input type="hidden" name="tab" value="anggota">
                                    <div class="input-group">
                                        <input name="search_member" class="form-control bg-white rounded-start-3"
                                            type="text" placeholder="Cari anggota..."
                                            value="{{ $searchMember ?? '' }}" />
                                        <button class="btn btn-primary-soft rounded-end-3 text-nowrap" type="submit">
                                            <i class="bi bi-search"></i>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>

                        @if ($searchMember)
                            <div class="mb-3">
                                <span class="text-muted">Hasil pencarian: <strong>"{{ $searchMember }}"</strong></span>
                                <a href="{{ route('classroom.show', $classroom) }}?tab=anggota"
                                    class="btn btn-sm btn-primary-outline ms-2">
                                    <i class="bi bi-x"></i> Reset
                                </a>
                            </div>
                        @endif

                        @forelse ($members as $member)
                            <div class="card border-0 text-decoration-none mb-1">
                                <div class="d-flex align-items-center border-0">
                                    <div class="card-body d-flex w-100 justify-content-between">
                                        <div class="d-flex gap-3 align-items-center">
                                            <div class="d-flex justify-content-center align-items-center flex-shrink-0">
                                                <img src="{{ \App\Http\Controllers\AccountController::getAvatarUrl($member) }}"
                                                    class="rounded-circle shadow-sm" width="45" height="45"
                                                    style="object-fit: cover;">
                                            </div>
                                            <div class="d-flex flex-column justify-content-center min-w-0">
                                                <h6 class="mb-0 fw-bold text-truncate">{{ $member->name }}
                                                    @if ($member->id === Auth::id())
                                                        <small class="fw-normal">(Kamu)</small>
                                                    @endif
                                                </h6>
                                                <small class="text-muted mb-0">{{ ucfirst($member->pivot->role) }}</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-5 text-muted">
                                <i class="bi bi-people" style="font-size: 3rem;"></i>
                                <p class="mt-3 mb-0">Tidak ada anggota ditemukan</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal Pilih Postingan --}}
    @if ($isTeacher)
        <div id="pilih-postingan" class="modal fade" role="dialog" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="mb-0">Pilih Postingan</h4>
                        <button class="btn-close" type="button" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="d-flex justify-content-center gap-3">
                            <a class="btn btn-primary-soft btn-lg w-100"
                                href="{{ route('classroom.create-material', $classroom) }}">Materi</a>
                            <a class="btn btn-primary-soft btn-lg w-100"
                                href="{{ route('classroom.create-quizzes', $classroom) }}">Kuis</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Modal Konfirmasi Arsipkan Kelas --}}
    @if ($isTeacher)
        <div id="arsipkan-kelas-modal" class="modal fade" role="dialog" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content border-0 overflow-hidden">
                    <div class="modal-body text-center p-4">
                        <div class="d-flex justify-content-center mb-3">
                            <div class="d-flex align-items-center justify-content-center rounded-circle"
                                style="width: 70px; height: 70px; background: linear-gradient(135deg, rgba(255,193,7,0.15), rgba(255,193,7,0.05));">
                                <i class="bi bi-archive-fill fs-2 text-warning"></i>
                            </div>
                        </div>
                        <h5 class="fw-bold mb-2">Arsipkan Kelas?</h5>
                        <p class="text-muted mb-0">Kelas tidak akan muncul di sidebar. Anda dapat membatalkan arsip kapan
                            saja dari menu pengaturan.</p>
                    </div>
                    <div class="modal-footer border-0 pt-0 d-flex gap-2 justify-content-center px-4 pb-4">
                        <button type="button" class="btn btn-light flex-grow-1" data-bs-dismiss="modal">Batal</button>
                        <form action="{{ route('classroom.archive', $classroom) }}" method="POST"
                            class="flex-grow-1 m-0">
                            @csrf
                            <button type="submit" class="btn btn-warning w-100">
                                <i class="bi bi-archive me-1"></i>Ya, Arsipkan
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Toast Container --}}
    <div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 1100;">
        <div id="copy-toast" class="toast align-items-center text-white bg-success border-0" role="alert"
            aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body d-flex align-items-center gap-2">
                    <i class="bi bi-check-circle-fill"></i>
                    <span id="copy-toast-message">Kode berhasil disalin!</span>
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"
                    aria-label="Close"></button>
            </div>
        </div>
    </div>

    <script>
        function copyCode(code) {
            navigator.clipboard.writeText(code).then(() => {
                const toastEl = document.getElementById('copy-toast');
                const messageEl = document.getElementById('copy-toast-message');
                messageEl.textContent = 'Kode kelas berhasil disalin: ' + code;
                const toast = new bootstrap.Toast(toastEl, {
                    delay: 3000
                });
                toast.show();
            });
        }
    </script>
@endsection
