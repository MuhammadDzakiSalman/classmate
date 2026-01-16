<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Classmate | @yield('title')</title>
    <link rel="icon" href="{{ asset('assets/img/mortarboard.svg') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Grandstander:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/styles.css') }}">
</head>

<body>

    <div id="wrapper">
        @include('components.sidebar')

        <div id="content">
            @include('components.header')

            @yield('content')
        </div>
    </div>

    <div class="modal fade" id="createClassroomModal" tabindex="-1" aria-labelledby="createClassroomModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="createClassroomModalLabel">
                        {{ auth()->user()->isTeacher() ? 'Buat Kelas' : 'Gabung Kelas' }}
                    </h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                @if (auth()->user()->isTeacher())
                    <form action="{{ route('classroom.store') }}" method="POST">
                        @csrf
                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="className" class="form-label">Nama Kelas</label>
                                <input type="text" class="form-control" name="name" id="className"
                                    placeholder="Contoh: Matematika Kelas 10" required>
                            </div>
                            <div class="mb-3">
                                <label for="classDescription" class="form-label">Deskripsi Kelas (Opsional)</label>
                                <textarea class="form-control" name="description" id="classDescription" rows="3"
                                    placeholder="Deskripsi singkat tentang kelas ini..."></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary-soft">Buat Kelas</button>
                        </div>
                    </form>
                @else
                    <form action="{{ route('classroom.join') }}" method="POST">
                        @csrf
                        <div class="modal-body">
                            <div class="mb-3">
                                <label for="classCode" class="form-label">Kode Kelas</label>
                                <input type="text" class="form-control fw-normal" name="code" id="classCode"
                                    placeholder="Contoh: ABC123" maxlength="6"
                                    style="letter-spacing: 2px; font-weight: bold;" required>
                                <div class="form-text">Minta kode kelas dari guru Anda.</div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary-soft">Gabung Kelas</button>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('assets/js/sidebar.js') }}"></script>
</body>

</html>
