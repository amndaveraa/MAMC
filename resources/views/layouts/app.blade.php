<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard') | MAMC</title>

    <!-- Bootstrap CSS -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet">

    <!-- MAMC Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/mamc.css') }}">

    <link rel="stylesheet" href="{{ asset('css/application-form.css') }}">

    @stack('styles')
    <link rel="stylesheet" href="{{ asset('css/theme.css') }}?v={{ filemtime(public_path('css/theme.css')) }}">
</head>

<body>

<div class="mamc-wrapper">

    @include('partials.sidebar')

    <button
        type="button"
        class="sidebar-overlay"
        id="sidebarOverlay"
        aria-label="Close navigation">
    </button>

    <div class="mamc-main">

        @include('partials.header')

        <main class="mamc-content" id="mainContent">

            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"
                        aria-label="Close">
                    </button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    {{ session('error') }}

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"
                        aria-label="Close">
                    </button>
                </div>
            @endif

            @yield('content')

        </main>

        <footer class="mamc-footer">
            &copy; {{ date('Y') }}
            Universiti Teknikal Malaysia Melaka (UTeM).

            <span class="d-block d-md-inline">
                Micro-Credential Application &amp; Management System.
            </span>
        </footer>

    </div>

</div>

<!-- Bootstrap JavaScript -->
<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
</script>

<!-- Responsive Sidebar -->
<script>
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebarOverlay = document.getElementById('sidebarOverlay');

    function setSidebar(open) {
        document.body.classList.toggle('sidebar-open', open);

        sidebarToggle.setAttribute(
            'aria-expanded',
            String(open)
        );
    }

    sidebarToggle.addEventListener('click', function () {
        setSidebar(
            !document.body.classList.contains('sidebar-open')
        );
    });

    sidebarOverlay.addEventListener('click', function () {
        setSidebar(false);
        sidebarToggle.focus();
    });

    document.addEventListener('keydown', function (event) {
        if (
            event.key === 'Escape' &&
            document.body.classList.contains('sidebar-open')
        ) {
            setSidebar(false);
            sidebarToggle.focus();
        }
    });

    window.addEventListener('resize', function () {
        if (window.innerWidth >= 992) {
            setSidebar(false);
        }
    });
</script>

@stack('scripts')

</body>
</html>
