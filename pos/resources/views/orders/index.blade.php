@extends('layouts.dashboard')
@section('title', 'Orders')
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

/* Order List Cards */
.order-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
    padding: 0 20px;
}
.order-card {
    display: flex;
    justify-content: space-between;
    align-items: center;
    border: 1px solid #e5e7eb;
    border-radius: 8px;
    padding: 12px 16px;
    background: #fff;
    width: 100%;
}
.order-info {
    display: flex;
    flex-direction: column;
    gap: 4px;
}
.order-info h6 {
    margin: 0;
    font-size: 16px;
    font-weight: 600;
}
.order-info p {
    margin: 2px 0;
    font-size: 14px;
    color: #555;
}
.badge {
    padding: 2px 8px;
    border-radius: 12px;
    font-size: 12px;
    color: #fff;
}
.bg-warning { background-color: #f0ad4e; }
.bg-info { background-color: #5bc0de; }
.bg-primary { background-color: #0275d8; }
.bg-success { background-color: #5cb85c; }
.bg-danger { background-color: #d9534f; }
.bg-secondary { background-color: #6c757d; }
.text-dark { color: #343a40; }

/* Action Buttons */
.order-actions {
    display: flex;
    gap: 6px;
    align-items: center;
    margin-left: auto;
    flex-wrap: wrap;
    margin-top: 0;
}

/* Responsive: stack on small screens */
@media (max-width: 576px) {
    .order-card {
        flex-direction: column;
        align-items: flex-start;
    }
    .order-actions {
        margin-left: 0;
        width: 100%;
        justify-content: flex-start;
        margin-top: 8px;
    }
    .order-actions button,
    .order-actions a {
        flex: 1 1 auto;
        min-width: 0;
    }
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

/* Modal */
.custom-modal { display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:1000; justify-content:center; align-items:center; }
.custom-modal-content { background:#fff; padding:20px; border-radius:5px; width:400px; position:relative; }
.custom-close { position:absolute; top:10px; right:15px; font-size:20px; cursor:pointer; }
</style>

<div class="pc-container">
  <div class="pc-content">
    <div class="page-header">
      <div class="page-block">
        <div class="page-header-title">
          <h5 class="mb-0">Orders</h5>
        </div>
        <ul class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
          <li class="breadcrumb-item">Orders</li>
        </ul>
      </div>
    </div>

    <div class="card">
      <div class="card-header flex justify-between items-center">
        <h5>Orders List</h5>
      </div>

      <!-- Search Form -->
      <form method="GET" class="mb-3 d-flex gap-2">
        <input type="text" name="search" class="form-control" placeholder="Search by ID, Name, Phone" value="{{ request('search') }}">
        <button type="submit" class="btn btn-primary">Search</button>
        <a href="{{ route('orders.index') }}" class="btn btn-secondary">Reset</a>
      </form>

      <div class="card-body">
        <div class="order-list">
          @forelse($orders as $order)
          <div class="order-card">
            <div class="order-info">
              <h6>Order #{{ $order->id }}</h6>
              <p><strong>Customer:</strong> {{ $order->name ?? 'Guest' }}</p>
              <p><strong>Total:</strong> ৳{{ number_format($order->total_amount, 2) }}</p>
              <p>
                <strong>Status:</strong>
                <span class="badge
                  @if($order->status == 'pending') bg-warning
                  @elseif($order->status == 'confirmed') bg-info
                  @elseif($order->status == 'shipped') bg-primary
                  @elseif($order->status == 'delivered') bg-success
                  @elseif($order->status == 'cancelled') bg-danger
                  @elseif($order->status == 'refunded') bg-secondary
                  @else bg-light text-dark @endif">
                  {{ ucfirst($order->status) }}
                </span>
              </p>
              <p style="font-size:12px; color:#555;"><strong>Date:</strong> {{ \Carbon\Carbon::parse($order->created_at)->format('d M, Y h:i A') }}</p>
            </div>
            <div class="order-actions">
              @if(auth()->user()->role === 'admin')
              <button class="btn btn-sm btn-primary changeStatusBtn" data-id="{{ $order->id }}" data-status="{{ $order->status }}">Change Status</button>
              @endif
              <a href="{{ route('dashboard.orders.invoice', $order->id) }}" target="_blank" class="btn btn-sm btn-success">Invoice</a>
            </div>
          </div>
          @empty
            <p class="text-center text-muted col-span-12">No orders found</p>
          @endforelse
        </div>

        <!-- Pagination -->
        <div class="mt-3 d-flex justify-content-center">
          {{ $orders->links() }}
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Status Change Modal -->
<div id="statusModal" class="custom-modal">
  <div class="custom-modal-content">
    <span class="custom-close">&times;</span>
    <h5>Change Order Status</h5>
    <form id="statusForm">
      @csrf
      <input type="hidden" name="order_id" id="modal_order_id">
      <div class="mb-3">
        <label for="new_status">Select New Status</label>
        <select name="status" id="new_status" class="form-control" required>
          <option value="pending">Pending</option>
          <option value="confirmed">Confirmed</option>
          <option value="shipped">Shipped</option>
          <option value="delivered">Delivered</option>
          <option value="cancelled">Cancelled</option>
          <option value="refunded">Refunded</option>
        </select>
      </div>
      <div class="text-end">
        <button type="submit" class="btn btn-primary">Update Status</button>
      </div>
    </form>
  </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('statusModal');
    const closeModalBtns = document.querySelectorAll('.custom-close');
    const statusForm = document.getElementById('statusForm');
    const modalOrderId = document.getElementById('modal_order_id');
    const newStatus = document.getElementById('new_status');

    // Open modal
    document.querySelectorAll('.changeStatusBtn').forEach(btn => {
        btn.addEventListener('click', function() {
            modal.style.display = 'flex';
            modalOrderId.value = this.dataset.id;
            newStatus.value = this.dataset.status;
        });
    });

    // Close modal
    closeModalBtns.forEach(btn => btn.addEventListener('click', () => modal.style.display = 'none'));
    window.addEventListener('click', e => { if (e.target === modal) modal.style.display = 'none'; });

    // Submit form
    statusForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        try {
            const res = await fetch("{{ route('orders.update.status') }}", {
                method: 'POST',
                headers: {'X-CSRF-TOKEN': '{{ csrf_token() }}'},
                body: formData
            });
            const data = await res.json();
            if (data.success) {
                showToast(data.message);
                setTimeout(() => location.reload(), 1000);
            } else {
                alert(data.message || 'Failed to update');
            }
        } catch (e) {
            alert('Something went wrong');
        }
    });
});
</script>
@endpush
