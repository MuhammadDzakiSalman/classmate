@extends('layouts.main-layout')
@section('title', 'Akun')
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

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert"
                style="background: #fee2e2; color: #991b1b; border: none; border-left: 4px solid #ef4444;">
                <i class="bi bi-x-circle me-2"></i>
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        {{-- Avatar --}}
        <div class="col col-12">
            <div class="text-center py-4">
                <img class="rounded-circle shadow-sm" id="avatarPreview"
                    src="{{ \App\Http\Controllers\AccountController::getAvatarUrl($user) }}" width="150" height="150"
                    style="object-fit: cover;" />
            </div>
        </div>

        {{-- Profil Pengguna --}}
        <h5>Profil Pengguna</h5>
        <div class="card border-0 p-4 mb-4">
            <form action="{{ route('account.update-profile') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col col-12 col-xl-6">
                        <label class="col-form-label w-100">
                            Foto Profil
                            <input class="form-control" type="file" name="avatar" accept="image/*"
                                onchange="previewAvatar(this)" />
                        </label>
                    </div>
                    <div class="col-xl-6">
                        <label class="col-form-label w-100">
                            Telepon
                            <input class="form-control" type="text" name="phone"
                                value="{{ old('phone', $user->phone) }}" placeholder="08xxxxxxxxxx" />
                        </label>
                    </div>
                    <div class="col-xl-6">
                        <label class="col-form-label w-100">
                            Nama Pengguna
                            <input class="form-control" type="text" name="name" value="{{ old('name', $user->name) }}"
                                required />
                        </label>
                    </div>
                    <div class="col-xl-6">
                        <label class="col-form-label w-100">
                            Email
                            <input class="form-control" type="email" value="{{ $user->email }}" disabled
                                style="background: #f3f4f6;" />
                            <small class="text-muted">Email tidak dapat diubah</small>
                        </label>
                    </div>
                    <div class="col col-12 d-flex gap-2 mt-3">
                        <button type="submit" class="btn btn-primary-soft px-4">
                            <i class="bi bi-check-lg me-1"></i>Simpan Profil
                        </button>
                    </div>
                </div>
            </form>
        </div>

        {{-- Ubah Password --}}
        <h5>Ubah Password</h5>
        <div class="card border-0 p-4 mb-4">
            <form action="{{ route('account.update-password') }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row">
                    @if ($user->password)
                        <div class="col-12 col-lg-12 col-xl-4">
                            <label class="col-form-label w-100">
                                Password Saat Ini
                                <input class="form-control" type="password" name="current_password" required />
                            </label>
                        </div>
                    @endif
                    <div class="col-12 col-lg-12 col-xl-4">
                        <label class="col-form-label w-100">
                            Password Baru
                            <input class="form-control" type="password" name="password" required />
                        </label>
                    </div>
                    <div class="col-lg-12 col-xl-4">
                        <label class="col-form-label w-100">
                            Konfirmasi Password Baru
                            <input class="form-control" type="password" name="password_confirmation" required />
                        </label>
                    </div>
                </div>
                <div class="col col-12 d-flex gap-2 mt-3">
                    <button type="submit" class="btn btn-primary-soft px-4">
                        <i class="bi bi-key me-1"></i>Ubah Password
                    </button>
                </div>
            </form>
        </div>

        {{-- Logout --}}
        <h5>Keluar</h5>
        <div class="card border-0 p-4 mb-4">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-danger px-4">
                    <i class="bi bi-box-arrow-right me-1"></i>Logout
                </button>
            </form>
        </div>
    </div>

    <script>
        function previewAvatar(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('avatarPreview').src = e.target.result;
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
@endsection
