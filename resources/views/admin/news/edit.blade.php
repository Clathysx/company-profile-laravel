@extends('admin.layouts.app')

@section('content')

<div class="card shadow">
    <div class="card-header">
        <h3>Edit News</h3>
    </div>

    <div class="card-body">
        <form action="/admin/news/{{ $news->id }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Judul</label>
                <input type="text" name="title" class="form-control" value="{{ old('title', $news->title) }}">
                @error('title')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label>Gambar Lama</label><br>
                <img src="{{ asset('images/' . $news->image) }}" width="120" class="mb-2">
                <input type="file" name="image" class="form-control">
                <small class="text-muted">Kosongkan jika tidak ingin mengganti gambar.</small>
                @error('image')
                    <br><small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label>Isi Berita</label>
                <textarea name="content" rows="6" class="form-control">{{ old('content', $news->content) }}</textarea>
                @error('content')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label>Tanggal Publish</label>
                <input type="date" name="published_date" class="form-control" value="{{ old('published_date', $news->published_date) }}">
                @error('published_date')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <button class="btn btn-primary">Update</button>
            <a href="/admin/news" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>

@endsection