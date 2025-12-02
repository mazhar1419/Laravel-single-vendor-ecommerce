@extends('layouts.app')
@section('title', 'Track Order')
@section('content')

<div class="container pt-5">
    <h2 class="mb-4">Track Your Order</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('track.order') }}" method="POST" class="mb-5">
        @csrf
        <div class="form-group">
            <label for="phone">Phone Number Used in Order</label>
            <input type="text" class="form-control" name="phone" id="phone" placeholder="Enter your phone number" required>
        </div>
        <button type="submit" class="btn btn-primary">Track Orders</button>
    </form>

    @isset($orders)
        <h4 class="mb-3">Active Orders</h4>
        @foreach($orders as $order)
            <div class="card mb-3">
                <div class="card-header">
                    Order #{{ $order->id }} - Status: <strong>{{ ucfirst($order->status) }}</strong>
                </div>
                <div class="card-body">
                    <p><strong>Subtotal:</strong> Tk{{ number_format($order->subtotal, 2) }}</p>
                    <p><strong>Shipping:</strong> Tk{{ number_format($order->shipping_amount, 2) }}</p>
                    <p><strong>Voucher Discount:</strong> Tk{{ number_format($order->voucher_amount, 2) }}</p>
                    <p><strong>Total Amount:</strong> Tk{{ number_format($order->total_amount, 2) }}</p>
                    <p><strong>Payment Method:</strong> {{ ucfirst($order->payment_method) }}</p>
                    <p><strong>Ordered At:</strong> {{ date('d M Y', strtotime($order->created_at)) }}</p>
                </div>
            </div>
        @endforeach
    @endisset
</div>

@endsection
