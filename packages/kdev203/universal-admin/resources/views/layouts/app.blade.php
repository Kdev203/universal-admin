<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') · {{ config('universal-admin.name') }}</title>

    {{-- Theme flash se bachne ke liye pehle hi set karte hain --}}
    <script>
        document.documentElement.setAttribute('data-bs-theme', localStorage.getItem('ua-theme') || 'light');
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('vendor/universal-admin/css/admin.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>
    <div class="ua-wrapper">
        @include('universal-admin::partials.sidebar')
        <div class="ua-backdrop" data-ua-toggle="sidebar"></div>

        <div class="ua-main">
            @include('universal-admin::partials.topbar')

            <main class="ua-content">
                @yield('content')
            </main>

            <footer class="ua-footer">
                <span>&copy; {{ date('Y') }} {{ config('universal-admin.name') }}</span>
                <span class="text-body-secondary">Built with Laravel {{ app()->version() }}</span>
            </footer>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('vendor/universal-admin/js/admin.js') }}"></script>
    @stack('scripts')
</body>
</html>