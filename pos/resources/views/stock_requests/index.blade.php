@extends('layouts.dashboard')
@section('title', 'Stock Requests')
@section('content')

<style>
/* Search Form */
form.mb-3.d-flex.gap-2 {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 20px;
    padding-left:50px;
    padding-right:50px;
    align-items: center;
}

form.mb-3.d-flex.gap-2 input[type="text"] {
    flex: 1;
    padding: 8px 12px;
    border: 1px solid #ccc;
    border-radius: 4px;
}

form.mb-3.d-flex.gap-2 button,
form.mb-3.d-flex.gap-2 a.btn {
    padding: 8px 16px;
    border-radius: 4px;
    border: none;
    cursor: pointer;
}

form.mb-3.d-flex.gap-2 button.btn-primary {
    background-color: #4CAF50;
    color: #fff;
}

.pagination {
    display: flex;
    justify-content: center;
    gap: 5px;
    list-style: none;
    padding-left: 0;
    margin-top: 20px;
}
</style>

<div class="pc-container">
    <div class="pc-content">
        <div class="page-header">
            <div class="page-block">
                <div class="page-header-title">
                    <h5 class="mb-0">Stock Requests</h5>
                </div>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item">Stock Requests</li>
                </ul>
            </div>
        </div>

        <div class="card">
            <form method="GET" class="mb-3 d-flex gap-2">
                <input type="text" name="search" class="form-control" placeholder="Search by Name, Product or Phone" value="{{ request('search') }}">
                <button type="submit" class="btn btn-primary">Search</button>
                <a href="{{ route('admin.stock.requests') }}" class="btn btn-secondary">Reset</a>
            </form>

            <div class="card-body">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Product Name</th>
                            <th>Customer Name</th>
                            <th>Phone</th>
                            <th>Attributes</th>
                            <th>Requested At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($stockRequests as $request)
                        <tr>
                            <td>{{ $request->id }}</td>
                            <td>{{ $request->product_name }}</td>
                            <td>{{ $request->name }}</td>
                            <td>{{ $request->phone }}</td>
                            <td>
                                @php
                                    $attrs = json_decode($request->attributes, true);
                                @endphp
                                @if($attrs)
                                    <ul style="padding-left:16px; margin:0;">
                                        @foreach($attrs as $attr)
                                            <li>{{ $attr['name'] }}: {{ $attr['option'] }}</li>
                                        @endforeach
                                    </ul>
                                @else
                                    -
                                @endif
                            </td>
                          <td>{{ \Carbon\Carbon::parse($request->created_at)->format('d-m-Y H:i') }}</td>

                            <td>
                                <button class="btn btn-sm btn-danger deleteStockBtn" data-id="{{ $request->id }}">Delete</button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center">No stock requests found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="mt-3 d-flex justify-content-center">
                    {{ $stockRequests->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="custom-modal">
    <div class="custom-modal-content">
        <span class="custom-close">&times;</span>
        <h5>Delete Stock Request</h5>
        <p>Are you sure you want to delete this stock request?</p>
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
    const deleteModal = document.getElementById('deleteModal');
    let deleteRequestId = null;

    document.querySelectorAll('.deleteStockBtn').forEach(btn => {
        btn.addEventListener('click', function() {
            deleteRequestId = this.dataset.id;
            deleteModal.style.display = 'flex';
        });
    });

    document.getElementById('confirmDeleteBtn').addEventListener('click', async function() {
        try {
          const res = await fetch(`/stock-requests/delete/${deleteRequestId}`, {
    method: 'DELETE',
    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
});
            const data = await res.json();
            if(data.success) {
                showToast(data.message);
                location.reload();
            } else {
                alert(data.message || 'Failed to delete');
            }
        } catch(e) {
            alert('Failed to delete');
        }
    });

    document.querySelectorAll('.custom-close, .closeDeleteModal').forEach(btn => {
        btn.addEventListener('click', () => deleteModal.style.display = 'none');
    });

    window.addEventListener('click', e => {
        if(e.target === deleteModal) deleteModal.style.display = 'none';
    });
});
</script>
@endpush
