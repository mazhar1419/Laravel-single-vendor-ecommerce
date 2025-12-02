@extends('layouts.app')
@section('title', '404 - Page Not Found | '.($website->name ?? 'Bazaar'))

@section('content')
<!-- Page Header Start -->
<div class="container-fluid bg-secondary mb-1">
    <div class="d-flex flex-column align-items-center justify-content-center" style="min-height:150px">
        <h1 class="font-weight-semi-bold text-uppercase mb-3">404 - Page Not Found</h1>
        <div class="d-inline-flex">
            <p class="m-0"><a href="/">Home</a></p>
            <p class="m-0 px-2">-</p>
            <p class="m-0">404</p>
        </div>
    </div>
</div>
<!-- Page Header End -->

<!-- 404 Content Start -->
<div class="container py-5">
    <div class="bg-white shadow-sm p-4 rounded text-center">
        <h2 class="section-title px-5">
            <span class="px-2 text-danger">Oops! Page Not Found</span>
        </h2>
        <p class="mb-3">The page you are looking for might have been removed, had its name changed, or is temporarily unavailable.</p>
        
        <!-- Logo or Website Name -->
        <div class="d-flex justify-content-center mb-4">
            @if($website && $website->logo)
                <a href="/" class="text-decoration-none" aria-label="Bazaar Home">
                    <img src="{{ asset($website->logo) }}" 
                         alt="{{$website->name}} Logo" 
                         class="img-fluid" 
                         style="max-height: 150px; object-fit: contain;" />
                </a>
            @else
                <a href="/" class="text-decoration-none" aria-label="Bazaar Home">
                    <h1 class="m-0 display-4 font-weight-semi-bold text-center">
                        <span class="text-primary font-weight-bold border px-3 mr-1">
                            {{$website->name ?? 'Bazaar'}}
                        </span>
                    </h1>
                </a>
            @endif
        </div>

        <a href="/" class="btn btn-primary px-4 py-2 rounded">Back to Home</a>
    </div>
</div>
<!-- 404 Content End -->
@endsection
