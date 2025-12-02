@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Order #{{ $order->id }}</h2>

    <div class="card mb-4">
        <div class="card-header">Order Details</div>
        <div class="card-body">
            <p><strong>Name:</strong> {{ $order->customer_name ?? 'Guest' }}</p>
            <p><strong>Phone:</strong> {{ $order->customer_phone ?? 'N/A' }}</p>
            <p><strong>Address:</strong> {{ $order->shipping_address ?? 'N/A' }}</p>
            <p><strong>Email:</strong> {{ $order->customer_email ?? 'N/A' }}</p>
            <p><strong>Date:</strong> {{ \Carbon\Carbon::parse($order->created_at)->format('d M, Y h:i A') }}</p>
            <p><strong>Payment Method:</strong> {{ ucfirst($order->payment_method) }}</p>
        </div>
    </div>

    <h4>Items</h4>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Product</th>
                <th>Attributes</th>
                <th>Qty</th>
                <th>Price (Tk)</th>
                <th>Total (Tk)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $key => $item)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $item->name }}</td>
                    <td>
                        @if($item->attributes && $item->attributes->count())
                            <ul class="mb-0">
                                @foreach($item->attributes as $attr)
                                    <li>{{ $attr->option_name }} 
                                       
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            N/A
                        @endif
                    </td>
                    <td>{{ $item->qty }}</td>
                    <td>{{ number_format($item->price, 2) }}</td>
                    <td>{{ number_format($item->price * $item->qty, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="row mt-4">
        <div class="col-md-6 offset-md-6">
            <table class="table">
                <tr>
                    <th>Subtotal:</th>
                    <td>{{ number_format($order->subtotal, 2) }} Tk</td>
                </tr>
                <tr>
                    <th>Shipping Charge:</th>
                    <td>{{ number_format($order->shipping_amount, 2) }} Tk</td>
                </tr>
                <tr>
                    <th>Voucher:</th>
                    <td>- {{ number_format($order->voucher_amount, 2) }} Tk</td>
                </tr>
                <tr>
                    <th>Grand Total:</th>
                    <td><strong>{{ number_format($order->grand_total, 2) }} Tk</strong></td>
                </tr>
            </table>
        </div>
    </div>

    <a href="{{ '/' }}" class="btn btn-secondary">Back</a>
</div>
@endsection
