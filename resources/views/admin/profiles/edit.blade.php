@extends('admin.layouts.app')

@section('content')

<div class="card shadow">
    <div class="card-header">
        <h3>Edit Profile Perusahaan</h3>
    </div>

    <div class="card-body">
        <form action="/admin/profiles/{{ $profile->id }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Nama Perusahaan</label>
                <input type="text" name="company_name" class="form-control" value="{{ old('company_name', $profile->company_name) }}">
                @error('company_name')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label>Tentang Perusahaan</label>
                <textarea name="about" rows="4" class="form-control">{{ old('about', $profile->about) }}</textarea>
                @error('about')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label>Visi</label>
                <textarea name="vision" rows="3" class="form-control">{{ old('vision', $profile->vision) }}</textarea>
                @error('vision')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label>Misi</label>
                <textarea name="mission" rows="3" class="form-control">{{ old('mission', $profile->mission) }}</textarea>
                @error('mission')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label>Alamat</label>
                <input type="text" name="address" class="form-control" value="{{ old('address', $profile->address) }}">
                @error('address')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $profile->email) }}">
                @error('email')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label>Telepon</label>
                <input type="text" name="phone" class="form-control" value="{{ old('phone', $profile->phone) }}">
                @error('phone')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="mb-3">
                <label>Logo Lama</label><br>

                @if($profile->logo)
                    <img src="{{ asset('images/' . $profile->logo) }}" width="120" class="mb-2">
                @else
                    <p class="text-muted">Belum ada logo.</p>
                @endif

                <input type="file" name="logo" class="form-control">
                <small class="text-muted">Kosongkan jika tidak ingin mengganti logo.</small>

                @error('logo')
                    <br><small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <button class="btn btn-primary">Update</button>
            <a href="/admin/profiles" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>

@endsection