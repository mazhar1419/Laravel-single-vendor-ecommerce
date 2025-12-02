@extends('layouts.dashboard')
@section('title', 'Users')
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
          <h5 class="mb-0">Users</h5>
        </div>
        <ul class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
          <li class="breadcrumb-item">Users</li>
        </ul>
      </div>
    </div>

    <div class="card">
      <div class="card-header flex justify-between items-center">
        <h5>User List</h5>
        <div>
          <!--<button class="btn btn-primary" id="openAddModal">Add User</button>-->
        </div>
      </div>
       <form method="GET" class="mb-3 d-flex gap-2">
    <input type="text" name="search" class="form-control" placeholder="Search by Name, Email, Phone, Address, Country, Role" value="{{ request('search') }}">
    <button type="submit" class="btn btn-primary">Search</button>
    <a href="{{ route('users.index') }}" class="btn btn-secondary">Reset</a>
</form>
      <div class="card-body">
        <table class="table table-hover">
         <thead>
    <tr>
        <th>#</th>
        <th>Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Address</th>
          <!--<th>Country</th>-->
        <th>Role</th>
        <th>Banned</th>
        <th>Actions</th>
    </tr>
</thead>
<tbody>
@foreach($users as $u)
<tr>
    <td>{{ $u->id }}</td>
    <td>{{ $u->name }}</td>
    <td>{{ $u->email }}</td>
    <td>{{ $u->phone }}</td>
    <td>{{ $u->address }}</td>
     <!--<td>{{ $u->country }}</td> -->
    <td>{{ $u->role }}</td>
    <td>{{ $u->is_banned ? 'Yes' : 'No' }}</td>
    <td>
        <button class="btn btn-sm btn-warning editUserBtn" data-id="{{ $u->id }}">Edit</button>
        <button class="btn btn-sm btn-danger deleteUserBtn" data-id="{{ $u->id }}">Delete</button>
    </td>
</tr>
@endforeach
</tbody>

        </table>

      <div class="mt-3 d-flex justify-content-center">
    {{ $users->links() }}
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
        <label>Name</label>
        <input type="text" name="name" id="modal_name" class="form-control" required>
      </div>
      <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" id="modal_email" class="form-control" required>
      </div>
      <div class="mb-3">
        <label>Phone</label>
        <input type="text" name="phone" id="modal_phone" class="form-control">
      </div>
      <div class="mb-3">
        <label>Role</label>
        <select name="role" id="modal_role" class="form-control">
          <option value="user">User</option>
          <option value="admin">Admin</option>
        </select>
      </div>
      <div class="mb-3">
        <label>Banned</label>
        <select name="is_banned" id="modal_is_banned" class="form-control">
          <option value="0">No</option>
          <option value="1">Yes</option>
        </select>
      </div>
     <div class="mb-3">
    <label>Address</label>
    <input type="text" name="address" id="modal_address" class="form-control">
</div>
<div class="mb-3">
    <label>Country</label>
    <select name="country" id="modal_country" class="form-control" required>
        <option value="">Select Country</option>
         @foreach($countries as $country)
                  <option value="{{ $country->name }}">
                      {{ $country->name }}
                  </option>
              @endforeach
    </select>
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
    <h5>Delete User</h5>
    <p>Are you sure you want to delete this user?</p>
    <div class="text-end">
      <button class="btn btn-secondary closeDeleteModal">Cancel</button>
      <button class="btn btn-danger" id="confirmDeleteBtn">Delete</button>
    </div>
  </div>
</div>

<style>
.custom-modal { display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:1000; justify-content:center; align-items:center; }
.custom-modal-content { background:#fff; padding:20px; border-radius:5px; width:400px; position:relative;   max-height:80vh;         /* limit modal height */
    overflow-y:auto;       top:30px;}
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
    const modalName = document.getElementById('modal_name');
    const modalEmail = document.getElementById('modal_email');
    const modalPhone = document.getElementById('modal_phone');
    const modalRole = document.getElementById('modal_role');
    const modalIsBanned = document.getElementById('modal_is_banned');
   const modalAddress = document.getElementById('modal_address');
    const modalCountry = document.getElementById('modal_country');
    let deleteUserId = null;

    // Open Add Modal
    // document.getElementById('openAddModal').addEventListener('click', () => {
    //     modalTitle.textContent = "Add User";
    //     modalForm.action = "{{ route('users.add') }}";
    //     modalName.value = '';
    //     modalEmail.value = '';
    //     modalPhone.value = '';
    //     modalRole.value = 'user';
    //      modalCountry.value = '';
    //     modalIsBanned.value = '0';
    //      modalAddress.value = '';
    //     modal.style.display = 'flex';
    // });

    // Open Edit Modal
    document.querySelectorAll('.editUserBtn').forEach(btn => {
        btn.addEventListener('click', async function() {
            const id = this.dataset.id;
            const res = await fetch(`/users/get/${id}`);
            const data = await res.json();

            modalTitle.textContent = "Edit User";
            modalForm.action = `/users/edit/${id}`;
            modalName.value = data.name || '';
            modalEmail.value = data.email || '';
            modalPhone.value = data.phone || '';
            modalRole.value = data.role || 'user';
            modalIsBanned.value = data.is_banned || '0';
             modalCountry.value = data.country || ''; 
            modalAddress.value = data.address || '';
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
    document.querySelectorAll('.deleteUserBtn').forEach(btn => {
        btn.addEventListener('click', function() {
            deleteUserId = this.dataset.id;
            deleteModal.style.display = 'flex';
        });
    });

    // Confirm Delete
    document.getElementById('confirmDeleteBtn').addEventListener('click', async function() {
        try {
            const res = await fetch(`/users/delete/${deleteUserId}`, {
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
