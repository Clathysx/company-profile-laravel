@extends('admin.layouts.app')

@section('content')

<div class="card shadow">
    <div class="card-header">
        <h3>Tambah Gallery</h3>
    </div>

    <div class="card-body">
        <form action="/admin/galleries" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label>Judul Gallery</label>
                <input type="text" name="title" class="form-control" value="{{ old('title') }}">
                @error('title')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label>Gambar</label>
                <input type="file" name="image" class="form-control">
                @error('image')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <button class="btn btn-primary">Simpan</button>
            <a href="/admin/galleries" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>

@endsection