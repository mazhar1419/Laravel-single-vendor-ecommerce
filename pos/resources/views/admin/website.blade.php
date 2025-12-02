@extends('layouts.dashboard')
@section('title','Website')
@section('content')

<div class="pc-container">
  <div class="pc-content">
    <div class="page-header">
      <div class="page-block">
        <div class="page-header-title">
          <h5 class="mb-0">Website Settings</h5>
        </div>
        <ul class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
          <li class="breadcrumb-item">Website</li>
        </ul>
      </div>
    </div>

    <div class="card">
      <div class="card-body">
        <form method="POST" action="{{ route('admin.website.update') }}" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label class="form-label">Name</label>
                <input type="text" name="name" value="{{ $website->name ?? '' }}" class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label">Phone</label>
                <input type="text" name="phone" value="{{ $website->phone ?? '' }}" class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label">WhatsApp</label>
                <input type="text" name="whatsapp" value="{{ $website->whatsapp ?? '' }}" class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label">Address</label>
                <input type="text" name="address" value="{{ $website->address ?? '' }}" class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" value="{{ $website->email ?? '' }}" class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label">Facebook Page Name</label>
                <input type="text" name="facebook" value="{{ $website->facebook ?? '' }}" class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label">Facebook Url</label>
                <input type="text" name="facebook_url" value="{{ $website->facebook_url ?? '' }}" class="form-control">
            </div>
            <div class="mb-3">
                <label class="form-label">Logo</label>
                <input type="file" name="logo" class="form-control">
                @if(isset($website->logo))
                    <img src="{{ asset($website->logo) }}" alt="Logo" style="height:50px;margin-top:5px;">
                @endif
            </div>
            <div class="text-end">
                <button class="btn btn-success">Save</button>
            </div>
        </form>
      </div>
    </div>
  </div>
</div>

<style>
/* Card styling consistent with other pages */
.card {
    border-radius: 0.75rem;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    padding: 1.5rem;
    margin-bottom: 2rem;
}

.card-body {
    padding: 1rem;
}

.form-label {
    font-weight: 600;
    margin-bottom: 0.5rem;
}

input.form-control {
    border-radius: 0.5rem;
    padding: 0.5rem 1rem;
}

button.btn {
    border-radius: 0.5rem;
    padding: 0.5rem 1.5rem;
}
</style>

@endsection
