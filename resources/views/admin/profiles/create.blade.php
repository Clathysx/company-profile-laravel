@extends('admin.layouts.app')

@section('content')

<div class="card shadow">
    <div class="card-header">
        <h3>Tambah Profile Perusahaan</h3>
    </div>

    <div class="card-body">
        <form action="/admin/profiles" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label>Nama Perusahaan</label>
                <input type="text" name="company_name" class="form-control" value="{{ old('company_name') }}">
                @error('company_name')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label>Tentang Perusahaan</label>
                <textarea name="about" rows="4" class="form-control">{{ old('about') }}</textarea>
                @error('about')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label>Visi</label>
                <textarea name="vision" rows="3" class="form-control">{{ old('vision') }}</textarea>
                @error('vision')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label>Misi</label>
                <textarea name="mission" rows="3" class="form-control">{{ old('mission') }}</textarea>
                @error('mission')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label>Alamat</label>
                <input type="text" name="address" class="form-control" value="{{ old('address') }}">
                @error('address')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}">
                @error('email')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label>Telepon</label>
                <input type="text" name="phone" class="form-control" value="{{ old('phone') }}">
                @error('phone')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label>Logo</label>
                <input type="file" name="logo" class="form-control">
                @error('logo')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <button class="btn btn-primary">Simpan</button>
            <a href="/admin/profiles" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>

@endsection