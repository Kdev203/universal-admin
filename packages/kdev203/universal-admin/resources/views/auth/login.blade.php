<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign in · {{ config('universal-admin.name') }}</title>

    <script>
        document.documentElement.setAttribute('data-bs-theme', localStorage.getItem('ua-theme') || 'light');
    </script>

    @php($assets = asset('vendor/universal-admin'))
    <link href="{{ $assets }}/libs/bootstrap/bootstrap.min.css" rel="stylesheet">
    <link href="{{ $assets }}/libs/bootstrap-icons/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ $assets }}/css/admin.css" rel="stylesheet">
</head>
<body class="ua-auth">
    <main class="ua-auth-card card">
        <div class="card-body p-4 p-sm-5">
            <div class="text-center mb-4">
                <span class="ua-brand-icon mx-auto mb-3 text-white"><i class="bi bi-grid-1x2-fill"></i></span>
                <h1 class="h4 fw-bold mb-1">Welcome back</h1>
                <p class="text-body-secondary mb-0">Sign in to {{ config('universal-admin.name') }}</p>
            </div>

            <form method="POST" action="{{ route('universal-admin.login.store') }}" novalidate>
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label fw-medium">Email</label>
                    <div class="input-group has-validation">
                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                               class="form-control @error('email') is-invalid @enderror"
                               placeholder="you@example.com" autocomplete="email" required autofocus>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label fw-medium">Password</label>
                    <div class="input-group has-validation">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" id="password" name="password"
                               class="form-control @error('password') is-invalid @enderror"
                               placeholder="Enter your password" autocomplete="current-password" required>
                        <button class="btn btn-outline-secondary" type="button" id="togglePassword" aria-label="Show password">
                            <i class="bi bi-eye"></i>
                        </button>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember" value="1">
                    <label class="form-check-label" for="remember">Remember me</label>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                    Sign in <i class="bi bi-arrow-right ms-1"></i>
                </button>
            </form>
        </div>
    </main>

    <script>
        (function () {
            var btn = document.getElementById('togglePassword');
            var input = document.getElementById('password');
            btn.addEventListener('click', function () {
                var show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                btn.querySelector('i').className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
            });
        })();
    </script>
</body>
</html>