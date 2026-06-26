@php
use Illuminate\Support\Str;
@endphp
@extends('layouts.app')

@section('content')

<h1 class="text-center mb-5">
    Company News
</h1>

<div class="row">

@foreach($news as $item)

<div class="col-md-6 mb-4">

    <div class="card shadow h-100">

        <img src="{{ asset('images/' . $item->image) }}"
             class="card-img-top"
             height="250"
             style="object-fit: cover;">

        <div class="card-body">

            <h4>{{ $item->title }}</h4>

            <small class="text-muted">
                {{ $item->published_date }}
            </small>

            <p class="mt-3">
    {{ Str::limit($item->content, 100) }}
</p>

<a href="/news/{{ $item->id }}"
   class="btn btn-dark mt-3">
   Detail
</a>

        </div>

    </div>

</div>

@endforeach

</div>

@endsection