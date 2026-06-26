@extends('layouts.app')

@section('content')

<h1 class="mb-4">Our Services</h1>

<p class="mb-5">
    Kami menyediakan layanan post-production editing profesional untuk membantu brand meningkatkan kualitas visual mereka.
    Dengan pengalaman di industri e-commerce dan fashion, kami memastikan setiap hasil memiliki standar global.
</p>

<div class="row mt-4">

    @forelse($services as $service)
        <div class="col-md-6">
            <div class="card p-4 mb-4 h-100">

                <img src="{{ asset('images/' . $service->image) }}" class="img-portrait mb-3">

                <h4 class="fw-bold">{{ $service->title }}</h4>

                <p>
                    {{ $service->description }}
                </p>

                @if($service->what_we_do)
                    <h6 class="fw-bold mt-3">What We Do</h6>
                    <ul>
                        @foreach(explode("\n", $service->what_we_do) as $item)
                            @if(trim($item) != '')
                                <li>{{ $item }}</li>
                            @endif
                        @endforeach
                    </ul>
                @endif

                @if($service->why_choose_us)
                    <h6 class="fw-bold mt-3">Why Choose Us</h6>
                    <p>
                        {{ $service->why_choose_us }}
                    </p>
                @endif

            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-info">
                Belum ada data layanan yang tersedia.
            </div>
        </div>
    @endforelse

</div>

<hr class="my-5">

<h3 class="mb-3">Our Working Process</h3>

<div class="row">

    <div class="col-md-3">
        <div class="card p-3 text-center mb-3">
            <h5>01</h5>
            <p>Brief & Requirement</p>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card p-3 text-center mb-3">
            <h5>02</h5>
            <p>Editing Process</p>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card p-3 text-center mb-3">
            <h5>03</h5>
            <p>Quality Check</p>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card p-3 text-center mb-3">
            <h5>04</h5>
            <p>Final Delivery</p>
        </div>
    </div>

</div>

<hr class="my-5">

<h3 class="mb-3">Why Our Services Stand Out</h3>

<p>
    PT Pippeline Technologies Indonesia telah bekerja dengan berbagai brand global dalam industri e-commerce dan fashion.
    Kami memahami pentingnya visual dalam meningkatkan konversi dan menciptakan identitas brand yang kuat.
</p>

<ul>
    <li>High-quality editing standard</li>
    <li>Fast turnaround time</li>
    <li>Professional & experienced team</li>
    <li>Scalable production workflow</li>
</ul>

@endsection