@extends('layouts.dashboard')
@section('title', 'Messages')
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
.status-badge {
    padding: 4px 10px;
    border-radius: 12px;
    font-size: 12px;
    font-weight: 500;
    color: #fff;
    display: inline-block;
}

.status-badge.read {
    background-color: #28a745; /* green */
}

.status-badge.unread {
    background-color: #84027E; /* red */
}

</style>

<div class="pc-container">
    <div class="pc-content">
        <div class="page-header">
            <div class="page-block">
                <div class="page-header-title">
                    <h5 class="mb-0">Messages</h5>
                </div>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item">Messages</li>
                </ul>
            </div>
        </div>

        <div class="card">
            <div class="card-header flex justify-between items-center">
                <h5>Message List</h5>
            </div>

            <form method="GET" class="mb-3 d-flex gap-2">
                <input type="text" name="search" class="form-control" placeholder="Search by Name/Email/Subject" value="{{ request('search') }}">
                <button type="submit" class="btn btn-primary">Search</button>
                <a href="{{ route('admin.messages') }}" class="btn btn-secondary">Reset</a>
            </form>

            <div class="card-body">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Subject</th>
                            <th>Status</th>
                            <th>Received At</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($messages as $msg)
                        <tr>
                            <td>{{ $msg->id }}</td>
                            <td>{{ $msg->name }}</td>
                            <td>{{ $msg->email }}</td>
                            <td>{{ $msg->subject }}</td>
                          <td>
    @if($msg->is_read)
        <span class="status-badge read">Read</span>
    @else
        <span class="status-badge unread">Unread</span>
    @endif
</td>

                            <td>{{ \Carbon\Carbon::parse($msg->created_at)->format('d-m-Y H:i') }}</td>
                            <td>
    <button class="btn btn-sm btn-primary readMessageBtn" data-id="{{ $msg->id }}">Read</button>
    <button class="btn btn-sm btn-success replyMessageBtn" data-id="{{ $msg->id }}" data-email="{{ $msg->email }}" data-name="{{ $msg->name }}">Reply</button>
</td>

                        </tr>
                        @endforeach
                    </tbody>
                </table>

 <div class="mt-3 d-flex justify-content-center">
    {{ $messages->links() }}
</div>
            </div>
        </div>
    </div>
</div>

<!-- Read Message Modal -->
<div id="readModal" class="custom-modal">
    <div class="custom-modal-content">
        <span class="custom-close">&times;</span>
        <h5 id="modalTitle">Message Details</h5>
        <div id="modalBody">
            <p><strong>From:</strong> <span id="msgName"></span></p>
            <p><strong>Email:</strong> <span id="msgEmail"></span></p>
            <p><strong>Subject:</strong> <span id="msgSubject"></span></p>
            <p><strong>Message:</strong></p>
            <p id="msgContent"></p>
            <p><strong>Received At:</strong> <span id="msgTime"></span></p>
        </div>
    </div>
</div>

<!-- Send Email Modal -->
<div id="emailModal" class="custom-modal">
    <div class="custom-modal-content">
        <span class="custom-close">&times;</span>
        <h5>Send Email</h5>
        <form id="sendEmailForm">
            @csrf
            <input type="hidden" name="message_id" id="emailMsgId">
            <div class="mb-2">
                <label>To</label>
                <input type="email" name="to_email" id="toEmail" class="form-control" readonly>
            </div>
            <div class="mb-2">
                <label>Subject</label>
                <input type="text" name="subject" id="emailSubject" class="form-control" required>
            </div>
            <div class="mb-2">
                <label>Message</label>
                <textarea name="message" id="emailBody" class="form-control" rows="5" required></textarea>
            </div>
            <button type="submit" class="btn btn-success">Send</button>
        </form>
    </div>
</div>


<style>
.custom-modal { display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:1000; justify-content:center; align-items:center; }
.custom-modal-content { background:#fff; padding:20px; border-radius:5px; width:500px; position:relative; max-height:80%; overflow-y:auto; }
.custom-close { position:absolute; top:10px; right:15px; font-size:20px; cursor:pointer; }
</style>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const readModal = document.getElementById('readModal');

    // Open Read Modal
    document.querySelectorAll('.readMessageBtn').forEach(btn => {
        btn.addEventListener('click', async function() {
            const id = this.dataset.id;
            const res = await fetch(`/admin/messages/${id}`);
            const data = await res.json();

            document.getElementById('msgName').textContent = data.data.name;
            document.getElementById('msgEmail').textContent = data.data.email;
            document.getElementById('msgSubject').textContent = data.data.subject;
            document.getElementById('msgContent').textContent = data.data.message;
            document.getElementById('msgTime').textContent = new Date(data.data.created_at).toLocaleString();

            this.closest('tr').querySelector('span.badge').classList.remove('badge-danger');
            this.closest('tr').querySelector('span.badge').classList.add('badge-success');
            this.closest('tr').querySelector('span.badge').textContent = 'Read';

            readModal.style.display = 'flex';
        });
    });

    // Close modal
    document.querySelectorAll('.custom-close').forEach(btn => {
        btn.addEventListener('click', () => { readModal.style.display = 'none'; });
    });

    window.addEventListener('click', e => { if(e.target === readModal) readModal.style.display = 'none'; });
});
</script>

<script>
    const emailModal = document.getElementById('emailModal');

document.querySelectorAll('.replyMessageBtn').forEach(btn => {
    btn.addEventListener('click', function() {
        const id = this.dataset.id;
        const email = this.dataset.email;
        const name = this.dataset.name;

        document.getElementById('emailMsgId').value = id;
        document.getElementById('toEmail').value = email;
        document.getElementById('emailSubject').value = `Re: ${name}`;
        document.getElementById('emailBody').value = '';

        emailModal.style.display = 'flex';
    });
});

// Close modal
document.querySelectorAll('.custom-close').forEach(btn => {
    btn.addEventListener('click', () => { 
        readModal.style.display = 'none'; 
        emailModal.style.display = 'none';
    });
});

window.addEventListener('click', e => { 
    if(e.target === readModal) readModal.style.display = 'none'; 
    if(e.target === emailModal) emailModal.style.display = 'none'; 
});

// Send Email AJAX
document.getElementById('sendEmailForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    const formData = new FormData(this);

    const res = await fetch("{{ route('admin.messages.sendEmail') }}", {
        method: "POST",
        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        body: formData
    });
    const data = await res.json();
    if(data.success){
        alert('Email sent successfully!');
        emailModal.style.display = 'none';
    } else {
        alert('Failed to send email.');
    }
});

</script>
@endpush
