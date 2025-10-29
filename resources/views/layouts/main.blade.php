<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - SanberBook</title>

    {{-- CSS (Pastikan folder assets/css ada di public) --}}
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/styles.min.css') }}">
</head>
<body>

    {{-- Navbar --}}
    <header class="p-3 bg-light border-bottom">
        <div class="container d-flex justify-content-between align-items-center">
            <h3 class="m-0"><a href="/" class="text-decoration-none text-dark">SanberBook</a></h3>
            <nav>
                <a href="/" class="me-3 text-dark">Home</a>
                <a href="/register" class="text-dark">Register</a>
            </nav>
        </div>
    </header>

    {{-- Konten Halaman --}}
    <main class="container py-4">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="text-center py-4 border-top text-muted">
        &copy; 2025 SanberBook - All Rights Reserved
    </footer>

    {{-- JS --}}
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
