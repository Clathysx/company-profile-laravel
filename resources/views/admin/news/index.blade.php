@extends('admin.layouts.app')

@section('content')

<div class="d-flex justify-content-between mb-3">
    <h3>Data News</h3>

    <div>
        <a href="/admin/news/report/pdf" class="btn btn-danger">Export PDF</a>
        <a href="/admin/news/create" class="btn btn-primary">Tambah News</a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<form action="/admin/news" method="GET" class="mb-3">
    <div class="input-group">
        <input type="text" name="search" class="form-control" placeholder="Cari judul news..." value="{{ $search ?? '' }}">
        <button class="btn btn-dark" type="submit">Cari</button>
        <a href="/admin/news" class="btn btn-secondary">Reset</a>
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
                    <th>Tanggal Publish</th>
                    <th width="180">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($news as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            <img src="{{ asset('images/' . $item->image) }}" width="90">
                        </td>
                        <td>{{ $item->title }}</td>
                        <td>{{ $item->published_date }}</td>
                        <td>
                            <a href="/admin/news/{{ $item->id }}/edit" class="btn btn-warning btn-sm">Edit</a>

                            <form action="/admin/news/{{ $item->id }}" method="POST" class="d-inline">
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
                        <td colspan="5" class="text-center">Belum ada data news.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-3">
            {{ $news->links() }}
        </div>

    </div>
</div>

@endsection