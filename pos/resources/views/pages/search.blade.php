@extends('layouts.app')
@section('title', 'Products - '.$website->name ?? 'Bazaar')
@section('content')

<meta name="csrf-token" content="{{ csrf_token() }}">

<style>
 ul.pagination {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    list-style: none;
    padding: 0;
    margin: 20px 0;
}
ul.pagination li.page-item { margin: 3px; }
ul.pagination li.page-item a.page-link,
ul.pagination li.page-item span.page-link {
    display: block;
    padding: 8px 14px;
    border: 1px solid #ddd;
    border-radius: 6px;
    text-decoration: none;
    color: #007bff;
    min-width: 40px;
    text-align: center;
    font-weight: 500;
}
ul.pagination li.page-item a.page-link:hover { background-color: #007bff; color: #fff; border-color: #007bff; }
ul.pagination li.page-item.active span.page-link { background-color: #007bff; color: #fff; border-color: #007bff; }
ul.pagination li.page-item.disabled span.page-link { color: #6c757d; cursor: not-allowed; border-color: #ddd; }
@media (max-width: 576px) {
    ul.pagination li.page-item a.page-link,
    ul.pagination li.page-item span.page-link { padding: 6px 10px; font-size: 14px; min-width: 35px; }
}
</style>

<div class="container-fluid pt-5">
    <div class="row">

        <!-- Filters & Search Form (single form) -->
        <div class="col-lg-3 col-md-12 mb-4">
            <div class="bg-white shadow-sm p-4 rounded">
                <form id="filters-form" action="{{ route('product.search') }}" method="GET">

                    <!-- Product Name Search -->
                    <input type="text" name="product_name" class="form-control mb-3" placeholder="Search products" value="{{ $query }}">

                    <!-- Categories -->
                    <h5 class="font-weight-semi-bold mb-2">Category</h5>
                    <select name="category" id="categorySelect" class="form-control mb-3">
                        <option value="">All Categories</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ $selectedCategory == $cat->id ? 'selected' : '' }}>
                                {{ $cat->category_name }}
                            </option>
                        @endforeach
                    </select>

                    <!-- Sub Categories -->
                    <h5 class="font-weight-semi-bold mb-2">Sub Category</h5>
                    <select name="sub_category" id="subcategorySelect" class="form-control mb-3">
                        <option value="">All Sub Categories</option>
                        @foreach($subcategories as $sub)
                            <option value="{{ $sub->id }}" {{ ($selectedSubCategory ?? '') == $sub->id ? 'selected' : '' }}>
                                {{ $sub->sub_category_name }}
                            </option>
                        @endforeach
                    </select>

                    <!-- Brands -->
                    <h5 class="font-weight-semi-bold mb-2">Brands</h5>
                    <select name="brand" class="form-control mb-3">
                        <option value="">All Brands</option>
                        @foreach($brands as $b)
                            <option value="{{ $b->id }}" {{ $selectedBrand == $b->id ? 'selected' : '' }}>
                                {{ $b->brand_name }}
                            </option>
                        @endforeach
                    </select>

                    <!-- Price Ranges -->
                    <h5 class="font-weight-semi-bold mb-2">Price</h5>
                    @php
                        $ranges = [
                            '0-100' => 'Tk 0 - Tk 100',
                            '100-200' => 'Tk 100 - Tk 200',
                            '200-300' => 'Tk 200 - Tk 300',
                            '300-400' => 'Tk 300 - Tk 400',
                            '400-500' => 'Tk 400 - Tk 500',
                        ];
                    @endphp
                    @foreach($ranges as $value => $label)
                        <div class="custom-control custom-checkbox mb-2">
                            <input type="checkbox" class="custom-control-input" id="price-{{ $loop->index }}" name="price_range" value="{{ $value }}" {{ $priceRange == $value ? 'checked' : '' }}>
                            <label class="custom-control-label" for="price-{{ $loop->index }}">{{ $label }}</label>
                        </div>
                    @endforeach

                    <!-- Submit -->
                    <button type="submit" class="btn btn-primary mt-3 w-100">Apply Filters</button>

                </form>
            </div>
        </div>

        <!-- Products Section -->
        <div class="col-lg-9 col-md-12">
            <div class="row pb-3">

                <!-- Sorting -->
                <div class="col-12 pb-1 d-flex align-items-center justify-content-between d-none d-lg-flex">
                    <div class="dropdown ml-4 mb-3">
                        <button class="btn border dropdown-toggle" type="button" data-toggle="dropdown">Sort by</button>
                        <div class="dropdown-menu">
                            <a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['time' => 'new']) }}">Latest</a>
                            <a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['time' => 'old']) }}">Oldest</a>
                            <a class="dropdown-item" href="{{ request()->fullUrlWithQuery(['time' => 'high']) }}">Price: High → Low</a>
                        </div>
                    </div>
                </div>

                <!-- Product Cards -->
                <div class="container-fluid bg-white py-3 my-3 shadow-sm">
                    <div class="text-center mb-3">
                        <h2 class="section-title px-3"><span class="px-2">Trendy Products</span></h2>
                    </div>
                    <div class="row px-3 pb-2">
                        @forelse($products as $product)
                            @include('components.product-card', ['product' => $product])
                        @empty
                            <div class="col-12 text-muted">No products found</div>
                        @endforelse
                    </div>

                    <!-- Pagination -->
                    <div class="mt-3 d-flex justify-content-center">
                        {{ $products->links() }}
                    </div>
                </div>

            </div>
        </div>

    </div>
</div>

<!-- Dynamic Subcategory -->
<script>
document.getElementById('categorySelect').addEventListener('change', function() {
    const categoryId = this.value;
    const subSelect = document.getElementById('subcategorySelect');
    
    fetch(`/subcategories/${categoryId}`)
        .then(res => res.json())
        .then(data => {
            subSelect.innerHTML = '<option value="">All Sub Categories</option>';
            data.forEach(sub => {
                const option = document.createElement('option');
                option.value = sub.id;
                option.text = sub.sub_category_name;
                subSelect.appendChild(option);
            });
        });
});
</script>

@endsection
