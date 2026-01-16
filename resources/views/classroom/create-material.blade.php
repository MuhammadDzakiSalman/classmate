@extends('layouts.main-layout')
@section('title', 'Buat Materi - ' . $classroom->name)
@section('content')
    <div class="container-fluid p-4">
        {{-- Breadcrumb --}}
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a class="text-decoration-none breadcrumb-primary-soft"
                        href="{{ route('classroom.show', $classroom) }}">{{ $classroom->name }}</a>
                </li>
                <li class="breadcrumb-item active">Buat Materi</li>
            </ol>
        </nav>

        <div class="row gx-3 gy-3">
            <div class="col col-12 col-lg-8">
                <div class="card h-100 rounded-3 overflow-hidden border-0">
                    <div class="card-header bg-white border-0 pt-4 px-4">
                        <h5 class="mb-0"><i class="bi bi-book me-2"></i>Buat Materi Baru</h5>
                    </div>
                    <div class="card-body p-4">
                        @if ($errors->any())
                            <div class="alert alert-danger mb-4"
                                style="background: #fee2e2; color: #991b1b; border: none; border-left: 4px solid #ef4444;">
                                <ul class="mb-0 ps-3">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('material.store', $classroom) }}" method="POST"
                            enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <label for="title" class="form-label">Judul Materi <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('title') is-invalid @enderror"
                                    id="title" name="title" value="{{ old('title') }}"
                                    placeholder="Contoh: Pengenalan Aljabar" required>
                            </div>

                            <div class="mb-3">
                                <label for="file" class="form-label">Lampiran</label>
                                <input type="file" class="form-control @error('file') is-invalid @enderror"
                                    id="file" name="file">
                                <div class="form-text">Format: PDF, DOC, DOCX, PPT, PPTX, XLS, XLSX, JPG, PNG. Maks: 10MB
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="description" class="form-label">Keterangan</label>
                                <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description"
                                    rows="4" placeholder="Tambahkan deskripsi atau instruksi untuk materi ini...">{{ old('description') }}</textarea>
                            </div>

                            <div class="d-flex gap-2">
                                <button type="submit" class="btn btn-primary-soft">
                                    <i class="bi bi-send me-1"></i>Posting Materi
                                </button>
                                <a href="{{ route('classroom.show', $classroom) }}" class="btn btn-light">
                                    Batal
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Info Panel --}}
            <div class="col col-12 col-lg-4">
                <div class="card border-0 rounded-3">
                    <div class="card-body p-4">
                        <h6 class="text-muted mb-3"><i class="bi bi-info-circle me-2"></i>Tips Membuat Materi</h6>
                        <ul class="mb-0 ps-3" style="color: #64748b; font-size: 0.9rem;">
                            <li class="mb-2">Gunakan judul yang jelas dan deskriptif</li>
                            <li class="mb-2">Sertakan deskripsi untuk membantu siswa memahami isi materi</li>
                            <li class="mb-2">Format file yang didukung: PDF, Word, PowerPoint, Excel, dan gambar</li>
                            <li>Ukuran file maksimal 10MB</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
