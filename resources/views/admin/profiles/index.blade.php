@extends('admin.layouts.app')

@section('content')

<div class="d-flex justify-content-between mb-3">
    <h3>Data Profile Perusahaan</h3>
    @if($profiles->count() == 0)
    <a href="/admin/profiles/create" class="btn btn-primary">Tambah Profile</a>
@endif
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<div class="card shadow">
    <div class="card-body">

        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Logo</th>
                    <th>Nama Perusahaan</th>
                    <th>Email</th>
                    <th>Telepon</th>
                    <th width="180">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($profiles as $profile)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            @if($profile->logo)
                                <img src="{{ asset('images/' . $profile->logo) }}" width="80">
                            @else
                                -
                            @endif
                        </td>
                        <td>{{ $profile->company_name }}</td>
                        <td>{{ $profile->email }}</td>
                        <td>{{ $profile->phone }}</td>
                        <td>
                            <a href="/admin/profiles/{{ $profile->id }}/edit" class="btn btn-warning btn-sm">Edit</a>

                            <form action="/admin/profiles/{{ $profile->id }}" method="POST" class="d-inline">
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
                        <td colspan="6" class="text-center">Belum ada data profile.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>
</div>

@endsection