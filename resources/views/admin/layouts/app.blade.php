<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Admin Company Profile</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        .card {
            transition: .25s;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,.15) !important;
        }

        .nav-link {
            transition: .2s;
        }

        .nav-link:hover {
            background: #0d6efd;
            padding-left: 22px;
        }
    </style>
</head>

<body style="background-color: #f4f6f9;">

<div class="d-flex">

    <div class="bg-dark text-white p-3" style="width: 260px; min-height: 100vh;">
        <h4 class="mb-1">Admin Panel</h4>
        <small class="text-secondary">Company Profile</small>

        <hr class="border-secondary">

        <ul class="nav flex-column mt-3">

            <li class="nav-item mb-2">
                <a href="/admin/dashboard" class="nav-link text-white rounded {{ request()->is('admin/dashboard') ? 'bg-primary' : '' }}">
                    <i class="bi bi-speedometer2 me-2"></i> Dashboard
                </a>
            </li>

            <li class="nav-item mb-2">
                <a href="/admin/news" class="nav-link text-white rounded {{ request()->is('admin/news*') ? 'bg-primary' : '' }}">
                    <i class="bi bi-newspaper me-2"></i> Kelola News
                </a>
            </li>

            <li class="nav-item mb-2">
                <a href="/admin/services" class="nav-link text-white rounded {{ request()->is('admin/services*') ? 'bg-primary' : '' }}">
                    <i class="bi bi-gear me-2"></i> Kelola Service
                </a>
            </li>

            <li class="nav-item mb-2">
                <a href="/admin/galleries" class="nav-link text-white rounded {{ request()->is('admin/galleries*') ? 'bg-primary' : '' }}">
                    <i class="bi bi-images me-2"></i> Kelola Gallery
                </a>
            </li>

            <li class="nav-item mb-2">
                <a href="/admin/profiles" class="nav-link text-white rounded {{ request()->is('admin/profiles*') ? 'bg-primary' : '' }}">
                    <i class="bi bi-building me-2"></i> Kelola Profile
                </a>
            </li>

            <li class="nav-item mt-4">
                <a href="/" class="btn btn-outline-light w-100 mb-2">
                    <i class="bi bi-globe me-2"></i> Lihat Website
                </a>

                <a href="/logout" class="btn btn-danger w-100">
                    <i class="bi bi-box-arrow-right me-2"></i> Logout
                </a>
            </li>

        </ul>
    </div>

    <div class="flex-grow-1 d-flex flex-column">

        <nav class="navbar bg-white shadow-sm px-4">
            <span class="navbar-brand mb-0 h5">Backend Administrator</span>
            <span class="text-muted">Login sebagai: {{ session('admin_name') }}</span>
        </nav>

        <main class="p-4 flex-grow-1">
            @yield('content')
        </main>

        <footer class="text-center py-3 text-muted border-top bg-white">
            © 2026 PT Pippeline Technologies Indonesia | Admin Dashboard
        </footer>

    </div>

</div>

</body>
</html>