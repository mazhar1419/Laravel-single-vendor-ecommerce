@extends('layouts.dashboard')
@section('title', 'Brands')
@section('content')

<style>
    /* Search Form Container */
form.mb-3.d-flex.gap-2 {
    display: flex;
    flex-wrap: wrap; /* allow wrapping on small screens */
    gap: 10px;
    margin-bottom: 20px;
    padding-left:50px;
    padding-right:50px;
    align-items: center;
}

/* Input Field */
form.mb-3.d-flex.gap-2 input[type="text"] {
    flex: 1; /* take remaining space */
    padding: 8px 12px;
    border: 1px solid #ccc;
    border-radius: 4px;
    font-size: 14px;
    transition: border-color 0.3s;
}

form.mb-3.d-flex.gap-2 input[type="text"]:focus {
    border-color: #4CAF50;
    outline: none;
}

/* Buttons */
form.mb-3.d-flex.gap-2 button,
form.mb-3.d-flex.gap-2 a.btn {
    padding: 8px 16px;
    font-size: 14px;
    border-radius: 4px;
    border: none;
    text-decoration: none;
    cursor: pointer;
    transition: background-color 0.3s;
}

/* Primary Search Button */
form.mb-3.d-flex.gap-2 button.btn-primary {
    background-color: #4CAF50;
    color: #fff;
}

form.mb-3.d-flex.gap-2 button.btn-primary:hover {
    background-color: #45a049;
}

/* Reset Button */
form.mb-3.d-flex.gap-2 a.btn-secondary {
    background-color: #e0e0e0;
    color: #333;
}

form.mb-3.d-flex.gap-2 a.btn-secondary:hover {
    background-color: #d5d5d5;
}

/* Responsive: stack on small screens */
@media (max-width: 576px) {
    form.mb-3.d-flex.gap-2 {
        flex-direction: column;
        gap: 8px;
    }

    form.mb-3.d-flex.gap-2 input[type="text"],
    form.mb-3.d-flex.gap-2 button,
    form.mb-3.d-flex.gap-2 a.btn {
        width: 100%;
    }
}
/* Pagination Container */
.pagination {
    display: flex;
    list-style: none;
    padding-left: 0;
    justify-content: center; /* center pagination */
    margin-top: 20px;
    gap: 5px;
}

/* Pagination Items */
.pagination li {
    display: inline-block;
}

/* Pagination Links */
.pagination li a,
.pagination li span {
    display: block;
    padding: 6px 12px;
    color: #4CAF50;
    text-decoration: none;
    border: 1px solid #ddd;
    border-radius: 4px;
    transition: background-color 0.3s, color 0.3s;
}

/* Active Page */
.pagination li.active span {
    background-color: #4CAF50;
    color: #fff;
    border-color: #4CAF50;
}

/* Hover Effect */
.pagination li a:hover {
    background-color: #45a049;
    color: #fff;
    border-color: #45a049;
}

/* Disabled Links */
.pagination li.disabled span {
    color: #ccc;
    cursor: not-allowed;
    border-color: #ddd;
}

/* Responsive */
@media (max-width: 576px) {
    .pagination {
        flex-wrap: wrap;
    }
    .pagination li a,
    .pagination li span {
        padding: 5px 8px;
        font-size: 13px;
    }
}

</style>

<div class="pc-container">
  <div class="pc-content">
    <div class="page-header">
      <div class="page-block">
        <div class="page-header-title">
          <h5 class="mb-0">Brands</h5>
        </div>
        <ul class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
          <li class="breadcrumb-item">Brands</li>
        </ul>
      </div>
    </div>

    <div class="card">
      <div class="card-header flex justify-between items-center">
        <h5>Brand List</h5>
        <div>
          <button class="btn btn-primary" id="openAddModal">Add Brand</button>
        </div>
      </div>
        <form method="GET" class="mb-3 d-flex gap-2">
    <input type="text" name="search" class="form-control" placeholder="Search by Name" value="{{ request('search') }}">
    <button type="submit" class="btn btn-primary">Search</button>
    <a href="{{ route('brand.get.all') }}" class="btn btn-secondary">Reset</a>
</form>
<div class="card-body">
    <div class="brand-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px;">
        @foreach($brands as $brand)
        <div class="brand-card" style="border:1px solid #e5e7eb; border-radius:12px; padding:16px; background:#fff; display:flex; flex-direction:column; justify-content:space-between; align-items:center; text-align:center;">
            <div>
                @if($brand->img_url)
                    <img src="{{ asset($brand->img_url) }}" alt="Brand Image" width="80" height="80" style="border-radius:8px; object-fit:cover; margin-bottom:8px;">
                @else
                    <div style="width:80px; height:80px; background:#f0f0f0; display:flex; align-items:center; justify-content:center; border-radius:8px; margin-bottom:8px;">
                        <span style="font-size:12px; color:#888;">No Image</span>
                    </div>
                @endif
                <h6 style="margin:0;">{{ $brand->brand_name }}</h6>
                <p style="margin:4px 0 0 0; font-size:12px; color:#555;">ID: {{ $brand->id }}</p>
            </div>
            <div style="margin-top:12px; display:flex; gap:8px;">
                <button class="btn btn-sm btn-warning editBrandBtn" data-id="{{ $brand->id }}">Edit</button>
                <button class="btn btn-sm btn-danger deleteBrandBtn" data-id="{{ $brand->id }}">Delete</button>
            </div>
        </div>
        @endforeach
    </div>

    <div class="mt-3 d-flex justify-content-center">
        {{ $brands->links() }}
    </div>
</div>

    </div>
  </div>
</div>

<!-- Custom Modal -->
<div id="customModal" class="custom-modal">
  <div class="custom-modal-content">
    <span class="custom-close">&times;</span>
    <h5 id="modalTitle">Modal Title</h5>
    <form id="modalForm" enctype="multipart/form-data" method="POST">
      @csrf
      <div class="mb-3">
        <label>Brand Name</label>
        <input type="text" name="brand_name" id="modal_brand_name" class="form-control" required>
      </div>
      <div class="mb-3" id="imageContainer">
        <label>Image (150x150)</label>
        <div id="currentImageWrapper"></div>
        <input type="file" name="brand_image" id="modal_brand_image" class="form-control" accept="image/*" disabled>
        <button type="button" id="deleteImageBtn" class="btn btn-sm btn-danger mt-2" style="display:none;">Delete Current Image</button>
      </div>
      <div class="mt-2 text-end">
        <button type="submit" class="btn btn-primary" id="modalSubmitBtn">Save</button>
      </div>
    </form>
  </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="custom-modal">
  <div class="custom-modal-content">
    <span class="custom-close">&times;</span>
    <h5>Delete Brand</h5>
    <p>Are you sure you want to delete this brand?</p>
    <div class="text-end">
      <button class="btn btn-secondary closeDeleteModal">Cancel</button>
      <button class="btn btn-danger" id="confirmDeleteBtn">Delete</button>
    </div>
  </div>
</div>

<style>
.custom-modal { display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:1000; justify-content:center; align-items:center; }
.custom-modal-content { background:#fff; padding:20px; border-radius:5px; width:400px; position:relative; }
.custom-close { position:absolute; top:10px; right:15px; font-size:20px; cursor:pointer; }
</style>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('customModal');
    const deleteModal = document.getElementById('deleteModal');
    const modalTitle = document.getElementById('modalTitle');
    const modalForm = document.getElementById('modalForm');
    const modalBrandName = document.getElementById('modal_brand_name');
    const modalBrandImage = document.getElementById('modal_brand_image');
    const currentImageWrapper = document.getElementById('currentImageWrapper');
    const deleteImageBtn = document.getElementById('deleteImageBtn');
    let deleteBrandId = null;

    // Open Add Modal
    document.getElementById('openAddModal').addEventListener('click', () => {
        modalTitle.textContent = "Add Brand";
        modalForm.action = "{{ route('brand.add') }}";
        modalBrandName.value = '';
        modalBrandImage.disabled = false;
        currentImageWrapper.innerHTML = '';
        deleteImageBtn.style.display = 'none';
        modal.style.display = 'flex';
    });

    // Open Edit Modal
    document.querySelectorAll('.editBrandBtn').forEach(btn => {
        btn.addEventListener('click', async function() {
            const id = this.dataset.id;
            const res = await fetch(`/brands/get/${id}`);
            const data = await res.json();
            console.log(data)

            modalTitle.textContent = "Edit Brand";
            modalForm.action = `/brands/edit/${id}`;
            modalBrandName.value = data.data.brand_name || '';
            if (data.data.img_url) {
                currentImageWrapper.innerHTML = `<img src="${data.data.img_url}" width="50">`;
                modalBrandImage.disabled = true;
                deleteImageBtn.style.display = 'inline-block';
            } else {
                currentImageWrapper.innerHTML = '';
                modalBrandImage.disabled = false;
                deleteImageBtn.style.display = 'none';
            }
            deleteImageBtn.onclick = () => {
                currentImageWrapper.innerHTML = '';
                modalBrandImage.disabled = false;
                deleteImageBtn.style.display = 'none';
            };
            modal.style.display = 'flex';
        });
    });

    // Submit Add/Edit
    modalForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        const res = await fetch(this.action, { method: 'POST', body: formData });
        const data = await res.json();
        if (data.success) {
            showToast(data.message);
            setTimeout(() => location.reload(), 1000);
        } else {
            alert(data.message || 'Something went wrong');
        }
    });

    // Open Delete Modal
    document.querySelectorAll('.deleteBrandBtn').forEach(btn => {
        btn.addEventListener('click', function() {
            deleteBrandId = this.dataset.id;
            deleteModal.style.display = 'flex';
        });
    });

    // Confirm Delete
    document.getElementById('confirmDeleteBtn').addEventListener('click', async function() {
        try {
            const res = await fetch(`/brands/delete/${deleteBrandId}`, {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
            });
            const data = await res.json();
            if (data.success) {
                showToast(data.message);
                setTimeout(() => location.reload(), 1000);
            } else {
                alert(data.message || 'Failed to delete');
            }
        } catch (e) {
            alert('Failed to delete');
        }
    });

    // Close modals
    document.querySelectorAll('.custom-close, .closeDeleteModal').forEach(btn => {
        btn.addEventListener('click', () => {
            modal.style.display = 'none';
            deleteModal.style.display = 'none';
        });
    });

    // Click outside modal
    window.addEventListener('click', e => {
        if (e.target === modal) modal.style.display = 'none';
        if (e.target === deleteModal) deleteModal.style.display = 'none';
    });
});
</script>
@endpush
