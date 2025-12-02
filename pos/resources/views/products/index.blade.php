@extends('layouts.dashboard')
@section('title', 'Products')
@section('content')

<style>
/* Search Form */
form.mb-3.d-flex.gap-2 {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 20px;
    padding-left: 20px;
    padding-right: 20px;
    align-items: center;
}
form.mb-3.d-flex.gap-2 input[type="text"] {
    flex: 1;
    padding: 8px 12px;
    border: 1px solid #ccc;
    border-radius: 6px;
}
form.mb-3.d-flex.gap-2 button,
form.mb-3.d-flex.gap-2 a.btn {
    padding: 8px 16px;
    border-radius: 6px;
}

/* Product Cards */
.product-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
    padding: 0 20px;
}
.product-card {
    display: flex;
    justify-content: space-between;
    align-items: center;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    padding: 12px 16px;
    background: #fff;
    width: 100%;
    flex-wrap: wrap;
}
.product-info {
    display: flex;
    align-items: center;
    gap: 16px;
}
.product-info img {
    width: 80px;
    height: 80px;
    object-fit: cover;
    border-radius: 8px;
}
.product-text {
    display: flex;
    flex-direction: column;
}
.product-text h6 {
    margin: 0;
    font-size: 16px;
    font-weight: 600;
}
.product-text p {
    margin: 2px 0;
    font-size: 14px;
    color: #555;
}
.product-actions {
    display: flex;
    gap: 6px;
    align-items: center;
    margin-left: auto;
    flex-wrap: wrap;
    margin-top: 8px;
}

/* Pagination */
.pagination {
    display: flex;
    list-style: none;
    padding-left: 0;
    justify-content: center;
    margin-top: 20px;
    gap: 6px;
}
.pagination li a,
.pagination li span {
    display: block;
    padding: 6px 12px;
    color: #4CAF50;
    text-decoration: none;
    border: 1px solid #ddd;
    border-radius: 6px;
}
.pagination li.active span {
    background: #4CAF50;
    color: #fff;
    border-color: #4CAF50;
}
.pagination li a:hover {
    background: #45a049;
    color: #fff;
    border-color: #45a049;
}

/* Responsive */
@media (max-width: 576px) {
    .product-card {
        flex-direction: column;
        align-items: flex-start;
    }
    .product-actions {
        margin-left: 0;
        width: 100%;
        justify-content: flex-start;
    }
    .product-actions button,
    .product-actions a {
        flex: 1 1 auto;
        min-width: 0;
    }
}

/* Modals */
.custom-modal { display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:1000; justify-content:center; align-items:center; }
.custom-modal-content { background:#fff; padding:20px; border-radius:5px; width:400px; position:relative; }
.custom-close { position:absolute; top:10px; right:15px; font-size:20px; cursor:pointer; }
</style>

<div class="pc-container">
  <div class="pc-content">
    <div class="page-header">
      <div class="page-block">
        <div class="page-header-title">
          <h5 class="mb-0">Products</h5>
        </div>
        <ul class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
          <li class="breadcrumb-item">Products</li>
        </ul>
      </div>
    </div>

    <div class="card">
      <div class="card-header flex justify-between items-center">
        <h5>Product List</h5>
        <a href="{{ route('products.create') }}" class="btn btn-primary">Add Product</a>
      </div>

      <!-- Search -->
      <form method="GET" class="mb-3 d-flex gap-2">
        <input type="text" name="search" class="form-control" placeholder="Search by ID, Name, Category, Brand" value="{{ request('search') }}">
        <button type="submit" class="btn btn-primary">Search</button>
        <a href="{{ route('products.index') }}" class="btn btn-secondary">Reset</a>
      </form>

      <div class="card-body">
        <div class="product-list">
          @foreach($products as $product)
          <div class="product-card">
            <div class="product-info">
              @if($product->img_url)
                <img src="{{ asset($product->img_url) }}" alt="Product Image">
              @else
                <div style="width:80px; height:80px; background:#f0f0f0; display:flex; align-items:center; justify-content:center; border-radius:8px;">
                  <span style="font-size:12px; color:#888;">No Image</span>
                </div>
              @endif
              <div class="product-text">
                <h6>{{ $product->product_name }}</h6>
                <p>ID: {{ $product->id }}</p>
                <p>SKU: {{ $product->sku }}</p>
                <p>{{ $product->category_name ?? 'N/A' }} | {{ $product->brand_name ?? 'N/A' }}</p>
                <p style="font-weight:bold;">৳{{ number_format($product->price,2) }}</p>
              </div>
            </div>
            <div class="product-actions">
              <a href="{{ route('products.details', $product->id) }}" class="btn btn-sm btn-info">Details</a>
              <a href="{{ route('products.edit', $product->id) }}" class="btn btn-sm btn-warning">Edit</a>
              <button class="btn btn-sm btn-danger deleteProductBtn" data-id="{{ $product->id }}">Delete</button>
            </div>
          </div>
          @endforeach
        </div>

        <div class="mt-3 d-flex justify-content-center">
          {{ $products->links() }}
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Delete Modal -->
<div id="deleteModal" class="custom-modal">
  <div class="custom-modal-content">
    <span class="custom-close">&times;</span>
    <h5>Delete Product</h5>
    <p>Are you sure you want to delete this product?</p>
    <div class="text-end">
      <button class="btn btn-secondary closeDeleteModal">Cancel</button>
      <button class="btn btn-danger" id="confirmDeleteBtn">Delete</button>
    </div>
  </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const deleteModal = document.getElementById('deleteModal');
    let deleteProductId = null;

    // Open Delete Modal
    document.querySelectorAll('.deleteProductBtn').forEach(btn => {
        btn.addEventListener('click', function() {
            deleteProductId = this.dataset.id;
            deleteModal.style.display = 'flex';
        });
    });

    // Confirm Delete
    document.getElementById('confirmDeleteBtn').addEventListener('click', async function() {
        const res = await fetch(`/products/delete/${deleteProductId}`, {
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
        });
        const data = await res.json();
        if (data.success) {
            showToast(data.message || 'Product deleted');
            setTimeout(() => location.reload(), 1000);
        } else {
            alert(data.message || 'Failed to delete');
        }
    });

    // Close modal
    document.querySelectorAll('.custom-close, .closeDeleteModal').forEach(btn => {
        btn.addEventListener('click', () => { deleteModal.style.display = 'none'; });
    });

    window.addEventListener('click', e => { if(e.target===deleteModal) deleteModal.style.display='none'; });
});
</script>
@endpush
