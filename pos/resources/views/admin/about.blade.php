@extends('layouts.dashboard')
@section('title', 'About')
@section('content')

<div class="pc-container">
  <div class="pc-content">
    <div class="page-header">
      <div class="page-block">
        <div class="page-header-title">
          <h5 class="mb-0">About</h5>
        </div>
        <ul class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
          <li class="breadcrumb-item">About</li>
        </ul>
      </div>
    </div>

    <div class="card">
      <div class="card-body">
        <form method="POST" action="{{ route('admin.about.update') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label">Short About</label>
                <textarea name="short_about" class="form-control" rows="3">{{ $about->short_about ?? '' }}</textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Long About</label>
                <textarea name="long_about" class="form-control" rows="6">{{ $about->long_about ?? '' }}</textarea>
            </div>
             <div class="mb-3">
                <label class="form-label">Headline</label>
                <textarea name="headline" class="form-control" rows="3">{{ $about->headline ?? '' }}</textarea>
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
/* Card styling consistent with Categories page */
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

textarea.form-control {
    border-radius: 0.5rem;
    resize: vertical;
}

button.btn {
    border-radius: 0.5rem;
    padding: 0.5rem 1.5rem;
}
</style>

@endsection
