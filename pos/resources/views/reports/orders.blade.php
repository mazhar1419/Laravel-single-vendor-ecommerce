@extends('layouts.dashboard')
@section('title', 'Order Report')
@section('content')

<div class="pc-container">
  <div class="pc-content">
    <div class="card">
      <div class="card-header">
        <h5>Generate Order Report</h5>
      </div>
      <div class="card-body">
        <form id="reportForm" method="GET" action="{{ route('reports.orders.generate') }}" target="_blank">
          <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

            <!-- Category -->
            <div>
              <label>Category</label>
              <input type="text" id="categorySearch" placeholder="Search category..." class="form-control mb-1">
              <select name="category_id" id="categorySelect" class="form-control">
                <option value="">All Categories</option>
                @foreach($categories as $category)
                  <option value="{{ $category->id }}">{{ $category->category_name }}</option>
                @endforeach
              </select>
            </div>

            <!-- Subcategory -->
            <div>
              <label>Subcategory</label>
              <input type="text" id="subcategorySearch" placeholder="Search subcategory..." class="form-control mb-1">
              <select name="subcategory_id" id="subcategorySelect" class="form-control">
                <option value="">All Subcategories</option>
                @foreach($subcategories as $subcategory)
                  <option value="{{ $subcategory->id }}">{{ $subcategory->sub_category_name }}</option>
                @endforeach
              </select>
            </div>

            <!-- Product -->
            <div>
              <label>Product</label>
              <input type="text" id="productSearch" placeholder="Search product..." class="form-control mb-1">
              <select name="product_id" id="productSelect" class="form-control">
                <option value="">All Products</option>
                @foreach($products as $product)
                  <option value="{{ $product->id }}">{{ $product->product_name }}</option>
                @endforeach
              </select>
            </div>

            <!-- User -->
            <div>
              <label>User</label>
              <input type="text" id="userSearch" placeholder="Search user..." class="form-control mb-1">
              <select name="user_id" id="userSelect" class="form-control">
                <option value="">All Users</option>
                @foreach($users as $user)
                  <option value="{{ $user->id }}">{{ $user->name }}</option>
                @endforeach
              </select>
            </div>

            <!-- Date Range -->
            <div>
              <label>From Date</label>
              <input type="date" name="from_date" class="form-control">
            </div>
            <div>
              <label>To Date</label>
              <input type="date" name="to_date" class="form-control">
            </div>

          </div>

          <div class="mt-4 text-end">
            <button type="submit" class="btn btn-primary">Generate</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

@endsection

@push('scripts')
<script>
// Search filter for select inputs
function filterSelect(inputId, selectId) {
    document.getElementById(inputId).addEventListener('input', function() {
        const filter = this.value.toLowerCase();
        const options = document.getElementById(selectId).options;
        for (let i = 0; i < options.length; i++) {
            options[i].style.display = options[i].text.toLowerCase().includes(filter) ? '' : 'none';
        }
    });
}

filterSelect('categorySearch', 'categorySelect');
filterSelect('subcategorySearch', 'subcategorySelect');
filterSelect('productSearch', 'productSelect');
filterSelect('userSearch', 'userSelect');
</script>
@endpush
