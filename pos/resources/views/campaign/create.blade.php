@extends('layouts.dashboard')

@section('title', 'Email Campaign')
@section('content')

<style>
    .campaign-container {
        padding: 20px 50px;
    }
    .form-group label {
        font-weight: 500;
    }
    .form-group input,
    .form-group textarea,
    .form-group select {
        border: 1px solid #ccc;
        border-radius: 4px;
        padding: 8px 12px;
        font-size: 14px;
        width: 100%;
    }
    .btn-primary {
        background-color: #4CAF50;
        border: none;
        padding: 8px 16px;
        font-size: 14px;
        border-radius: 4px;
        transition: background-color 0.3s;
    }
    .btn-primary:hover {
        background-color: #45a049;
    }
</style>

<div class="pc-container">
    <div class="pc-content">
        <div class="page-header">
            <div class="page-block">
                <div class="page-header-title">
                    <h5 class="mb-0">Email Campaign</h5>
                </div>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item">Email Campaign</li>
                </ul>
            </div>
        </div>

        <div class="card campaign-container">
            <h5>Create Email Campaign</h5>

            @if(session('success'))
                <div class="alert alert-success mt-2">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger mt-2">{{ session('error') }}</div>
            @endif

            <form method="POST" action="{{ route('campaign.send') }}">
                @csrf

                <div class="form-group mt-3">
                    <label>Subject:</label>
                    <input type="text" name="subject" required>
                </div>

                <div class="form-group mt-3">
                    <label>Message:</label>
                    <textarea name="message" rows="6" required></textarea>
                </div>

                <div class="form-group mt-3">
                    <label>Send To:</label>
                    <select name="recipient_type" required>
                        <option value="all">All Emails</option>
                        <option value="users">Registered Users</option>
                        <option value="subscribers">Newsletter Subscribers</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary mt-4">Send Campaign</button>
            </form>
        </div>
    </div>
</div>
@endsection
