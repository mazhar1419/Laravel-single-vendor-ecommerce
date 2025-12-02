@extends('layouts.app')
@section('title', 'Home - ' . ($website && $website->name ? $website->name : 'Bazaar'))
@section('content')

<!-- Page Header Start -->
<div class="container-fluid bg-secondary mb-1">
    <div class="d-flex flex-column align-items-center justify-content-center" style="min-height:150px">
        <h1 class="font-weight-semi-bold text-uppercase mb-3">About Us</h1>
        <div class="d-inline-flex">
            <p class="m-0"><a href="/">Home</a></p>
            <p class="m-0 px-2">-</p>
            <p class="m-0">About</p>
        </div>
    </div>
</div>
<!-- Page Header End -->

<!-- About Start -->
<div class="container py-5">
    <div class="bg-white shadow-sm p-4 rounded">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <h2 class="section-title px-5"><span class="px-2">Who We Are</span></h2>
                @if($about)
                    <p style="text-align: justify;" class="mb-3">{{ $about->short_about }}</p>
                    <p style="text-align: justify;" class="mb-3">{{ $about->long_about }}</p>
                @else
                    <p class="mb-3">About content is not available yet.</p>
                @endif
            </div>
            <div class="col-lg-6 d-flex justify-content-center">
                @if($website && $website->logo)
                    <a href="/" class="text-decoration-none" aria-label="Bazaar Home">
                        <img src="{{ asset($website->logo) }}" alt="{{$website->name}} Logo" class="img-fluid" style="max-height: 250px; object-fit: contain;" />
                    </a>
                @else
                    <a href="/" class="text-decoration-none" aria-label="Bazaar Home">
                        <h1 class="m-0 display-3 font-weight-semi-bold text-center">
                            <span class="text-primary font-weight-bold border px-3 mr-1">{{$website->name ?? 'Bazaar'}}</span>
                        </h1>
                    </a>
                @endif
            </div>
        </div>
    </div>
</div>
<!-- About End -->


@endsection
