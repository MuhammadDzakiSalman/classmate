@extends('layouts.main-layout')
@section('title', 'Postingan')
@section('content')
    <div class="container-fluid p-4">
        <div class="d-flex align-items-center mb-4">
            <h4 class="fw-bold mb-0">
                <i class="bi bi-folder me-2"></i>Semua Postingan
            </h4>
        </div>

        <div>
            <ul class="nav nav-tabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <a class="nav-link {{ $tab === 'material' ? 'active' : '' }}" role="tab" data-bs-toggle="tab"
                        href="#tab-material" onclick="updateTab('material')">
                        <i class="bi bi-book"></i>Materi
                        <span class="ms-1">{{ $materials->total() }}</span>
                    </a>
                </li>
                <li class="nav-item" role="presentation">
                    <a class="nav-link {{ $tab === 'quiz' ? 'active' : '' }}" role="tab" data-bs-toggle="tab"
                        href="#tab-quiz" onclick="updateTab('quiz')">
                        <i class="bi bi-puzzle"></i>Kuis
                        <span class="ms-1">{{ $quizzes->total() }}</span>
                    </a>
                </li>
            </ul>

            <div class="row mt-3 g-2">
                <div class="col-12">
                    <form action="{{ route('post.index') }}" method="GET">
                        <input type="hidden" name="tab" id="tabInput" value="{{ $tab }}">
                        <div class="input-group">
                            <input name="search" class="form-control bg-white rounded-start-3" type="text"
                                placeholder="Cari postingan..." value="{{ $search }}" />
                            <button class="btn btn-primary-soft text-nowrap rounded-end-3" type="submit">
                                <i class="bi bi-search"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            @if ($search)
                <div class="mt-3">
                    <span class="text-muted">Hasil pencarian untuk: <strong>"{{ $search }}"</strong></span>
                    <a href="{{ route('post.index', ['tab' => $tab]) }}" class="btn btn-sm btn-primary-outline ms-2">
                        <i class="bi bi-x"></i> Reset
                    </a>
                </div>
            @endif

            <div class="tab-content">
                {{-- Tab Materi --}}
                <div id="tab-material" class="tab-pane {{ $tab === 'material' ? 'active' : '' }}" role="tabpanel">
                    <div class="py-4">
                        @forelse($materials as $post)
                            <a class="post-card text-decoration-none d-block mb-2"
                                href="{{ route('post.show', [$post->classroom, $post]) }}">
                                <div class="card d-flex align-items-center border-0">
                                    <div class="post-card-body card-body d-flex w-100 justify-content-between">
                                        <div class="d-flex gap-3 align-items-center overflow-hidden">
                                            <div class="d-flex justify-content-center align-items-center flex-shrink-0">
                                                <i class="bi bi-book bg-primary-soft text-light rounded-circle fs-4 d-flex align-items-center justify-content-center"
                                                    style="width: 50px; height: 50px;"></i>
                                            </div>
                                            <div class="min-w-0">
                                                <h6 class="mb-0 fw-bold text-truncate">{{ $post->title }}</h6>
                                                <small
                                                    class="text-muted text-truncate d-block">{{ $post->classroom->name }} •
                                                    {{ $post->user->name }}</small>
                                                @if ($post->description)
                                                    <p class="mb-0 text-muted small mt-1 text-truncate">
                                                        {{ $post->description }}</p>
                                                @endif
                                            </div>
                                        </div>
                                        <div
                                            class="d-flex flex-column align-items-end justify-content-center text-muted small">
                                            <span class="text-end">{{ $post->published_at->format('d M Y') }}</span>
                                            <span class="text-end">{{ $post->published_at->format('H:i') }}</span>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        @empty
                            <div class="text-center py-5">
                                <i class="bi bi-book text-muted" style="font-size: 3rem;"></i>
                                <p class="text-muted mt-2">Belum ada materi.</p>
                            </div>
                        @endforelse

                        @if ($materials->hasMorePages())
                            <div class="text-center mt-3">
                                <a href="{{ $materials->appends(['search' => $search, 'tab' => 'material', 'quiz_page' => request('quiz_page')])->nextPageUrl() }}"
                                    class="btn btn-primary-outline">
                                    <i class="bi bi-arrow-down me-1"></i>Tampilkan Lainnya
                                </a>
                            </div>
                        @endif

                        @if ($materials->currentPage() > 1)
                            <div class="text-muted small text-center mt-2">
                                Menampilkan {{ $materials->firstItem() }} - {{ $materials->lastItem() }} dari
                                {{ $materials->total() }} materi
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Tab Kuis --}}
                <div id="tab-quiz" class="tab-pane {{ $tab === 'quiz' ? 'active' : '' }}" role="tabpanel">
                    <div class="py-4">
                        @forelse($quizzes as $post)
                            <a class="post-card text-decoration-none d-block mb-2"
                                href="{{ route('post.show', [$post->classroom, $post]) }}">
                                <div class="card d-flex align-items-center border-0">
                                    <div class="post-card-body card-body d-flex w-100 justify-content-between">
                                        <div class="d-flex gap-3 align-items-center overflow-hidden">
                                            <div class="d-flex justify-content-center align-items-center flex-shrink-0">
                                                <i class="bi bi-puzzle bg-primary-soft text-light rounded-circle fs-4 d-flex align-items-center justify-content-center"
                                                    style="width: 50px; height: 50px;"></i>
                                            </div>
                                            <div class="min-w-0">
                                                <h6 class="mb-0 fw-bold text-truncate">{{ $post->title }}</h6>
                                                <small
                                                    class="text-muted text-truncate d-block">{{ $post->classroom->name }} •
                                                    {{ $post->user->name }}</small>
                                                @if ($post->quiz)
                                                    <div class="d-flex gap-2 mt-1">
                                                        @if ($post->quiz->questions_count ?? $post->quiz->questions->count())
                                                            <span class="badge bg-light text-dark">
                                                                <i
                                                                    class="bi bi-list-ol me-1"></i>{{ $post->quiz->questions->count() }}
                                                                Soal
                                                            </span>
                                                        @endif
                                                        @if ($post->quiz->deadline && !$post->quiz->isExpired())
                                                            <span class="badge bg-warning text-dark">
                                                                <i
                                                                    class="bi bi-clock me-1"></i>{{ $post->quiz->deadline->format('d M Y') }}
                                                            </span>
                                                        @elseif($post->quiz->deadline && $post->quiz->isExpired())
                                                            <span class="badge bg-danger">Berakhir</span>
                                                        @endif
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                        <div
                                            class="d-flex flex-column align-items-end justify-content-center text-muted small text-end">
                                            <span>{{ $post->published_at->format('d M Y') }}</span>
                                            <span>{{ $post->published_at->format('H:i') }}</span>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        @empty
                            <div class="text-center py-5">
                                <i class="bi bi-puzzle text-muted" style="font-size: 3rem;"></i>
                                <p class="text-muted mt-2">Belum ada kuis.</p>
                            </div>
                        @endforelse

                        @if ($quizzes->hasMorePages())
                            <div class="text-center mt-3">
                                <a href="{{ $quizzes->appends(['search' => $search, 'tab' => 'quiz', 'material_page' => request('material_page')])->nextPageUrl() }}"
                                    class="btn btn-primary-outline">
                                    <i class="bi bi-arrow-down me-1"></i>Tampilkan Lainnya
                                </a>
                            </div>
                        @endif

                        @if ($quizzes->currentPage() > 1)
                            <div class="text-muted small text-center mt-2">
                                Menampilkan {{ $quizzes->firstItem() }} - {{ $quizzes->lastItem() }} dari
                                {{ $quizzes->total() }} kuis
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function updateTab(tab) {
            document.getElementById('tabInput').value = tab;
        }
    </script>
@endsection
