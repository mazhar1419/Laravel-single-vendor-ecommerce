@extends('layouts.app')
@section('title', 'Thank You - ' . ($website->name ?? 'Bazaar'))
@section('content')

<!-- Page Header Start -->
<div class="container-fluid bg-secondary mb-1">
    <div class="d-flex flex-column align-items-center justify-content-center" style="min-height:150px">
        <h1 class="font-weight-semi-bold text-uppercase mb-3">Thank You!</h1>
        <div class="d-inline-flex">
            <p class="m-0"><a href="/">Home</a></p>
            <p class="m-0 px-2">-</p>
            <p class="m-0">Order Complete</p>
        </div>
    </div>
</div>
<!-- Page Header End -->

<!-- Greet Content Start -->
<div class="container-fluid pt-5">
    <div class="row px-xl-5 justify-content-center">

        <div class="col-lg-6 text-center">
            <h2 class="section-title px-5"><span class="px-2">Thank You for Your Order!</span></h2>
            <p class="mb-4">We appreciate your purchase. Your order has been successfully placed.</p>
            <a href="/" class="btn btn-primary py-2 px-4">Return to Home</a>
        </div>

    </div>
</div>
<!-- Greet Content End -->

@endsection
