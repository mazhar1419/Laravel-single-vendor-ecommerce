@extends('layouts.dashboard')
@section('title', 'Push Notifications')
@section('content')

<div class="pc-container">
  <div class="pc-content">
    <div class="page-header">
      <div class="page-block">
        <div class="page-header-title">
          <h5 class="mb-0">Push Notifications</h5>
        </div>
        <ul class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
          <li class="breadcrumb-item">Push Notifications</li>
        </ul>
      </div>
    </div>

    <div class="card">
      <div class="card-header flex justify-between items-center">
        <h5>Send Notification to All Subscribers</h5>
      </div>

      <form id="pushForm" method="POST" class="mb-3 d-flex gap-2 px-4 py-3">
        @csrf
        <input type="text" name="message" class="form-control" placeholder="Type your notification message..." required>
        <button type="submit" class="btn btn-primary">Send</button>
      </form>

      <div class="card-body px-4">
        <div id="pushStatus" style="min-height:50px;"></div>
      </div>
    </div>
  </div>
</div>

<style>
form#pushForm {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    align-items: center;
}
form#pushForm input[type="text"] {
    flex: 1;
    padding: 8px 12px;
    border: 1px solid #ccc;
    border-radius: 4px;
    font-size: 14px;
}
form#pushForm input[type="text"]:focus {
    border-color: #4CAF50;
    outline: none;
}
form#pushForm button {
    padding: 8px 16px;
    border-radius: 4px;
    border: none;
    cursor: pointer;
    transition: background-color 0.3s;
}
form#pushForm button.btn-primary {
    background-color: #4CAF50;
    color: #fff;
}
form#pushForm button.btn-primary:hover {
    background-color: #45a049;
}
#pushStatus {
    margin-top: 10px;
    font-size: 14px;
    color: #555;
}
</style>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const pushForm = document.getElementById('pushForm');
    const pushStatus = document.getElementById('pushStatus');

    pushForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        pushStatus.textContent = "Sending notifications...";

        try {
            const res = await fetch("{{ route('push.notifyAll') }}", {
                method: "POST",
                body: formData,
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
            });
            const data = await res.json();

            // Count successes and failures
            const successCount = data.results.filter(r => r.status === 'success').length;
            const failedCount = data.results.filter(r => r.status === 'failed').length;

            pushStatus.innerHTML = `
                <strong>Total Subscribers:</strong> ${data.total} <br>
                <span style="color:green;">✅ Success: ${successCount}</span> |
                <span style="color:red;">❌ Failed: ${failedCount}</span>
            `;

        } catch (err) {
            pushStatus.textContent = "Failed to send notifications: " + err.message;
        }
    });
});
</script>
@endpush

