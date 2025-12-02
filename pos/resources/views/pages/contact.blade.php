@extends('layouts.app')
@section('title', 'Home - ' . ($website && $website->name ? $website->name : 'Bazaar'))
@section('content')

<!-- Page Header Start -->
<div class="container-fluid bg-secondary mb-1">
    <div class="d-flex flex-column align-items-center justify-content-center" style="min-height:150px">
        <h1 class="font-weight-semi-bold text-uppercase mb-3">Contact Us</h1>
        <div class="d-inline-flex">
            <p class="m-0"><a href="/">Home</a></p>
            <p class="m-0 px-2">-</p>
            <p class="m-0">Contact</p>
        </div>
    </div>
</div>
<!-- Page Header End -->

<!-- Contact Start -->
<div class="container-fluid pt-5">
    <div class="text-center mb-4">
        <h2 class="section-title px-5"><span class="px-2">Contact For Any Queries</span></h2>
    </div>
    <div class="row px-xl-5">

        <!-- Form -->
        <div class="col-lg-7 mb-5">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="contact-form">
                <form method="POST" action="{{ route('contact.submit') }}">
                    @csrf
                    <div class="control-group mb-3">
                        <input type="text" class="form-control" name="name" placeholder="Your Name" required>
                        @error('name') <p class="text-danger">{{ $message }}</p> @enderror
                    </div>
                    <div class="control-group mb-3">
                        <input type="email" class="form-control" name="email" placeholder="Your Email" required>
                        @error('email') <p class="text-danger">{{ $message }}</p> @enderror
                    </div>
                    <div class="control-group mb-3">
                        <input type="text" class="form-control" name="subject" placeholder="Subject" required>
                        @error('subject') <p class="text-danger">{{ $message }}</p> @enderror
                    </div>
                    <div class="control-group mb-3">
                        <textarea class="form-control" name="message" rows="6" placeholder="Message" required></textarea>
                        @error('message') <p class="text-danger">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <button class="btn btn-primary py-2 px-4" type="submit">Send Message</button>
                    </div>
                </form>
            </div>
        </div>

<!-- Contact Info -->
<div class="col-lg-5 mb-5">
    <h5 class="font-weight-semi-bold mb-3">Get In Touch</h5>
    <p>We are here to help you with any queries. Feel free to contact us via the form.</p>

    @if($website)
        <div class="d-flex flex-column mb-3">
            <h5 class="font-weight-semi-bold mb-3" style="font-size: 1.5rem;">{{ $website->name }}</h5>

            @if($website->address)
                <div class="d-flex align-items-center mb-2">
                    <i class="fa fa-map-marker-alt text-primary" style="font-size: 1.5rem; width: 30px;"></i>
                    <span>{{ $website->address }}</span>
                </div>
            @endif

            @if($website->email)
                <div class="d-flex align-items-center mb-2">
                    <i class="fa fa-envelope text-primary" style="font-size: 1.5rem; width: 30px;"></i>
                    <a href="mailto:{{ $website->email }}">{{ $website->email }}</a>
                </div>
            @endif

            @if($website->phone)
                <div class="d-flex align-items-center mb-2">
                    <i class="fa fa-phone-alt text-primary" style="font-size: 1.5rem; width: 30px;"></i>
                    <a href="tel:{{ $website->phone }}">{{ $website->phone }}</a>
                </div>
            @endif

            @if($website->whatsapp)
                <div class="d-flex align-items-center mb-2">
                    <i class="fab fa-whatsapp text-primary" style="font-size: 1.5rem; width: 30px;"></i>
                    <a href="https://wa.me/{{ preg_replace('/\D/', '', $website->country_code . $website->whatsapp) }}" target="_blank">
                        {{ $website->whatsapp }}
                    </a>
                </div>
            @endif

            @if($website->facebook)
                <div class="d-flex align-items-center mb-2">
                    <i class="fab fa-facebook-f text-primary" style="font-size: 1.5rem; width: 30px;"></i>
                    <a href="{{ $website->facebook_url }}" target="_blank">
                        {{ $website->facebook }}
                    </a>
                </div>
            @endif

        </div>
    @endif
</div>


    </div>
</div>
<!-- Contact End -->

@endsection
