<!-- products.blade.php -->
@extends('layouts.app')
@section('title', 'Products - TreatosBD')
@section('content')

<main class="main">
  <!-- Page Header + Breadcrumb -->
  <div class="page-header text-center" style="background-image: url('{{ asset('assets/images/page-header-bg.jpg') }}')">
    <div class="container">
      <h1 class="page-title">Products<span>Shop</span></h1>
    </div>
  </div>

  <nav aria-label="breadcrumb" class="breadcrumb-nav">
    <div class="container">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
        <li class="breadcrumb-item active" aria-current="page">Products</li>
      </ol>
    </div>
  </nav>

  <!-- Products -->
  <div class="page-content">
    <div class="container">
      <div id="all-products-sec" class="row">
        @include('partials.product-card', ['products' => $products])
      </div>

      <div id="no-products-msg" class="text-center mt-4" style="display: none;">
        <p>No more products found.</p>
      </div>

      <div class="text-center mt-4">
        <button id="load-more-btn" class="btn btn-outline-primary" data-page="2">Load More</button>
        <div id="loading-spinner" style="display: none;"><i class="fa fa-spinner fa-spin"></i> Loading...</div>
      </div>
    </div>
  </div>
</main>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const loadMoreBtn = document.getElementById('load-more-btn');
    const productSection = document.getElementById('all-products-sec');
    const spinner = document.getElementById('loading-spinner');

    if (loadMoreBtn) {
        loadMoreBtn.addEventListener('click', function () {
            const page = parseInt(loadMoreBtn.getAttribute('data-page'));

            spinner.style.display = 'inline-block';
            loadMoreBtn.disabled = true;

            fetch(`{{ route('products.all') }}?page=${page}`,{
  headers: { 'X-Requested-With': 'XMLHttpRequest' }
})
                .then(response => response.text())
                .then(html => {

                    if (html.trim() !== '') {
                        productSection.insertAdjacentHTML('beforeend', html);
                        loadMoreBtn.setAttribute('data-page', page + 1);
                        loadMoreBtn.disabled = false;
                    } else {
                        loadMoreBtn.style.display = 'none';
                        document.getElementById('no-products-msg').style.display = 'block';
                    }
                })
                .catch(error => {
                    console.error('Error loading products:', error);
                    loadMoreBtn.disabled = false;
                })
                .finally(() => {
                    spinner.style.display = 'none';
                });
        });
    }
});

</script>
@endpush

