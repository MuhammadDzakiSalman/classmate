<nav id="sidebar">
    <div class="sidebar-header">
        <i class="bi bi-person-workspace"></i>
        <span>CLASSMATE</span>
    </div>
    <ul class="nav flex-column">
        <li class="nav-label">
            <span>MENU</span>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ Route::is('home') ? 'active' : '' }}" href="{{ route('home') }}"><i
                    class="bi bi-grid-1x2"></i>
                <span>{{ auth()->user()->isTeacher() ? 'Dashboard' : 'Home' }}</span></a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ Route::is('post.index') ? 'active' : '' }}" href="{{ route('post.index') }}"><i
                    class="bi bi-folder"></i>
                <span>Postingan</span></a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ Route::is('archive.index') ? 'active' : '' }}" href="{{ route('archive.index') }}"><i
                    class="bi bi-archive"></i> <span>Arsip</span></a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ Route::is('account.index') ? 'active' : '' }}" href="{{ route('account.index') }}"><i
                    class="bi bi-person-circle"></i>
                <span>Akun</span></a>
        </li>
        <li class="nav-label">
            <span>KELAS</span>
        </li>

        @php
            $userClassrooms = \App\Http\Controllers\ClassroomController::getUserClassrooms();
        @endphp

        @forelse($userClassrooms as $class)
            @php
                $currentClassroom = request()->route('classroom');
                $isActive = $currentClassroom && $currentClassroom->slug === $class->slug;
            @endphp
            <li class="nav-item">
                <a class="nav-link {{ $isActive ? 'active' : '' }}" href="{{ route('classroom.show', $class) }}">
                    <div class="class-info">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode(substr($class->name, 0, 1)) }}&background=6366f1&color=fff"
                            class="class-avatar shadow-sm">
                        <div class="class-details">
                            <h6>{{ Str::limit($class->name, 15) }}</h6>
                            <small>{{ Str::limit($class->teacher->name, 15) }}</small>
                        </div>
                    </div>
                </a>
            </li>
        @empty
            <li class="nav-item empty-class-notice">
                <div class="text-center text-muted p-3 bg-warning-subtle mx-3 border border-warning rounded-3">
                    <small>Belum ada kelas.<br>
                        @if (auth()->user()->isTeacher())
                            Klik "Buat Kelas" untuk membuat kelas baru.
                        @else
                            Klik "Gabung Kelas" untuk bergabung.
                        @endif
                    </small>
                </div>
            </li>
        @endforelse
    </ul>
</nav>
