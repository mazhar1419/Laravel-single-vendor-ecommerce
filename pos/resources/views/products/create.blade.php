@extends('layouts.dashboard')
@section('title', 'Add Product')
@section('content')

<style>
.switch {
  position: relative;
  display: inline-block;
  width: 50px;
  height: 26px;
}
.switch input { opacity: 0; width: 0; height: 0; }
.slider { position: absolute; cursor: pointer; top: 0; left: 0; right: 0; bottom: 0; background-color: #ccc; transition: .3s; border-radius: 26px; }
.slider:before { position: absolute; content: ""; height: 20px; width: 20px; left: 3px; bottom: 3px; background-color: white; transition: .3s; border-radius: 50%; }
input:checked + .slider { background-color: #4CAF50; }
input:checked + .slider:before { transform: translateX(24px); }
</style>

<div class="pc-container">
  <div class="pc-content">
    <div class="card p-3">
      <form style="padding:15px; border-radius:10px" action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
          <label>Product Name</label>
          <input type="text" name="product_name" class="form-control" required>
        </div>

       <div class="mb-3">
  <label>Category</label>
  <select name="category_id" id="categorySelect" class="form-control" required>
    <option value="">-- Select Category --</option>
    @foreach($categories as $cat)
      <option value="{{ $cat->id }}">{{ $cat->category_name }}</option>
    @endforeach
  </select>
</div>

<div class="mb-3">
  <label>Sub-Category</label>
  <select name="sub_category_id" id="subcategorySelect" class="form-control">
    <option value="">-- Select Sub-Category --</option>
  </select>
</div>


        <div class="mb-3">
          <label>Brand</label>
          <select name="brand_id" class="form-control">
            <option value="">-- None --</option>
            @foreach($brands as $brand)
              <option value="{{ $brand->id }}">{{ $brand->brand_name }}</option>
            @endforeach
          </select>
        </div>

        <div class="mb-3">
          <label>Price</label>
          <input type="number" name="price" step="0.01" class="form-control" required>
        </div>

        <div class="mb-3">
          <label>Discount Price</label>
          <input type="number" name="discount_price" step="0.01" class="form-control">
        </div>

        <div class="mb-3">
          <label>Short Description</label>
          <textarea name="short_description" class="form-control"></textarea>
        </div>

        <div class="mb-3">
          <label>Long Description</label>
          <textarea name="long_description" class="form-control"></textarea>
        </div>
        <div class="mb-3">
          <label>Keywords</label>
          <textarea name="keywords" class="form-control"></textarea>
        </div>

        <div class="mb-3">
          <label>Quantity</label>
          <input type="number" name="qty" step="0.01" class="form-control">
        </div>

        <div class="mb-3">
          <label>SKU</label>
          <input type="text" name="sku" class="form-control" required>
        </div>

        <div class="mb-3">
          <label>Images (500x500)</label>
          <input type="file" name="img_url" class="form-control mb-2">
          <input type="file" name="img_url_2" class="form-control mb-2">
          <input type="file" name="img_url_3" class="form-control mb-2">
          <input type="file" name="img_url_4" class="form-control">
        </div>

        <div class="mb-3">
          <label>Has Attributes?</label><br>
          <input type="hidden" name="has_attribute" value="0">
          <label class="switch">
            <input type="checkbox" id="hasAttributeCheckbox" name="has_attribute" value="1">
            <span class="slider"></span>
          </label>
        </div>

        <div id="attributeSection" style="display: none;">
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
                <th>Action</th>
              </tr>
            </thead>
            <tbody></tbody>
          </table>
        </div>

        <button type="submit" class="btn btn-success">Save Product</button>
      </form>
    </div>
  </div>
</div>

<script>
let attrIndex = 0;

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

    if (!option || !price) return alert('Enter option name and price');

    const row = `
      <tr>
        <td>${attrName} <input type="hidden" name="p_attributes[${attrIndex}][option_id]" value="${attrId}"></td>
        <td>${option} <input type="hidden" name="p_attributes[${attrIndex}][option_name]" value="${option}"></td>
        <td>${price} <input type="hidden" name="p_attributes[${attrIndex}][price]" value="${price}"></td>
        <td>${discount} <input type="hidden" name="p_attributes[${attrIndex}][discount_price]" value="${discount}"></td>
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


@endsection
