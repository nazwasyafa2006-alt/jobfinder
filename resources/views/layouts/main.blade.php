<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'JobFinder Bandung')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { min-height: 100vh; display: flex; flex-direction: column; }
        main { flex: 1; }
        #globalLoader {
            display: none; position: fixed; inset: 0;
            background: rgba(0, 0, 0, 0.45); z-index: 9999;
            align-items: center; justify-content: center;
        }
    </style>
</head>
<body>
    <div id="globalLoader">
        <div class="text-center text-white">
            <div class="spinner-border text-light mb-2" role="status"></div>
            <div class="fw-semibold">Memproses data...</div>
        </div>
    </div>

    <header class="bg-body-tertiary border-bottom py-2">
        <div class="container d-flex justify-content-between align-items-center">
            <span class="fw-semibold text-primary">JobFinder – Portal Lowongan Kerja Kabupaten Bandung</span>
            <small class="text-muted d-none d-md-inline">Dinas Tenaga Kerja Kabupaten Bandung</small>
        </div>
    </header>

    @include('partials.navbar')

    <main class="container my-4">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-body-tertiary border-top py-3 mt-auto">
        <div class="container text-center text-muted small">
            © 2025 JobFinder Bandung
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Mode Terang / Gelap (tersimpan di localStorage)
        const htmlEl = document.documentElement;
        const savedTheme = localStorage.getItem('jobfinder_theme') || 'light';
        htmlEl.setAttribute('data-bs-theme', savedTheme);

        $('#themeToggle').on('click', function () {
            const current = htmlEl.getAttribute('data-bs-theme');
            const next = current === 'light' ? 'dark' : 'light';
            htmlEl.setAttribute('data-bs-theme', next);
            localStorage.setItem('jobfinder_theme', next);
        });

        // Tampilkan loading otomatis saat form non-AJAX disubmit
        $('form:not(.ajax-form)').on('submit', function () {
            $('#globalLoader').css('display', 'flex');
        });
    </script>
    @stack('scripts')
</body>
</html>