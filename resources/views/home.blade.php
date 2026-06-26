@extends('layouts.app')

@section('content')

<div class="text-center mt-5 mb-5">
    <h1 class="fw-bold">
        {{ $profile->company_name ?? 'PT Pippeline Technologies Indonesia' }}
    </h1>

    <p class="text-muted">
        Creative Image & Video Editing Company
    </p>

    <a href="/service" class="btn btn-primary mt-3">Lihat Layanan</a>
    <a href="/about" class="btn btn-outline-dark mt-3">Tentang Kami</a>
</div>

<hr class="my-5">

<h2 class="mb-4 text-center">Our Services</h2>

<div class="row">
    @forelse($services as $service)
        <div class="col-md-6 mb-4">
            <div class="card h-100 shadow-sm">
                <img src="{{ asset('images/' . $service->image) }}" 
                     class="card-img-top" 
                     style="height: 250px; object-fit: cover;">

                <div class="card-body">
                    <h4>{{ $service->title }}</h4>
                    <p>{{ Str::limit($service->description, 120) }}</p>
                    <a href="/service" class="btn btn-sm btn-primary">Lihat Detail</a>
                </div>
            </div>
        </div>
    @empty
        <p class="text-center">Belum ada data service.</p>
    @endforelse
</div>

<hr class="my-5">

<h2 class="mb-4 text-center">Latest News</h2>

<div class="row">
    @forelse($news as $item)
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm">
                <img src="{{ asset('images/' . $item->image) }}" 
                     class="card-img-top" 
                     style="height: 220px; object-fit: cover;">

                <div class="card-body">
                    <small class="text-muted">{{ $item->published_date }}</small>
                    <h5 class="mt-2">{{ $item->title }}</h5>
                    <p>{{ Str::limit($item->content, 100) }}</p>
                    <a href="/news/{{ $item->id }}" class="btn btn-sm btn-dark">Read More</a>
                </div>
            </div>
        </div>
    @empty
        <p class="text-center">Belum ada data news.</p>
    @endforelse
</div>

<div class="text-center mt-3">
    <a href="/news" class="btn btn-outline-dark">Lihat Semua News</a>
</div>

<hr class="my-5">

<h2 class="mb-4 text-center">Gallery Preview</h2>

<div class="row">
    @forelse($galleries as $gallery)
        <div class="col-6 col-md-4 mb-4">
            <div class="card shadow-sm">
                <img src="{{ asset('images/' . $gallery->image) }}" 
                     class="card-img-top" 
                     style="height: 220px; object-fit: cover;">

                <div class="card-body text-center">
                    <h6>{{ $gallery->title }}</h6>
                </div>
            </div>
        </div>
    @empty
        <p class="text-center">Belum ada data gallery.</p>
    @endforelse
</div>

<div class="text-center mt-3">
    <a href="/gallery" class="btn btn-outline-dark">Lihat Gallery</a>
</div>

<hr class="my-5">

<div class="client-section pt-4">

    <div class="row align-items-center">

        <div class="col-md-4 mb-4">
            <p class="client-label">CLIENTS</p>
            <h2 class="client-title">WHO HAS PUT THEIR TRUST IN US?</h2>
            <p class="client-desc">
                Our list of clients includes many of the big players in the global e-commerce industry.
            </p>
        </div>

        <div class="col-md-8">
            <div class="row text-center">

                <div class="col-4 col-md-3 mb-4">
                    <img src="{{ asset('images/TRR.jpg') }}" class="client-logo">
                </div>

                <div class="col-4 col-md-3 mb-4">
                    <img src="{{ asset('images/br.jpg') }}" class="client-logo">
                </div>

                <div class="col-4 col-md-3 mb-4">
                    <img src="{{ asset('images/FIVE.png') }}" class="client-logo">
                </div>

                <div class="col-4 col-md-3 mb-4">
                    <img src="{{ asset('images/t5.png') }}" class="client-logo">
                </div>

                <div class="col-4 col-md-3 mb-4">
                    <img src="{{ asset('images/safa.webp') }}" class="client-logo">
                </div>

                <div class="col-4 col-md-3 mb-4">
                    <img src="{{ asset('images/vst.jpg') }}" class="client-logo">
                </div>

                <div class="col-4 col-md-3 mb-4">
                    <img src="{{ asset('images/rosen.png') }}" class="client-logo">
                </div>

                <div class="col-4 col-md-3 mb-4">
                    <img src="{{ asset('images/buhu.jpg') }}" class="client-logo">
                </div>

            </div>
        </div>

    </div>

</div>

@endsection