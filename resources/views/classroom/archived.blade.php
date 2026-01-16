@extends('layouts.main-layout')
@section('title', 'Kelas Diarsipkan')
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

        <div class="d-flex align-items-center mb-4">
            <h4 class="fw-bold mb-0">
                <i class="bi bi-archive me-2"></i>Kelas Diarsipkan
            </h4>
        </div>

        @if ($classrooms->isEmpty())
            <div class="card border-0">
                <div class="card-body text-center py-5">
                    <i class="bi bi-archive text-muted" style="font-size: 4rem;"></i>
                    <h5 class="mt-3">Tidak ada kelas yang diarsipkan</h5>
                    <p class="text-muted">Kelas yang diarsipkan akan muncul di sini.</p>
                </div>
            </div>
        @else
            <div class="row g-3">
                @foreach ($classrooms as $classroom)
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="card border-0 h-100">
                            <div class="card-body">
                                <div class="d-flex align-items-start justify-content-between">
                                    <div>
                                        <h5 class="fw-bold mb-0">{{ $classroom->name }}</h5>
                                        <p class="text-muted small">{{ $classroom->teacher->name }}</p>
                                    </div>
                                    <span class="badge bg-secondary">Diarsipkan</span>
                                </div>
                                <p class="text-muted small mb-3">
                                    {{ $classroom->description ?: 'Tidak ada deskripsi.' }}</p>
                                <div class="d-flex align-items-center gap-3 mb-3 text-muted small">
                                    <span><i class="bi bi-people me-1"></i>{{ $classroom->members_count }}</span>
                                    <span><i class="bi bi-puzzle me-1"></i>{{ $classroom->quizzes_count }}</span>
                                    <span><i class="bi bi-book me-1"></i>{{ $classroom->materials_count }}</span>
                                </div>
                                <form action="{{ route('classroom.unarchive', $classroom) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-primary-soft w-100">
                                        <i class="bi bi-arrow-counterclockwise me-1"></i>Aktifkan Kembali
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection
