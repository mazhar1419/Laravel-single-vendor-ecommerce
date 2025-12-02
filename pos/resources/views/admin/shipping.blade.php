@extends('layouts.dashboard')
@section('title','Shipping')
@section('content')

<div class="pc-container">
  <div class="pc-content">
    <div class="page-header">
      <div class="page-block">
        <div class="page-header-title">
          <h5 class="mb-0">Shipping Options</h5>
        </div>
        <ul class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
          <li class="breadcrumb-item">Shipping</li>
        </ul>
      </div>
    </div>

    <div class="card">
      <div class="card-header flex justify-between items-center">
        <h5>Shipping List</h5>
        <button class="btn btn-primary" id="openAddModal">Add Option</button>
      </div>
      <div class="card-body">
        <table class="table table-hover">
          <thead>
            <tr>
              <th>#</th>
              <th>Name</th>
              <th>Value</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            @foreach($options as $option)
            <tr>
              <td>{{ $option->id }}</td>
              <td>{{ $option->name }}</td>
              <td>{{ $option->value }}</td>
              <td>
                <button class="btn btn-sm btn-warning editShippingBtn" data-id="{{ $option->id }}">Edit</button>
                <button class="btn btn-sm btn-danger deleteShippingBtn" data-id="{{ $option->id }}">Delete</button>
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- Add/Edit Modal -->
<div id="shippingModal" class="custom-modal">
  <div class="custom-modal-content">
    <span class="custom-close">&times;</span>
    <h5 id="modalTitle">Add Shipping Option</h5>
    <form id="modalForm" method="POST">
      @csrf
      <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" id="modal_name" class="form-control" required>
      </div>
      <div class="mb-3">
        <label>Value</label>
        <input type="text" name="value" id="modal_value" class="form-control" required>
      </div>
      <div class="text-end">
        <button type="submit" class="btn btn-success" id="modalSubmitBtn">Save</button>
      </div>
    </form>
  </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="custom-modal">
  <div class="custom-modal-content">
    <span class="custom-close">&times;</span>
    <h5>Delete Shipping Option</h5>
    <p>Are you sure you want to delete this shipping option?</p>
    <div class="text-end">
      <button class="btn btn-secondary closeDeleteModal">Cancel</button>
      <button class="btn btn-danger" id="confirmDeleteBtn">Delete</button>
    </div>
  </div>
</div>

<!-- Toast Notification -->
<div id="toast" style="position:fixed; bottom:20px; right:20px; background:#333; color:#fff; padding:12px 20px; border-radius:5px; display:none; z-index:9999;"></div>

<style>
.custom-modal { display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:1000; justify-content:center; align-items:center; }
.custom-modal-content { background:#fff; padding:20px; border-radius:5px; width:400px; position:relative; }
.custom-close { position:absolute; top:10px; right:15px; font-size:20px; cursor:pointer; }
</style>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('shippingModal');
    const deleteModal = document.getElementById('deleteModal');
    const modalTitle = document.getElementById('modalTitle');
    const modalForm = document.getElementById('modalForm');
    const modalName = document.getElementById('modal_name');
    const modalValue = document.getElementById('modal_value');
    const toast = document.getElementById('toast');
    const tbody = document.querySelector('table tbody');
    let deleteOptionId = null;
    let editingId = null;

    function showToast(message){
        toast.textContent = message;
        toast.style.display = 'block';
        setTimeout(()=>{ toast.style.display='none'; }, 3000);
    }

    // Open Add Modal
    document.getElementById('openAddModal').addEventListener('click', () => {
        editingId = null;
        modalTitle.textContent = "Add Shipping Option";
        modalForm.action = "{{ route('admin.shipping.add') }}";
        modalName.value = '';
        modalValue.value = '';
        modal.style.display = 'flex';
    });

    // Open Edit Modal
    document.querySelectorAll('.editShippingBtn').forEach(btn => {
        btn.addEventListener('click', async function() {
            const id = this.dataset.id;
            editingId = id;
            const res = await fetch(`/admin/shipping/get/${id}`);
            const data = await res.json();
            if(!data.success && data.message) { showToast(data.message); return; }
            modalTitle.textContent = "Edit Shipping Option";
            modalForm.action = `/admin/shipping/edit/${id}`;
            modalName.value = data.name;
            modalValue.value = data.value;
            modal.style.display = 'flex';
        });
    });

    // Submit Add/Edit
    modalForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        const res = await fetch(this.action, { method: 'POST', body: formData });
        const data = await res.json();
        if(data.success){
            showToast(data.message);

            if(editingId){ 
                const row = tbody.querySelector(`button[data-id="${editingId}"]`).closest('tr');
                row.children[1].textContent = data.name;
                row.children[2].textContent = data.value;
            } else {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td>${data.id}</td>
                    <td>${data.name}</td>
                    <td>${data.value}</td>
                    <td>
                        <button class="btn btn-sm btn-warning editShippingBtn" data-id="${data.id}">Edit</button>
                        <button class="btn btn-sm btn-danger deleteShippingBtn" data-id="${data.id}">Delete</button>
                    </td>
                `;
                tbody.appendChild(tr);

                tr.querySelector('.editShippingBtn').addEventListener('click', async function() {
                    editingId = this.dataset.id;
                    const res = await fetch(`/admin/shipping/get/${editingId}`);
                    const d = await res.json();
                    modalTitle.textContent = "Edit Shipping Option";
                    modalForm.action = `/admin/shipping/edit/${editingId}`;
                    modalName.value = d.name;
                    modalValue.value = d.value;
                    modal.style.display = 'flex';
                });
                tr.querySelector('.deleteShippingBtn').addEventListener('click', function(){
                    deleteOptionId = this.dataset.id;
                    deleteModal.style.display = 'flex';
                });
            }

            modal.style.display = 'none';
        } else {
            showToast(data.message || 'Failed');
        }
    });

    // Open Delete Modal
    document.querySelectorAll('.deleteShippingBtn').forEach(btn => {
        btn.addEventListener('click', function(){
            deleteOptionId = this.dataset.id;
            deleteModal.style.display = 'flex';
        });
    });

    // Confirm Delete
    document.getElementById('confirmDeleteBtn').addEventListener('click', async function() {
        const res = await fetch(`/admin/shipping/delete/${deleteOptionId}`, {
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
        });
        const data = await res.json();
        if(data.success){
            showToast(data.message);
            const row = tbody.querySelector(`button[data-id="${deleteOptionId}"]`).closest('tr');
            row.remove();
            deleteModal.style.display = 'none';
        } else {
            showToast('Delete failed');
        }
    });

    // Close modals
    document.querySelectorAll('.custom-close, .closeDeleteModal').forEach(btn => {
        btn.addEventListener('click', () => {
            modal.style.display = 'none';
            deleteModal.style.display = 'none';
        });
    });

    window.addEventListener('click', e => {
        if(e.target === modal) modal.style.display = 'none';
        if(e.target === deleteModal) deleteModal.style.display = 'none';
    });
});
</script>
@endpush
