@extends('admin.layouts.app')

@section('content')

<div class="d-flex justify-content-between mb-3">
    <h3>Data Service</h3>
    <a href="/admin/services/create" class="btn btn-primary">Tambah Service</a>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<form action="/admin/services" method="GET" class="mb-3">
    <div class="input-group">
        <input type="text" name="search" class="form-control" placeholder="Cari service..." value="{{ $search ?? '' }}">
        <button class="btn btn-dark" type="submit">Cari</button>
        <a href="/admin/services" class="btn btn-secondary">Reset</a>
    </div>
</form>

<div class="card shadow">
    <div class="card-body">

        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Gambar</th>
                    <th>Judul</th>
                    <th>Deskripsi</th>
                    <th width="180">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($services as $service)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <img src="{{ asset('images/' . $service->image) }}" width="90">
                        </td>
                        <td>{{ $service->title }}</td>
                        <td>{{ Str::limit($service->description, 80) }}</td>
                        <td>
                            <a href="/admin/services/{{ $service->id }}/edit" class="btn btn-warning btn-sm">Edit</a>

                            <form action="/admin/services/{{ $service->id }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Yakin ingin menghapus data ini?')">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">Belum ada data service.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-3">
            {{ $services->links() }}
        </div>

    </div>
</div>

@endsection