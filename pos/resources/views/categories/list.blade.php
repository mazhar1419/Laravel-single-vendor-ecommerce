@extends('layouts.dashboard')
@section('title', 'Categories')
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

/* Category List Cards */
.category-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
    padding: 0 20px;
}
.category-card {
    display: flex;
    justify-content: space-between;
    align-items: center;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    padding: 12px 16px;
    background: #fff;
    width: 100%;
}
.category-info {
    display: flex;
    align-items: center;
    gap: 16px;
}
.category-info img {
    width: 50px;
    height: 50px;
    object-fit: cover;
    border-radius: 6px;
}
.category-text {
    display: flex;
    flex-direction: column;
}
.category-text h6 {
    margin: 0;
    font-size: 16px;
    font-weight: 600;
}
.category-text p {
    margin: 2px 0;
    font-size: 14px;
    color: #555;
}
.category-actions {
    display: flex;
    gap: 6px;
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
.category-card {
    display: flex;
    flex-wrap: wrap; /* allow wrapping on small screens */
    justify-content: space-between;
    align-items: center;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    padding: 12px 16px;
    background: #fff;
    width: 100%;
}

.category-actions {
    display: flex;
    gap: 6px;
    align-items: center;
    margin-left: auto;
    flex-wrap: wrap;
    margin-top: 8px; /* add space between text and buttons on small screens */
}

/* On small screens, make buttons full width under the text */
@media (max-width: 576px) {
    .category-card {
        flex-direction: column;
        align-items: flex-start; /* align items to start */
    }
    .category-actions {
        margin-left: 0;
        width: 100%;
        justify-content: flex-start;
    }
    .category-actions button {
        flex: 1 1 auto;
        min-width: 0;
    }
}

</style>

<div class="pc-container">
  <div class="pc-content">
    <div class="page-header">
      <div class="page-block">
        <div class="page-header-title">
          <h5 class="mb-0">Categories</h5>
        </div>
        <ul class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
          <li class="breadcrumb-item">Categories</li>
        </ul>
      </div>
    </div>

    <div class="card">
      <div class="card-header flex justify-between items-center">
        <h5>Category List</h5>
        <div>
          <button class="btn btn-primary" id="openAddModal">Add Category</button>
        </div>
      </div>

      <!-- Search -->
      <form method="GET" class="mb-3 d-flex gap-2">
        <input type="text" name="search" class="form-control" placeholder="Search by Name" value="{{ request('search') }}">
        <button type="submit" class="btn btn-primary">Search</button>
        <a href="{{ route('category.get.all') }}" class="btn btn-secondary">Reset</a>
      </form>

      <div class="card-body">
        <div class="category-list">
          @foreach($categoryAll as $cat)
            <div class="category-card">
              <div class="category-info">
                @if($cat->img_url)
                  <img src="{{ asset($cat->img_url) }}" alt="Category">
                @else
                  <div style="width:50px;height:50px;background:#eee;display:flex;align-items:center;justify-content:center;color:#999;border-radius:6px;">
                    No Img
                  </div>
                @endif
                <div class="category-text">
                  <h6>{{ $cat->category_name }}</h6>
                  <p>ID: {{ $cat->id }}</p>
                  <p><strong>Discount:</strong> {{ $cat->discount ?? 0 }}%</p>
                </div>
              </div>
              <div class="category-actions">
                <button class="btn btn-sm btn-warning editCategoryBtn" data-id="{{ $cat->id }}">Edit</button>
                <button class="btn btn-sm btn-danger deleteCategoryBtn" data-id="{{ $cat->id }}">Delete</button>
              </div>
            </div>
          @endforeach
        </div>

        <div class="mt-3 d-flex justify-content-center">
          {{ $categoryAll->links() }}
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
        <label>Category Name</label>
        <input type="text" name="category_name" id="modal_category_name" class="form-control" required>
      </div>
      <div class="mb-3" id="imageContainer">
        <label>Image (500x400)</label>
        <div id="currentImageWrapper"></div>
        <input type="file" name="category_image" id="modal_category_image" class="form-control" accept="image/*" disabled>
        <button type="button" id="deleteImageBtn" class="btn btn-sm btn-danger mt-2" style="display:none;">Delete Current Image</button>
      </div>
      <div class="mb-3">
    <label>Discount (%)</label>
    <input type="number" name="discount" id="modal_discount" class="form-control" min="0" max="100" step="1">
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
    <h5>Delete Category</h5>
    <p>Are you sure you want to delete this category?</p>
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
    const modalCategoryName = document.getElementById('modal_category_name');
    const modalCategoryImage = document.getElementById('modal_category_image');
    const currentImageWrapper = document.getElementById('currentImageWrapper');
    const deleteImageBtn = document.getElementById('deleteImageBtn');
    const modalDiscount = document.getElementById('modal_discount');

    let deleteCategoryId = null;

    // Open Add Modal
    document.getElementById('openAddModal').addEventListener('click', () => {
        modalTitle.textContent = "Add Category";
        modalForm.action = "{{ route('category.add') }}";
        modalCategoryName.value = '';
        modalCategoryImage.disabled = false;
        modalDiscount.value = 0;
        currentImageWrapper.innerHTML = '';
        deleteImageBtn.style.display = 'none';
        modal.style.display = 'flex';
    });

    // Open Edit Modal
    document.querySelectorAll('.editCategoryBtn').forEach(btn => {
        btn.addEventListener('click', async function() {
            const id = this.dataset.id;
            const res = await fetch(`/categories/get/${id}`);
            const data = await res.json();

            modalTitle.textContent = "Edit Category";
            modalForm.action = `/categories/edit/${id}`;
            modalCategoryName.value = data.category_name || '';
            modalDiscount.value = data.discount ?? 0;
            if (data.img_url) {
                currentImageWrapper.innerHTML = `<img src="${data.img_url}" width="50">`;
                modalCategoryImage.disabled = true;
                deleteImageBtn.style.display = 'inline-block';
            } else {
                currentImageWrapper.innerHTML = '';
                modalCategoryImage.disabled = false;
                deleteImageBtn.style.display = 'none';
            }
            deleteImageBtn.onclick = () => {
                currentImageWrapper.innerHTML = '';
                modalCategoryImage.disabled = false;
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
    document.querySelectorAll('.deleteCategoryBtn').forEach(btn => {
        btn.addEventListener('click', function() {
            deleteCategoryId = this.dataset.id;
            deleteModal.style.display = 'flex';
        });
    });

    // Confirm Delete
    document.getElementById('confirmDeleteBtn').addEventListener('click', async function() {
        try {
            const res = await fetch(`/categories/delete/${deleteCategoryId}`, {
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

