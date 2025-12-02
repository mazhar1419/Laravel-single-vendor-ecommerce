@extends('layouts.app')
@section('title', 'Terms & Conditions - '.$website->name ?? 'Bazaar')
@section('content')

<!-- Page Header Start -->
<div class="container-fluid bg-secondary mb-1">
    <div class="d-flex flex-column align-items-center justify-content-center" style="min-height:150px">
        <h1 class="font-weight-semi-bold text-uppercase mb-3">Terms & Conditions</h1>
        <div class="d-inline-flex">
            <p class="m-0"><a href="/">Home</a></p>
            <p class="m-0 px-2">-</p>
            <p class="m-0">Terms & Conditions</p>
        </div>
    </div>
</div>
<!-- Page Header End -->

<!-- Terms Content Start -->
<div class="container py-5">
    <div class="bg-white shadow-sm p-4 rounded"> <!-- white background, shadow, padding, rounded corners -->
        <div class="row">
            <div class="col-12">
                @if($page)
                    <div style="text-align: justify;">
                        {!! $page->content !!}
                    </div>
                @else
                    <p style="text-align: justify;">Terms content is not available yet.</p>
                @endif
            </div>
        </div>
    </div>
</div>
<!-- Terms Content End -->

@endsection
