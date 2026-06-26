@extends('admin.layouts.app')

@section('content')

<div class="d-flex justify-content-between mb-3">
    <h3>Data Gallery</h3>
    <a href="/admin/galleries/create" class="btn btn-primary">Tambah Gallery</a>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<form action="/admin/galleries" method="GET" class="mb-3">
    <div class="input-group">
        <input type="text" name="search" class="form-control" placeholder="Cari gallery..." value="{{ $search ?? '' }}">
        <button class="btn btn-dark" type="submit">Cari</button>
        <a href="/admin/galleries" class="btn btn-secondary">Reset</a>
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
                    <th width="180">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($galleries as $gallery)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <img src="{{ asset('images/' . $gallery->image) }}" width="100">
                        </td>
                        <td>{{ $gallery->title }}</td>
                        <td>
                            <a href="/admin/galleries/{{ $gallery->id }}/edit" class="btn btn-warning btn-sm">Edit</a>

                            <form action="/admin/galleries/{{ $gallery->id }}" method="POST" class="d-inline">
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
                        <td colspan="4" class="text-center">Belum ada data gallery.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-3">
            {{ $galleries->links() }}
        </div>

    </div>
</div>

@endsection