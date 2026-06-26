@extends('layouts.app')

@section('content')

<h1 class="mb-4">Gallery</h1>

<p class="mb-5">
    Berikut adalah dokumentasi visual dan hasil pekerjaan PT Pippeline Technologies Indonesia.
</p>

<div class="row">

    @forelse($galleries as $gallery)
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm">
                <img src="{{ asset('images/' . $gallery->image) }}" 
                     class="card-img-top" 
                     style="height: 230px; object-fit: cover;">

                <div class="card-body">
                    <h5 class="card-title">{{ $gallery->title }}</h5>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-info">
                Belum ada data gallery.
            </div>
        </div>
    @endforelse

</div>

@endsection