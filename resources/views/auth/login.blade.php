<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In | MAMC</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/theme.css') }}?v={{ filemtime(public_path('css/theme.css')) }}">

    <link rel="stylesheet" href="{{ asset('css/auth.css') }}?v={{ filemtime(public_path('css/auth.css')) }}">
</head>
<body>
    <div class="auth-wrapper">
        <!-- Left Brand Panel -->
        <aside class="auth-brand-panel">
            <div>
                <span class="auth-brand-badge">UTeM &bull; CODL</span>
            </div>

            <div class="my-4">
                <h1 class="auth-brand-title">MAMC</h1>
                <p class="fs-5 text-white-50 mb-0">
                    Micro-Credential Application &amp; Management System
                </p>
                <div class="auth-brand-accent"></div>

                <ul class="auth-feature-list">
                    <li><i class="bi bi-file-earmark-text"></i> Prepare and submit UMC, SAMC, and MCE proposals</li>
                    <li><i class="bi bi-clipboard-check"></i> Track academic &amp; technical review status with CODL</li>
                    <li><i class="bi bi-clock-history"></i> Manage revisions, versions, and approval records</li>
                </ul>
            </div>
        </aside>

        <!-- Right Form Panel -->
        <main class="auth-form-panel">
            <div class="auth-top-bar">
                <a href="{{ Route::has('home') ? route('home') : url('/') }}"
                   class="text-decoration-none text-secondary small fw-semibold">
                    <i class="bi bi-arrow-left me-1"></i>Back to Home
                </a>
            </div>

            <div class="auth-form-card">
                <h2 class="h3 fw-bold mb-1" style="color: #173762;">Sign In</h2>
                <p class="text-muted mb-4">To access your MAMC workspace.</p>

                @if (session('status'))
                    <div class="alert alert-success small" role="alert">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Email Address</label>
                        <input
                            type="email"
                            name="email"
                            id="email"
                            class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email') }}"
                            placeholder="name@utem.edu.my"
                            required
                            autofocus
                            autocomplete="email"
                        >
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold">Password</label>
                        <div class="input-group">
                            <input
                                type="password"
                                name="password"
                                id="password"
                                class="form-control @error('password') is-invalid @enderror"
                                placeholder="Enter your password"
                                required
                                autocomplete="current-password"
                            >
                            <button
                                type="button"
                                class="btn btn-outline-secondary toggle-password"
                                data-target="password"
                                aria-label="Show password"
                            >
                                <i class="bi bi-eye"></i>
                            </button>
                            @error('password')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember" @checked(old('remember'))>
                            <label class="form-check-label small" for="remember">
                                Remember Me
                            </label>
                        </div>

                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="small text-decoration-none fw-medium">
                                Forgot Password?
                            </a>
                        @endif
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        Sign In
                    </button>
                </form>

                <p class="text-center text-muted small mt-4 mb-0">
                    Don't have an account?
                    <a href="{{ route('register') }}" class="fw-semibold text-decoration-none">Register here</a>
                </p>
            </div>
        </main>
    </div>

    <footer class="auth-page-footer">
        &copy; {{ date('Y') }} Universiti Teknikal Malaysia Melaka &bull; Centre For Open and Distance Learning
    </footer>

    <script>
        document.querySelectorAll('.toggle-password').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const input = document.getElementById(this.dataset.target);
                const icon = this.querySelector('i');
                if (!input) return;

                const isPassword = input.type === 'password';
                input.type = isPassword ? 'text' : 'password';
                icon.classList.toggle('bi-eye', !isPassword);
                icon.classList.toggle('bi-eye-slash', isPassword);
                this.setAttribute('aria-label', isPassword ? 'Hide password' : 'Show password');
            });
        });
    </script>
</body>
</html>