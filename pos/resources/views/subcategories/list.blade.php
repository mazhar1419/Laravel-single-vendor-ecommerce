@extends('layouts.dashboard')
@section('title', 'Sub-Categories')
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

/* Sub-Category Cards */
.subcategory-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
    padding: 0 20px;
}
.subcategory-card {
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
.subcategory-info {
    display: flex;
    align-items: center;
    gap: 16px;
}
.subcategory-text {
    display: flex;
    flex-direction: column;
}
.subcategory-text h6 {
    margin: 0;
    font-size: 16px;
    font-weight: 600;
}
.subcategory-text p {
    margin: 2px 0;
    font-size: 14px;
    color: #555;
}
.subcategory-actions {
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

/* Responsive for small screens */
@media (max-width: 576px) {
    .subcategory-card {
        flex-direction: column;
        align-items: flex-start;
    }
    .subcategory-actions {
        margin-left: 0;
        width: 100%;
        justify-content: flex-start;
    }
    .subcategory-actions button {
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
          <h5 class="mb-0">Sub-Categories</h5>
        </div>
        <ul class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
          <li class="breadcrumb-item">Sub-Categories</li>
        </ul>
      </div>
    </div>

    <div class="card">
      <div class="card-header flex justify-between items-center">
        <h5>Sub-Category List</h5>
        <button class="btn btn-primary" id="openAddModal">Add Sub-Category</button>
      </div>

      <!-- Search -->
      <form method="GET" class="mb-3 d-flex gap-2">
        <input type="text" name="search" class="form-control" placeholder="Search by Name" value="{{ request('search') }}">
        <button type="submit" class="btn btn-primary">Search</button>
        <a href="{{ route('subcategories.all') }}" class="btn btn-secondary">Reset</a>
      </form>

      <div class="card-body">
        <div class="subcategory-list">
          @foreach($subCategories as $sub)
          <div class="subcategory-card">
            <div class="subcategory-info">
              <div class="subcategory-text">
                <h6>{{ $sub->sub_category_name }}</h6>
                <p>ID: {{ $sub->id }}</p>
                <p>Parent: {{ $sub->category_name ?? 'N/A' }}</p>
                <p>Discount: {{ $sub->discount ?? 0 }}%</p>
              </div>
            </div>
            <div class="subcategory-actions">
              <button class="btn btn-sm btn-warning editSubCategoryBtn" data-id="{{ $sub->id }}">Edit</button>
              <button class="btn btn-sm btn-danger deleteSubCategoryBtn" data-id="{{ $sub->id }}">Delete</button>
            </div>
          </div>
          @endforeach
        </div>

        <div class="mt-3 d-flex justify-content-center">
          {{ $subCategories->links() }}
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Add/Edit Modal -->
<div id="customModal" class="custom-modal">
  <div class="custom-modal-content">
    <span class="custom-close">&times;</span>
    <h5 id="modalTitle">Modal Title</h5>
    <form id="modalForm" method="POST">
      @csrf
      <div class="mb-3">
        <label>Parent Category</label>
        <select name="category_id" id="modal_category_id" class="form-control" required>
          <option value="">-- Select Category --</option>
          @foreach($categories as $cat)
            <option value="{{ $cat->id }}">{{ $cat->category_name }}</option>
          @endforeach
        </select>
      </div>
      <div class="mb-3">
        <label>Sub-Category Name</label>
        <input type="text" name="sub_category_name" id="modal_sub_category_name" class="form-control" required>
      </div>
      <div class="mb-3">
        <label>Discount (%)</label>
        <input type="number" name="discount" id="modal_discount" class="form-control" min="0" max="100" step="1">
      </div>
      <div class="mt-2 text-end">
        <button type="submit" class="btn btn-primary">Save</button>
      </div>
    </form>
  </div>
</div>

<!-- Delete Modal -->
<div id="deleteModal" class="custom-modal">
  <div class="custom-modal-content">
    <span class="custom-close">&times;</span>
    <h5>Delete Sub-Category</h5>
    <p>Are you sure you want to delete this sub-category?</p>
    <div class="text-end">
      <button class="btn btn-secondary closeDeleteModal">Cancel</button>
      <button class="btn btn-danger" id="confirmDeleteBtn">Delete</button>
    </div>
  </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function(){
    const modal = document.getElementById('customModal');
    const deleteModal = document.getElementById('deleteModal');
    const modalTitle = document.getElementById('modalTitle');
    const modalForm = document.getElementById('modalForm');
    const modalCategoryId = document.getElementById('modal_category_id');
    const modalSubCategoryName = document.getElementById('modal_sub_category_name');
    const modalDiscount = document.getElementById('modal_discount');
    let deleteId = null;

    // Add Modal
    document.getElementById('openAddModal').addEventListener('click', ()=>{
        modalTitle.textContent = "Add Sub-Category";
        modalForm.action = "{{ route('subcategories.add') }}";
        modalCategoryId.value = "";
        modalSubCategoryName.value = "";
        modalDiscount.value = 0;
        modal.style.display = 'flex';
    });

    // Edit Modal
    document.querySelectorAll('.editSubCategoryBtn').forEach(btn=>{
        btn.addEventListener('click', async function(){
            const id = this.dataset.id;
            const res = await fetch(`/subcategories/get/${id}`);
            const data = await res.json();
            modalTitle.textContent = "Edit Sub-Category";
            modalForm.action = `/subcategories/edit/${id}`;
            modalCategoryId.value = data.category_id || "";
            modalSubCategoryName.value = data.sub_category_name || "";
            modalDiscount.value = data.discount ?? 0;
            modal.style.display = 'flex';
        });
    });

    // Save
    modalForm.addEventListener('submit', async function(e){
        e.preventDefault();
        const formData = new FormData(this);
        const res = await fetch(this.action, { method:'POST', body: formData });
        const data = await res.json();
        if(data.success){
            showToast(data.message);
            setTimeout(()=>location.reload(),1000);
        }else{
            alert(data.message || 'Error');
        }
    });

    // Delete
    document.querySelectorAll('.deleteSubCategoryBtn').forEach(btn=>{
        btn.addEventListener('click', ()=>{ deleteId=btn.dataset.id; deleteModal.style.display='flex'; });
    });
    document.getElementById('confirmDeleteBtn').addEventListener('click', async ()=>{
        const res = await fetch(`/subcategories/delete/${deleteId}`, {
            method:'DELETE', headers:{ 'X-CSRF-TOKEN':'{{ csrf_token() }}' }
        });
        const data = await res.json();
        if(data.success){
            showToast(data.message);
            setTimeout(()=>location.reload(),1000);
        }else{ alert('Delete failed'); }
    });

    // Close modals
    document.querySelectorAll('.custom-close,.closeDeleteModal').forEach(btn=>{
        btn.addEventListener('click', ()=>{ modal.style.display='none'; deleteModal.style.display='none'; });
    });

    window.addEventListener('click', e=>{
        if(e.target===modal) modal.style.display='none';
        if(e.target===deleteModal) deleteModal.style.display='none';
    });
});
</script>
@endpush
