@extends('layouts.dashboard')
@section('title', 'Terms & Conditions')
@section('content')

<div class="pc-container">
  <div class="pc-content">
    <div class="page-header">
      <div class="page-block">
        <div class="page-header-title">
          <h5 class="mb-0">Terms & Conditions</h5>
        </div>
        <ul class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
          <li class="breadcrumb-item">Terms</li>
        </ul>
      </div>
    </div>

    <div class="card">
      <div class="card-body">
        <form method="POST" action="{{ route('admin.terms.update') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label">Content</label>
                <textarea name="content" class="form-control" rows="10">{{ $page->content ?? '' }}</textarea>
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
.card {
    border-radius: 0.75rem;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    padding: 1.5rem;
    margin-bottom: 2rem;
}

.card-body { padding: 1rem; }

.form-label { font-weight: 600; margin-bottom: 0.5rem; }

textarea.form-control { border-radius: 0.5rem; resize: vertical; }

button.btn { border-radius: 0.5rem; padding: 0.5rem 1.5rem; }
</style>

@endsection
