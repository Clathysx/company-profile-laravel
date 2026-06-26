@extends('admin.layouts.app')

@section('content')

<div class="card shadow">
    <div class="card-header">
        <h3>Tambah Service</h3>
    </div>

    <div class="card-body">
        <form action="/admin/services" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label>Judul Service</label>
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

            <div class="mb-3">
                <label>Deskripsi</label>
                <textarea name="description" rows="4" class="form-control">{{ old('description') }}</textarea>
                @error('description')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label>What We Do</label>
                <textarea name="what_we_do" rows="4" class="form-control" placeholder="Contoh: Background removal, Color correction, Retouching">{{ old('what_we_do') }}</textarea>
            </div>

            <div class="mb-3">
                <label>Why Choose Us</label>
                <textarea name="why_choose_us" rows="4" class="form-control">{{ old('why_choose_us') }}</textarea>
            </div>

            <button class="btn btn-primary">Simpan</button>
            <a href="/admin/services" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>

@endsection