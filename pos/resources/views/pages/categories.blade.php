@extends('layouts.app')
@section('title', 'Categories')
@section('content')

<!-- Page Header Start -->
<div class="container-fluid bg-secondary mb-1">
    <div class="d-flex flex-column align-items-center justify-content-center" style="min-height:120px">
        <h1 class="font-weight-semi-bold text-uppercase mb-3">Categories</h1>
        <div class="d-inline-flex">
            <p class="m-0"><a href="/">Home</a></p>
            <p class="m-0 px-2">-</p>
            <p class="m-0">Categories</p>
        </div>
    </div>
</div>
<!-- Page Header End -->

<!-- Categories Container Start -->
<div class="container py-5">
    <div class="row g-4">
        @forelse($categoriesAll as $category)
            <div class="col-6 col-md-3 d-flex">
                <a href="/product?category={{ $category->id }}" class="text-decoration-none w-100">
                    <div class="category-box d-flex flex-column align-items-center justify-content-center p-4 rounded shadow-sm bg-white h-100">
                        <div class="category-img mb-3" style="width:100px; height:100px;">
                            <img src="{{ asset($category->img_url ?? 'uploads/img/default.jpg') }}" 
                                 alt="{{ $category->category_name }}" 
                                 class="img-fluid" style="object-fit: cover; width:100%; height:100%; border-radius: 12px;">
                        </div>
                        <h6 class="text-center text-dark fw-bold m-0">{{ $category->category_name }}</h6>
                    </div>
                </a>
            </div>
        @empty
            <p class="text-center w-100">No categories available.</p>
        @endforelse
    </div>
</div>
<!-- Categories Container End -->

<style>
/* Modern Category Boxes */
.category-box {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    border-radius: 12px;
    padding: 1.5rem;
    background-color: #ffffff;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    min-height: 200px; /* ensures equal height */
}
.category-box:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.12);
}
.category-img img {
    transition: transform 0.3s ease;
}
.category-box:hover .category-img img {
    transform: scale(1.05);
}

/* Ensure equal height for all rows */
.row.g-4 {
    display: flex;
    flex-wrap: wrap;
}

/* Responsive adjustments */
@media (max-width: 767px) {
    .category-box {
        padding: 1rem;
        min-height: 180px;
    }
    .category-img {
        width: 80px !important;
        height: 80px !important;
    }
}
</style>

@endsection
