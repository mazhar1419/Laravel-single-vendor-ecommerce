@extends('layouts.dashboard')
@section('title', 'Customer Queries')
@section('content')

<div class="pc-container">
  <div class="pc-content">
    <div class="page-header">
      <div class="page-block">
        <div class="page-header-title">
          <h5 class="mb-0">Customer Queries</h5>
        </div>
        <ul class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
          <li class="breadcrumb-item">Customer Queries</li>
        </ul>
      </div>
    </div>

    <div class="card">
      <div class="card-body px-4">
        <table class="table table-bordered table-striped">
          <thead>
            <tr>
              <th>#</th>
              <th>Query</th>
              <th>Status</th>
              <th>Date</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            @foreach($queries as $query)
            <tr>
              <td>{{ $query->id }}</td>
              <td>{{ $query->query }}</td>
              <td>
                @if($query->is_read)
                  <span class="badge bg-success">Read</span>
                @else
                  <span class="badge bg-warning">Unread</span>
                @endif
              </td>
              <td>{{ $query->created_at }}</td>
              <td>
                @if(!$query->is_read)
                <button class="btn btn-sm btn-success mark-read" data-id="{{ $query->id }}">Mark as Read</button>
                @endif
                <button class="btn btn-sm btn-danger delete-query" data-id="{{ $query->id }}">Delete</button>
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>

        <div class="mt-3 d-flex justify-content-center">
            {{ $queries->links() }}
        </div>
      </div>
    </div>
  </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Mark as read
    document.querySelectorAll('.mark-read').forEach(btn => {
        btn.addEventListener('click', async function() {
            const id = this.dataset.id;
            try {
                const res = await fetch(`/queries/mark-read/${id}`, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
                });
                const data = await res.json();
                if (data.success) location.reload();
            } catch (err) { alert('Failed to mark as read'); }
        });
    });

    // Delete query
    document.querySelectorAll('.delete-query').forEach(btn => {
        btn.addEventListener('click', async function() {
            if (!confirm('Are you sure you want to delete this query?')) return;
            const id = this.dataset.id;
            try {
                const res = await fetch(`/queries/delete/${id}`, {
                    method: 'DELETE',
                    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
                });
                const data = await res.json();
                if (data.success) location.reload();
            } catch (err) { alert('Failed to delete'); }
        });
    });
});
</script>
@endpush
