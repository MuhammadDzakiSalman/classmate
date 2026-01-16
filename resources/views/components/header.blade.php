<nav class="top-navbar d-flex justify-content-between align-items-center">
    <div class="d-flex align-items-center gap-3">
        <button type="button" id="sidebarToggle" class="btn-toggle">
            <i class="bi bi-list fs-5"></i>
        </button>
        {{-- <h5 class="mb-0 fw-semibold d-none d-sm-block">Akun</h5> --}}
    </div>

    <div class="d-flex align-items-center gap-3">
        @if (Route::is('classroom.index') ||
                Route::is('account.index') ||
                Route::is('archive.index') ||
                Route::is('post.index') ||
                Route::is('classroom.index'))
            <button class="btn btn-primary-soft d-flex align-items-center gap-2" data-bs-toggle="modal"
                data-bs-target="#createClassroomModal">
                <i class="bi bi-plus-lg"></i>
                <span
                    class="d-none d-md-inline">{{ auth()->user()->isTeacher() ? 'Buat Kelas' : 'Gabung Kelas' }}</span>
            </button>
        @endif
        @if (Route::is('classroom.create-quizzes'))
            <button class="btn btn-primary-soft d-flex align-items-center gap-2" onclick="saveQuiz()">
                <i class="bi bi-check-lg"></i> <span class="d-none d-md-inline">Simpan Kuis</span>
            </button>
        @endif
        <div class="vr mx-2 d-none d-md-block"></div>
        <img src="{{ \App\Http\Controllers\AccountController::getAvatarUrl(auth()->user()) }}"
            class="rounded-circle shadow-sm" width="35" style="cursor: pointer;">
    </div>
</nav>
