@extends('layouts.dashboard')
@section('title', 'Shops')
@section('content')

<div class="pc-container">
  <div class="pc-content">
    <div class="page-header">
      <div class="page-block">
        <div class="page-header-title">
          <h5 class="mb-0">Shops</h5>
        </div>
        <ul class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
          <li class="breadcrumb-item">Shops</li>
        </ul>
      </div>
    </div>

    <div class="card">
      <div class="card-header flex justify-between items-center">
        <h5>Shop List</h5>
        <div>
          <button class="btn btn-primary" id="openAddModal">Add Shop</button>
        </div>
      </div>
      <div class="card-body">
        <table class="table table-hover">
          <thead>
            <tr>
              <th>#</th>
              <th>Name</th>
              <th>URL</th>
              <th>Address</th>
              <th>Phone</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            @foreach($shops as $shop)
            <tr>
              <td>{{ $shop->ShopID }}</td>
              <td>{{ $shop->Name }}</td>
              <td>{{ $shop->URL }}</td>
              <td>{{ $shop->Address }}</td>
              <td>{{ $shop->Phone }}</td>
              <td>
                <button class="btn btn-sm btn-warning editShopBtn" data-id="{{ $shop->ShopID }}">Edit</button>
                <button class="btn btn-sm btn-danger deleteShopBtn" data-id="{{ $shop->ShopID }}">Delete</button>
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
<div id="shopModal" class="custom-modal">
  <div class="custom-modal-content">
    <span class="custom-close">&times;</span>
    <h5 id="modalTitle">Add Shop</h5>
    <form id="shopForm" method="POST">
      @csrf
      <div class="mb-3">
        <label>Shop Name</label>
        <input type="text" name="name" id="modal_shop_name" class="form-control" required>
      </div>
      <div class="mb-3">
        <label>URL</label>
        <input type="text" name="url" id="modal_shop_url" class="form-control">
      </div>
      <div class="mb-3">
        <label>Address</label>
        <textarea name="address" id="modal_shop_address" class="form-control"></textarea>
      </div>
      <div class="mb-3">
        <label>Phone</label>
        <input type="text" name="phone" id="modal_shop_phone" class="form-control">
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
    <h5>Delete Shop</h5>
    <p>Are you sure you want to delete this shop?</p>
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
    const modal = document.getElementById('shopModal');
    const deleteModal = document.getElementById('deleteModal');
    const modalTitle = document.getElementById('modalTitle');
    const shopForm = document.getElementById('shopForm');
    const modalShopName = document.getElementById('modal_shop_name');
    const modalShopURL = document.getElementById('modal_shop_url');
    const modalShopAddress = document.getElementById('modal_shop_address');
    const modalShopPhone = document.getElementById('modal_shop_phone');
    let deleteShopId = null;

    // Open Add Modal
    document.getElementById('openAddModal').addEventListener('click', () => {
        modalTitle.textContent = "Add Shop";
        shopForm.action = "{{ route('shops.store') }}";
        modalShopName.value = '';
        modalShopURL.value = '';
        modalShopAddress.value = '';
        modalShopPhone.value = '';
        modal.style.display = 'flex';
    });

    // Open Edit Modal
    document.querySelectorAll('.editShopBtn').forEach(btn => {
        btn.addEventListener('click', async function() {
            const id = this.dataset.id;
            const res = await fetch(`/shops/get/${id}`);
            const data = await res.json();

            modalTitle.textContent = "Edit Shop";
            shopForm.action = `/shops/update/${id}`;
            modalShopName.value = data.Name || '';
            modalShopURL.value = data.URL || '';
            modalShopAddress.value = data.Address || '';
            modalShopPhone.value = data.Phone || '';
            modal.style.display = 'flex';
        });
    });

    // Submit Add/Edit
    shopForm.addEventListener('submit', async function(e) {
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
    document.querySelectorAll('.deleteShopBtn').forEach(btn => {
        btn.addEventListener('click', function() {
            deleteShopId = this.dataset.id;
            deleteModal.style.display = 'flex';
        });
    });

    // Confirm Delete
    document.getElementById('confirmDeleteBtn').addEventListener('click', async function() {
        try {
            const res = await fetch(`/shops/delete/${deleteShopId}`, {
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
