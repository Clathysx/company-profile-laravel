<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>PT Pippeline Technologies Indonesia</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/">Pippeline</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link {{ request()->is('/') ? 'active fw-bold' : '' }}" href="/">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->is('about') ? 'active fw-bold' : '' }}" href="/about">About</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->is('service') ? 'active fw-bold' : '' }}" href="/service">Service</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->is('news*') ? 'active fw-bold' : '' }}" href="/news">News</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link {{ request()->is('gallery') ? 'active fw-bold' : '' }}" href="/gallery">Gallery</a>
                </li>

                <li class="nav-item ms-lg-3">
                    <a class="btn btn-outline-light btn-sm" href="/login">Login Admin</a>
                </li>

            </ul>
        </div>
    </div>
</nav>

<div class="container mt-5">
    @yield('content')
</div>

<footer class="footer mt-5">
    <div class="container text-center">
        <p class="mb-1">© 2026 PT Pippeline Technologies Indonesia</p>
        <small>Creative Image & Video Editing Company</small>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>