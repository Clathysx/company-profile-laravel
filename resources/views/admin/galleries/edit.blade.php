@extends('admin.layouts.app')

@section('content')

<div class="card shadow">
    <div class="card-header">
        <h3>Edit Gallery</h3>
    </div>

    <div class="card-body">
        <form action="/admin/galleries/{{ $gallery->id }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Judul Gallery</label>
                <input type="text" name="title" class="form-control" value="{{ old('title', $gallery->title) }}">
                @error('title')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label>Gambar Lama</label><br>
                <img src="{{ asset('images/' . $gallery->image) }}" width="120" class="mb-2">

                <input type="file" name="image" class="form-control">
                <small class="text-muted">Kosongkan jika tidak ingin mengganti gambar.</small>

                @error('image')
                    <br><small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <button class="btn btn-primary">Update</button>
            <a href="/admin/galleries" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>

@endsection