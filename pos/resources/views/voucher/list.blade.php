@extends('layouts.dashboard')
@section('title', 'Vouchers')
@section('content')

<style>
.custom-modal { display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:1000; justify-content:center; align-items:center; }
.custom-modal-content { background:#fff; padding:20px; border-radius:5px; width:350px; max-height:70vh; overflow-y:auto; position:relative; }
.custom-close { position:absolute; top:10px; right:15px; font-size:20px; cursor:pointer; }
.user-item { padding:5px; cursor:pointer; }
.user-item:hover { background:#f1f1f1; }
</style>

<div class="pc-container">
  <div class="pc-content">
    <div class="page-header">
      <div class="page-block">
        <div class="page-header-title"><h5 class="mb-0">Vouchers</h5></div>
        <ul class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
          <li class="breadcrumb-item">Vouchers</li>
        </ul>
      </div>
    </div>

    <div class="mb-3 flex gap-2">
      <input type="text" class="form-control" placeholder="Search by name" name="search" style="max-width:50%" value="{{ request('search') }}">
      <button class="btn btn-primary" onclick="searchVouchers()">Search</button>
      <a href="{{ route('voucher.get.all') }}" class="btn btn-secondary">Reset</a>
      <button class="btn btn-success ms-auto" id="openAddModal">Add Voucher</button>
    </div>

    <div class="row">
      @foreach($vouchers as $voucher)
        <div class="col-md-4 mb-3">
          <div class="card">
            <div class="card-body">
              <h5 class="card-title">{{ $voucher->voucher_name }}</h5>
              <p class="card-text">
                Amount: {{ $voucher->amount }} <br>
                Shopping Limit: {{ $voucher->shopping_limit }} <br>
                Usage Limit: {{ $voucher->usage_limit }} <br>
                Active: {{ $voucher->is_active ? 'Yes' : 'No' }} <br>
            Valid For: {{ $voucher->for_all ? 'All Users' : ($voucher->name . ' (' . $voucher->email . ')' ?? 'Specific User') }} <br>

                Start: {{ $voucher->start_date }} <br>
                Expire: {{ $voucher->expire_date }}
              </p>
              <button class="btn btn-warning editVoucherBtn" data-id="{{ $voucher->id }}">Edit</button>
              <button class="btn btn-danger deleteVoucherBtn" data-id="{{ $voucher->id }}">Delete</button>
            </div>
          </div>
        </div>
      @endforeach
    </div>

    <div class="mt-3 d-flex justify-content-center">{{ $vouchers->links() }}</div>
  </div>
</div>

<!-- Add/Edit Voucher Modal -->
<div id="voucherModal" class="custom-modal" style="top:20px;">
  <div class="custom-modal-content">
    <span class="custom-close">&times;</span>
    <h5 id="modalTitle">Modal Title</h5>
    <form id="modalForm">@csrf
      <div class="mb-3">
        <label>Voucher Name</label>
        <input type="text" name="voucher_name" id="modal_voucher_name" class="form-control" required>
      </div>
      <div class="mb-3">
        <label>Amount (Taka)</label>
        <input type="number" name="amount" id="modal_amount" class="form-control" step="0.01" required>
      </div>
      <div class="mb-3">
        <label>Shopping Amount Limit (Taka)</label>
        <input type="number" name="shopping_limit" id="modal_shopping_limit" class="form-control" step="0.01" value="0" required>
      </div>
      <div class="mb-3">
        <label>Usage Limit</label>
        <input type="number" name="usage_limit" id="modal_usage_limit" class="form-control" step="1" value="1" required>
      </div>
      <div class="mb-3 form-check form-switch">
        <input type="checkbox" class="form-check-input" id="modal_is_active" name="is_active" checked>
        <label class="form-check-label" for="modal_is_active">Active</label>
      </div>
      <div class="mb-3 form-check form-switch">
        <input type="checkbox" class="form-check-input" id="modal_for_all" name="for_all" checked>
        <label class="form-check-label" for="modal_for_all">Valid for All Users</label>
      </div>
      <div class="mb-3" id="userSelectWrapper" style="display:none;">
        <label>Select User</label>
        <input type="text" id="modal_user_search" class="form-control" placeholder="Search user by name or email">
        <div id="userList" style="border:1px solid #ccc; max-height:150px; overflow-y:auto; display:none; margin-top:5px;"></div>
        <input type="hidden" name="user_id" id="modal_user_id">
      </div>
      <div class="mb-3">
        <label>Start Date</label>
        <input type="date" name="start_date" id="modal_start_date" class="form-control" required>
      </div>
      <div class="mb-3">
        <label>Expire Date</label>
        <input type="date" name="expire_date" id="modal_expire_date" class="form-control" required>
      </div>
      <div class="mt-2 text-end">
        <button type="submit" class="btn btn-primary" id="modalSubmitBtn">Save</button>
      </div>
    </form>
  </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteVoucherModal" class="custom-modal">
  <div class="custom-modal-content">
    <span class="custom-close">&times;</span>
    <h5>Delete Voucher</h5>
    <p>Are you sure you want to delete this voucher?</p>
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
    const modal = document.getElementById('voucherModal');
    const deleteModal = document.getElementById('deleteVoucherModal');
    const modalTitle = document.getElementById('modalTitle');
    const modalForm = document.getElementById('modalForm');
    const voucherName = document.getElementById('modal_voucher_name');
    const amount = document.getElementById('modal_amount');
    const amount_limit = document.getElementById('modal_shopping_limit');
    const usageLimit = document.getElementById('modal_usage_limit');
    const isActive = document.getElementById('modal_is_active');
    const forAll = document.getElementById('modal_for_all');
    const userSelectWrapper = document.getElementById('userSelectWrapper');
    const userSearch = document.getElementById('modal_user_search');
    const userList = document.getElementById('userList');
    const hiddenUserId = document.getElementById('modal_user_id');
    const startDate = document.getElementById('modal_start_date');
    const expireDate = document.getElementById('modal_expire_date');
    let deleteVoucherId = null;

    let users = @json($users);

    // Toggle user select
    forAll.addEventListener('change', () => {
        userSelectWrapper.style.display = forAll.checked ? 'none' : 'block';
        if(forAll.checked) {
            hiddenUserId.value = '';
            userSearch.value = '';
        }
    });

    // Open Add Modal
    document.getElementById('openAddModal').addEventListener('click', () => {
        modalTitle.textContent = "Add Voucher";
        modalForm.action = "{{ route('voucher.add') }}";
        voucherName.value = '';
        amount.value = '';
        amount_limit.value = 0;
        usageLimit.value = 1;
        isActive.checked = true;
        forAll.checked = true;
        userSelectWrapper.style.display = 'none';
        userSearch.value = '';
        hiddenUserId.value = '';
        startDate.value = '';
        expireDate.value = '';
        modal.style.display = 'flex';
    });

    // Open Edit Modal
    document.querySelectorAll('.editVoucherBtn').forEach(btn => {
        btn.addEventListener('click', async function() {
            const id = this.dataset.id;
            const res = await fetch(`/admin/voucher/get/${id}`);
            const data = await res.json();

            modalTitle.textContent = "Edit Voucher";
            modalForm.action = `/admin/voucher/edit/${id}`;
            voucherName.value = data.voucher_name || '';
            amount.value = data.amount || '';
            amount_limit.value = data.shopping_limit || 0;
            usageLimit.value = data.usage_limit || 1;
            isActive.checked = data.is_active == 1;
            forAll.checked = data.for_all == 1;
            userSelectWrapper.style.display = forAll.checked ? 'none' : 'block';
            hiddenUserId.value = data.user_id || '';
            userSearch.value = data.user ? data.user.name + ' (' + data.user.email + ')' : '';
            startDate.value = data.start_date || '';
            expireDate.value = data.expire_date || '';
            modal.style.display = 'flex';
        });
    });

    // User search functionality
    userSearch.addEventListener('input', function() {
        const query = this.value.toLowerCase();
        userList.innerHTML = '';
        if(query.length === 0){ userList.style.display = 'none'; return; }
        const filtered = users.filter(u => u.name.toLowerCase().includes(query) || u.email.toLowerCase().includes(query));
        filtered.forEach(u => {
            const div = document.createElement('div');
            div.textContent = u.name + ' (' + u.email + ')';
            div.classList.add('user-item');
            div.addEventListener('click', () => {
                userSearch.value = u.name + ' (' + u.email + ')';
                hiddenUserId.value = u.id;
                userList.style.display = 'none';
            });
            userList.appendChild(div);
        });
        userList.style.display = filtered.length > 0 ? 'block' : 'none';
    });

    document.addEventListener('click', (e) => { if(!userSelectWrapper.contains(e.target)) userList.style.display='none'; });

    // Submit Add/Edit
    modalForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        formData.set('is_active', isActive.checked ? 1 : 0);
        formData.set('for_all', forAll.checked ? 1 : 0);
        const res = await fetch(this.action, { method:'POST', body: formData });
        const data = await res.json();
        if(data.success){ showToast(data.message); setTimeout(()=>location.reload(),800); }
        else alert(data.message || 'Something went wrong');
    });

    // Delete voucher
    document.querySelectorAll('.deleteVoucherBtn').forEach(btn => {
        btn.addEventListener('click', function() { deleteVoucherId = this.dataset.id; deleteModal.style.display='flex'; });
    });

    document.getElementById('confirmDeleteBtn').addEventListener('click', async function() {
        try {
            const res = await fetch(`/admin/voucher/delete/${deleteVoucherId}`, { method:'DELETE', headers:{'X-CSRF-TOKEN':'{{ csrf_token() }}'} });
            const data = await res.json();
            if(data.success){ showToast(data.message); setTimeout(()=>location.reload(),800); }
            else alert(data.message || 'Failed to delete');
        } catch(e){ alert('Failed to delete'); }
    });

    // Close modals
    document.querySelectorAll('.custom-close, .closeDeleteModal').forEach(btn => btn.addEventListener('click', () => {
        modal.style.display='none'; deleteModal.style.display='none';
    }));

    // Click outside modal
    window.addEventListener('click', e => {
        if(e.target === modal) modal.style.display='none';
        if(e.target === deleteModal) deleteModal.style.display='none';
    });
});

// Search vouchers
function searchVouchers() {
    const query = document.querySelector('input[name="search"]').value;
    window.location.href = `?search=${encodeURIComponent(query)}`;
}
</script>
@endpush
