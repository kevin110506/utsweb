<header>
    <nav class="navbar navbar-expand-lg navbar-main sticky-top py-3">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
                <div class="bg-primary text-white rounded d-flex justify-content-center align-items-center me-2" style="width: 35px; height: 35px;">
                    <i class="bi bi-mortarboard-fill fs-5"></i>
                </div>
                <span>ACADEMIC</span>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0 gap-2">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('mahasiswa*') ? 'active' : '' }}" href="{{ route('mahasiswa.index') }}">Data Mahasiswa</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('dosen*') ? 'active' : '' }}" href="{{ route('dosen.index') }}">Data Dosen</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</header>