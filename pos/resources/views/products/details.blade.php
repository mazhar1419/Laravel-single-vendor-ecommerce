@extends('layouts.dashboard')
@section('title', 'Product Details')
@section('content')

<style>
.product-main-image {
    width: 100%;
    max-height: 300px;
    object-fit: contain;
    border: 1px solid #ddd;
    padding: 5px;
    background: #fff;
    border-radius: 6px;
    margin-bottom: 10px;
}

.product-thumbnails {
  display: flex;
  flex-direction: row;
  gap: 5px;
  overflow-x: auto;
  padding-top: 5px;
  overflow:hidden;
 
}

.product-thumbnail {
  width: 80px;
  height: 80px;
  object-fit: contain;
  border: 1px solid #ddd;
  cursor: pointer;
  border-radius: 4px;
  margin:5px;
  flex-shrink: 0;
  transition: transform 0.2s, border-color 0.2s;
}
.product-thumbnail:hover {
  transform: scale(1.1);
  border-color: #4CAF50;
}

.product-card {
    padding: 25px !important;
    background: #fdfdfd;
    border-radius: 10px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.05);
}

/* Product Details Labels */
.product-details p {
    margin-bottom: 10px;
    font-size: 15px;
}
.product-details p strong {
    color: #333;
    width: 130px;
    display: inline-block;
}

/* Keyword Pills */
.keywords-container span {
    display: inline-block;
    background-color: #4CAF50;
    color: #fff;
    padding: 5px 12px;
    border-radius: 25px;
    margin: 3px 5px;
    font-size: 13px;
    transition: background 0.3s;
    cursor: default;
}
.keywords-container span:hover {
    background-color: #45a049;
}

/* Attributes Table */
.table-bordered th, .table-bordered td {
    vertical-align: middle !important;
}
</style>

<div class="pc-container">
  <div class="pc-content">
    <div class="page-header">
      <div class="page-block">
        <div class="page-header-title">
          <h5 class="mb-0">Product Details</h5>
        </div>
        <ul class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
          <li class="breadcrumb-item"><a href="{{ route('products.index') }}">Products</a></li>
          <li class="breadcrumb-item">Details</li>
        </ul>
      </div>
    </div>

    <div class="card product-card">
      <div class="row">
        <div class="col-md-4">
          {{-- Main Image --}}
          <img id="mainImage" src="{{ asset($product->img_url ?? '') }}" class="product-main-image" alt="Product Image">

          {{-- Thumbnails --}}
          <div class="product-thumbnails">
            @foreach([$product->img_url, $product->img_url_2, $product->img_url_3, $product->img_url_4] as $img)
              @if($img)
                <img src="{{ asset($img) }}" class="product-thumbnail" 
                     onclick="document.getElementById('mainImage').src='{{ asset($img) }}'">
              @endif
            @endforeach
          </div>
        </div>

        <div class="col-md-8 product-details">
          <h3 style="margin-bottom: 20px;">{{ $product->product_name }}</h3>
          <p><strong>Category:</strong> {{ $product->category_name ?? 'N/A' }}</p>
          <p><strong>Sub Category:</strong> {{ $product->sub_category_name ?? 'N/A' }}</p>
          <p><strong>Brand:</strong> {{ $product->brand_name ?? 'N/A' }}</p>
          <p><strong>Price:</strong> ৳{{ number_format($product->price, 2) }}</p>
          @if($product->discount_price)
            <p><strong>Discount Price:</strong> ৳{{ number_format($product->discount_price, 2) }}</p>
          @endif
          @if($product->qty)
            <p><strong>Quantity:</strong> {{ $product->qty }}</p>
          @endif
          <p><strong>Short Description:</strong></p>
          <p> {{ $product->short_description }}</p>
          <p><strong>Long Description:</strong> </p>
          <p>{{ $product->long_description }}</p>

          {{-- Keywords --}}
          <p><strong>Keywords:</strong></p>
          <div class="keywords-container">
            @if($product->keywords)
              @php
                  $keywords = explode(',', $product->keywords);
              @endphp
              @foreach($keywords as $word)
                  <span>#{{ trim($word) }}</span>
              @endforeach
            @else
              N/A
            @endif
          </div>

          <p><strong>SKU:</strong> {{ $product->sku }}</p>
        </div>
      </div>

      {{-- Attributes Table --}}
      @if($attributes->count())
        <div class="mt-4">
          <h5>Product Attributes</h5>
          <table class="table table-bordered">
            <thead>
              <tr>
                <th>Attribute</th>
                <th>Option</th>
                <th>Price</th>
                <th>Discount Price</th>
                <th>Has Stock</th>
              </tr>
            </thead>
            <tbody>
              @foreach($attributes as $attr)
                <tr>
                  <td>{{ $attr->attribute_name }}</td>
                  <td>{{ $attr->option_name }}</td>
                  <td>৳{{ number_format($attr->price, 2) }}</td>
                  <td>৳{{ number_format($attr->discount_price, 2) }}</td>
                  <td>{{$attr->has_stock == 1 ? 'Yes' : 'No' }}</td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @endif

      <div class="mt-3">
        <a href="{{ route('products.index') }}" class="btn btn-secondary">Back to List</a>
        <a href="{{ route('products.edit', $product->id) }}" class="btn btn-warning">Edit</a>
      </div>
    </div>
  </div>
</div>

@endsection
