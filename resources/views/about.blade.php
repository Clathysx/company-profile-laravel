@extends('layouts.app')

@section('content')

<h1 class="mb-4">About Us</h1>

@if($profile)

<div class="row align-items-center mb-5">
    <div class="col-md-6">
        @if($profile->logo)
            <img src="{{ asset('images/' . $profile->logo) }}" class="logo-img">
        @else
            <img src="{{ asset('images/peplen.png') }}" class="logo-img">
        @endif
    </div>

    <div class="col-md-6">
        <h3>{{ $profile->company_name }}</h3>

        <p>
            {{ $profile->about }}
        </p>
    </div>
</div>

<div class="row mb-5">
    <div class="col-md-6">
        <div class="card p-4 h-100">
            <h4>Vision</h4>
            <p>{{ $profile->vision }}</p>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card p-4 h-100">
            <h4>Mission</h4>
            <p style="white-space: pre-line;">{{ $profile->mission }}</p>
        </div>
    </div>
</div>

<h3 class="mb-3">Company Information</h3>

<div class="card p-4 mb-5">
    <p><strong>Address:</strong> {{ $profile->address }}</p>
    <p><strong>Email:</strong> {{ $profile->email }}</p>
    <p><strong>Phone:</strong> {{ $profile->phone }}</p>
</div>

@else

<div class="alert alert-info">
    Data profile perusahaan belum tersedia.
</div>

@endif

<h3 class="mb-3">Why Choose Us?</h3>

<div class="row text-center">
    <div class="col-md-4">
        <div class="card p-3 mb-3">
            <h5>High Quality</h5>
            <p>Hasil editing profesional dengan standar internasional.</p>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-3 mb-3">
            <h5>Fast Delivery</h5>
            <p>Proses cepat dan efisien sesuai kebutuhan klien.</p>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-3 mb-3">
            <h5>Experienced Team</h5>
            <p>Tim berpengalaman di bidang creative editing.</p>
        </div>
    </div>
</div>

@endsection