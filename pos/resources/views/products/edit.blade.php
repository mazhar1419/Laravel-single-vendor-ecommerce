@extends('layouts.dashboard')
@section('title', 'Edit Product')
@section('content')

<style>
.switch { position: relative; display: inline-block; width: 50px; height: 26px; }
.switch input { opacity: 0; width: 0; height: 0; }
.slider { position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background-color: #ccc; transition: .3s; border-radius: 26px; }
.slider:before { position: absolute; content: ""; height: 20px; width: 20px; left: 3px; bottom: 3px; background-color: white; transition: .3s; border-radius: 50%; }
input:checked + .slider { background-color: #4CAF50; }
input:checked + .slider:before { transform: translateX(24px); }
.image-row {
    display: flex;           /* arrange images in a row */
    flex-wrap: wrap;         /* wrap on small screens */
    gap: 15px;               /* spacing between images */
    align-items: center;     /* vertically center images */
}

.image-row img {
    width: 80px;             /* fixed width */
    height: 80px;            /* fixed height */
    object-fit: cover;       /* keep aspect ratio */
    border: 1px solid #ccc;  /* optional border */
    border-radius: 5px;      /* optional rounded corners */
}
</style>

<div class="pc-container">
  <div class="pc-content">
    <div class="page-header">
      <div class="page-block">
        <div class="page-header-title">
          <h5 class="mb-0">Edit Product</h5>
        </div>
        <ul class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
          <li class="breadcrumb-item"><a href="{{ route('products.index') }}">Products</a></li>
          <li class="breadcrumb-item">Edit</li>
        </ul>
      </div>
    </div>

    <div class="card p-3">
      <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data" style="padding:15px; border-radius:10px">
        @csrf
        @method('PUT')

        <div class="mb-3">
          <label>Product Name</label>
          <input type="text" name="product_name" class="form-control" value="{{ old('product_name', $product->product_name) }}" required>
        </div>

        <div class="mb-3">
          <label>Category</label>
          <select name="category_id"  id="categorySelect" class="form-control" required>
            @foreach($categories as $cat)
              <option value="{{ $cat->id }}" {{ $cat->id == $product->category_id ? 'selected' : '' }}>
                {{ $cat->category_name }}
              </option>
            @endforeach
          </select>
        </div>
        
<div class="mb-3">
    <label>Sub-Category</label>
    <select name="sub_category_id" id="subcategorySelect" class="form-control">
        <option value="">-- Select Sub-Category --</option>
        @foreach($subCategories as $sub)
            <option value="{{ $sub->id }}" {{ $sub->id == $product->sub_category_id ? 'selected' : '' }}>
                {{ $sub->sub_category_name }}
            </option>
        @endforeach
    </select>
</div>


        <div class="mb-3">
          <label>Brand</label>
          <select name="brand_id" class="form-control">
            <option value="">-- None --</option>
            @foreach($brands as $brand)
              <option value="{{ $brand->id }}" {{ $brand->id == $product->brand_id ? 'selected' : '' }}>
                {{ $brand->brand_name }}
              </option>
            @endforeach
          </select>
        </div>

        <div class="mb-3">
          <label>Price</label>
          <input type="number" name="price" step="0.01" class="form-control" value="{{ old('price', $product->price) }}" required>
        </div>

        <div class="mb-3">
          <label>Discount Price</label>
          <input type="number" name="discount_price" step="0.01" class="form-control" value="{{ old('discount_price', $product->discount_price) }}">
        </div>

        <div class="mb-3">
          <label>Short Description</label>
          <textarea name="short_description" class="form-control">{{ old('short_description', $product->short_description) }}</textarea>
        </div>

        <div class="mb-3">
          <label>Long Description</label>
          <textarea name="long_description" class="form-control">{{ old('long_description', $product->long_description) }}</textarea>
        </div>
        
         <div class="mb-3">
          <label>Keywords</label>
          <textarea name="keywords" class="form-control">{{ old('keywords', $product->keywords) }}</textarea>
        </div>

        <div class="mb-3">
          <label>Quantity</label>
          <input type="number" name="qty" step="0.01" class="form-control" value="{{ old('qty', $product->qty) }}">
        </div>

        <div class="mb-3">
          <label>SKU</label>
          <input type="text" name="sku" class="form-control" value="{{ old('sku', $product->sku) }}">
        </div>

<div class="mb-3">
  <label>Images (500x500)</label>
  <div class="image-row">
    @if($product->img_url)
      <img id="preview1" src="{{ asset($product->img_url) }}" alt="Image 1">
    @else
      <img id="preview1" src="" alt="Image 1" style="display:none;">
    @endif
    @if($product->img_url_2)
      <img id="preview2" src="{{ asset($product->img_url_2) }}" alt="Image 2">
    @else
      <img id="preview2" src="" alt="Image 2" style="display:none;">
    @endif
    @if($product->img_url_3)
      <img id="preview3" src="{{ asset($product->img_url_3) }}" alt="Image 3">
    @else
      <img id="preview3" src="" alt="Image 3" style="display:none;">
    @endif
    @if($product->img_url_4)
      <img id="preview4" src="{{ asset($product->img_url_4) }}" alt="Image 4">
    @else
      <img id="preview4" src="" alt="Image 4" style="display:none;">
    @endif
  </div>

  <input type="file" name="img_url" onchange="previewImage(event, 'preview1')" class="mb-2">
  <input type="file" name="img_url_2" onchange="previewImage(event, 'preview2')" class="mb-2">
  <input type="file" name="img_url_3" onchange="previewImage(event, 'preview3')" class="mb-2">
  <input type="file" name="img_url_4" onchange="previewImage(event, 'preview4')" class="mb-2">
</div>


        <div class="mb-3">
          <label>Out Of Stock?</label><br>
          <input type="hidden" name="out_qty" value="0">
          <label class="switch">
            <input type="checkbox" name="out_qty" value="1" {{ old('out_qty', $product->out_qty) ? 'checked' : '' }}>
            <span class="slider"></span>
          </label>
        </div>

        <div class="mb-3">
          <label>Has Attributes?</label><br>
          <input type="hidden" name="has_attribute" value="0">
          <label class="switch">
            <input type="checkbox" id="hasAttributeCheckbox" name="has_attribute" value="1" {{ old('has_attribute', $product->has_attribute) ? 'checked' : '' }}>
            <span class="slider"></span>
          </label>
        </div>

        <div id="attributeSection" style="{{ old('has_attribute', $product->has_attribute) ? '' : 'display: none;' }}">
          <div class="d-flex mb-2">
            <select id="attributeSelect" class="form-control me-2">
              @foreach($attributes as $attr)
                <option value="{{ $attr->id }}">{{ $attr->attribute_name }}</option>
              @endforeach
            </select>
            <input type="text" id="attrOpt" class="form-control me-2" placeholder="Option Name">
            <input type="number" step="0.01" id="attrPrice" class="form-control me-2" placeholder="Price">
            <input type="number" step="0.01" id="attrDiscount" class="form-control me-2" placeholder="Discount Price">
            <button type="button" id="addAttributeBtn" class="btn btn-primary">Add</button>
          </div>

          <table class="table table-bordered" id="attributesTable">
            <thead>
              <tr>
                <th>Attribute</th>
                <th>Option</th>
                <th>Price</th>
                <th>Discount Price</th>
              <th>Has Stock</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              @if(!empty($productAttributes))
                @foreach($productAttributes as $index => $attrData)
                  @php
                    $attrName = $attributes->firstWhere('id', $attrData->attribute_id)->attribute_name ?? 'N/A';
                  @endphp
                  <tr>
                    <td>{{ $attrName }}
                      <input type="hidden" name="p_attributes[{{ $index }}][option_id]" value="{{ $attrData->attribute_id }}">
                    </td>
                    <td>{{ $attrData->option_name }}
                      <input type="hidden" name="p_attributes[{{ $index }}][option_name]" value="{{ $attrData->option_name }}">
                    </td>
                    <td>{{ $attrData->price }}
                      <input type="hidden" name="p_attributes[{{ $index }}][price]" value="{{ $attrData->price }}">
                    </td>
                    <td>{{ $attrData->discount_price ?? 0 }}
                      <input type="hidden" name="p_attributes[{{ $index }}][discount_price]" value="{{ $attrData->discount_price ?? 0 }}">
                    </td>
                 <td>
  <label class="switch">
    <input type="checkbox" class="has-stock-switch" data-attr-id="{{ $attrData->id }}" {{ $attrData->has_stock == 1 ? 'checked' : '' }}>
    <span class="slider"></span>
  </label>
  <input type="hidden" name="p_attributes[{{ $index }}][has_stock]" value="{{ $attrData->has_stock == 1 ? 'Yes' : 'No' }}">
</td>

                    <td><button type="button" class="btn btn-danger btn-sm removeAttrBtn">Remove</button></td>
                  </tr>
                @endforeach
              @endif
            </tbody>
          </table>
        </div>

        <div class="mt-3">
          <a href="{{ route('products.index') }}" class="btn btn-secondary">Cancel</a>
          <button type="submit" class="btn btn-primary">Update Product</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
let attrIndex = {{ !empty($productAttributes) ? count($productAttributes) : 0 }};

document.getElementById('hasAttributeCheckbox').addEventListener('change', function() {
    document.getElementById('attributeSection').style.display = this.checked ? 'block' : 'none';
});

document.getElementById('addAttributeBtn').addEventListener('click', function() {
    const attrSelect = document.getElementById('attributeSelect');
    const attrId = attrSelect.value;
    const attrName = attrSelect.options[attrSelect.selectedIndex].text;
    const option = document.getElementById('attrOpt').value.trim();
    const price = document.getElementById('attrPrice').value.trim();
    const discount = document.getElementById('attrDiscount').value.trim();

    if (!option) return alert('Enter option name and price');

    const row = `
      <tr>
        <td>${attrName} <input type="hidden" name="p_attributes[${attrIndex}][option_id]" value="${attrId}"></td>
        <td>${option} <input type="hidden" name="p_attributes[${attrIndex}][option_name]" value="${option}"></td>
        <td>${price} <input type="hidden" name="p_attributes[${attrIndex}][price]" value="${price}"></td>
        <td>${discount} <input type="hidden" name="p_attributes[${attrIndex}][discount_price]" value="${discount}"></td>
        <td>
         <label class="switch">
    <input type="checkbox" class="has-stock-switch" checked>
    <span class="slider"></span>
  </label>
        </td>
        <td><button type="button" class="btn btn-danger btn-sm removeAttrBtn">Remove</button></td>
      </tr>
    `;
    document.querySelector('#attributesTable tbody').insertAdjacentHTML('beforeend', row);

    attrIndex++;
    document.getElementById('attrOpt').value = '';
    document.getElementById('attrPrice').value = '';
    document.getElementById('attrDiscount').value = '';
});

document.addEventListener('click', function(e) {
    if (e.target.classList.contains('removeAttrBtn')) {
        e.target.closest('tr').remove();
    }
});
</script>



<script>
document.getElementById('categorySelect').addEventListener('change', async function() {
    const categoryId = this.value;
    const subSelect = document.getElementById('subcategorySelect');

    subSelect.innerHTML = '<option value="">Loading...</option>';

    if (!categoryId) {
        subSelect.innerHTML = '<option value="">-- Select Sub-Category --</option>';
        return;
    }

    try {
        const res = await fetch(`/subcategories/get-subcategories/${categoryId}`);
        const data = await res.json();

        subSelect.innerHTML = '<option value="">-- Select Sub-Category --</option>';
        data.forEach(sub => {
            subSelect.innerHTML += `<option value="${sub.id}">${sub.sub_category_name}</option>`;
        });
    } catch (err) {
        subSelect.innerHTML = '<option value="">Error loading</option>';
    }
});
</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
  // Get all switches
  const stockSwitches = document.querySelectorAll('.has-stock-switch');

  stockSwitches.forEach(function (switchElement) {
    switchElement.addEventListener('change', function () {
      const hasStock = switchElement.checked ? 1 : 0;
      const attributeId = switchElement.dataset.attrId;

      // Prepare data to send
      const formData = new URLSearchParams();
      formData.append('attribute_id', attributeId);
      formData.append('has_stock', hasStock);

      // Send the request using Fetch API
      fetch('{{ route("product.updateStock") }}', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/x-www-form-urlencoded',
          'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: formData.toString()
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          // Update hidden input
          const hiddenInput = switchElement.closest('td').querySelector('input[name^="p_attributes"][name$="[has_stock]"]');
          if (hiddenInput) {
            hiddenInput.value = hasStock;
          }
          alert('Stock status updated!');
        } else {
          alert('Failed to update stock status.');
        }
      })
      .catch(error => {
        console.error('Error:', error);
        alert('An error occurred while updating the stock status.');
      });
    });
  });
});

</script>


<script>
function previewImage(event, previewId) {
    const input = event.target;
    const preview = document.getElementById(previewId);
    if (input.files && input.files[0]) {
        preview.src = URL.createObjectURL(input.files[0]);
        preview.style.display = 'block';
    }
}
</script>
@endsection
