@extends('admin.layouts.app')

@section('content')

<h2 class="mb-4">Dashboard Admin</h2>

<p>
    Selamat Datang, <strong>{{ session('admin_name') }}</strong>
</p>

<p class="text-muted mb-4">
    Selamat datang kembali di Dashboard Administrator PT Pippeline Technologies Indonesia.
    Kelola seluruh konten website melalui menu di samping.
</p>

<div class="row">

    <div class="col-md-3 mb-4">
        <a href="/admin/news" class="text-decoration-none text-dark">
            <div class="card shadow text-center h-100">
                <div class="card-body">
                    <h5>Total News</h5>
                    <h1>{{ $totalNews }}</h1>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-3 mb-4">
        <a href="/admin/services" class="text-decoration-none text-dark">
            <div class="card shadow text-center h-100">
                <div class="card-body">
                    <h5>Total Service</h5>
                    <h1>{{ $totalServices }}</h1>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-3 mb-4">
        <a href="/admin/galleries" class="text-decoration-none text-dark">
            <div class="card shadow text-center h-100">
                <div class="card-body">
                    <h5>Total Gallery</h5>
                    <h1>{{ $totalGalleries }}</h1>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-3 mb-4">
        <a href="/admin/profiles" class="text-decoration-none text-dark">
            <div class="card shadow text-center h-100">
                <div class="card-body">
                    <h5>Total Profile</h5>
                    <h1>{{ $totalProfiles }}</h1>
                </div>
            </div>
        </a>
    </div>

</div>

<hr>

<h4 class="mb-3">Menu Cepat</h4>

<div class="d-flex flex-wrap gap-2">
    <a href="/admin/news" class="btn btn-primary">Kelola News</a>
    <a href="/admin/services" class="btn btn-success">Kelola Service</a>
    <a href="/admin/galleries" class="btn btn-warning">Kelola Gallery</a>
    <a href="/admin/profiles" class="btn btn-info text-white">Kelola Profile</a>
</div>

@endsection