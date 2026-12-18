<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">JobFinder Bandung</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            @auth
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active fw-semibold' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('lowongan*') ? 'active fw-semibold' : '' }}" href="{{ route('lowongan.index') }}">Lowongan</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('lamaran*') ? 'active fw-semibold' : '' }}" href="{{ route('lamaran.index') }}">Lamaran</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('profile') ? 'active fw-semibold' : '' }}" href="{{ route('profile') }}">Profile</a>
                </li>
            </ul>
            <div class="d-flex align-items-center gap-2">
                <button type="button" id="themeToggle" class="btn btn-sm btn-outline-light" title="Ganti Mode Terang/Gelap">
                    🌓 Mode
                </button>
                <span class="badge bg-light text-primary text-uppercase">{{ Auth::user()->role }}</span>
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-danger">Logout</button>
                </form>
            </div>
            @else
            <ul class="navbar-nav ms-auto align-items-center gap-2">
                <li class="nav-item">
                    <button type="button" id="themeToggle" class="btn btn-sm btn-outline-light">🌓 Mode</button>
                </li>
                <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">Register</a></li>
            </ul>
            @endauth
        </div>
    </div>
</nav>