@extends('layouts.app')

@section('content')

<div class="container mt-5">

    <div class="card shadow p-4">

        <img src="{{ asset('images/' . $item->image) }}"
             class="img-fluid rounded mb-4"
             style="max-height:500px; object-fit:cover;">

        <h1>
            {{ $item->title }}
        </h1>

        <p class="text-muted">
            {{ $item->published_date }}
        </p>

        <hr>

        <p style="font-size:18px; line-height:1.8;">
            {{ $item->content }}
        </p>

        <a href="/news"
           class="btn btn-secondary mt-4">
           Kembali
        </a>

    </div>

</div>

@endsection