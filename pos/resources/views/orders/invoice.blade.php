<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice #{{ $order->id }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Bootstrap CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        .invoice-header {
            border-bottom: 2px solid #4CAF50;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .invoice-header h2 {
            color: #4CAF50;
        }
        .table th, .table td {
            vertical-align: middle !important;
        }
        .total-table th {
            width: 200px;
        }
        .print-btn {
            margin-bottom: 20px;
        }
        @media print {
            .print-btn {
                display: none;
            }
        }
        ul.attributes-list {
            margin: 0;
            padding-left: 15px;
        }
    </style>
</head>
<body>
    <div class="container">
        <button class="btn btn-success print-btn" onclick="window.print()">Print Invoice</button>

        <div class="invoice-header text-center">
            <h2>Invoice #{{ $order->id }}</h2>
            <p><strong>Date:</strong> {{ \Carbon\Carbon::parse($order->created_at)->format('d M, Y h:i A') }}</p>
        </div>

        <div class="row mb-4">
            <div class="col-md-6">
                <h5>Customer Details</h5>
                <p><strong>Name:</strong> {{ $order->customer_name ?? 'Guest' }}</p>
                <p><strong>Phone:</strong> {{ $order->customer_phone ?? 'N/A' }}</p>
                <p><strong>Address:</strong> {{ $order->shipping_address ?? 'N/A' }}</p>
                <p><strong>Email:</strong> {{ $order->customer_email ?? 'N/A' }}</p>
            </div>
            <div class="col-md-6 text-end">
                <h5>Payment Info</h5>
                <p><strong>Payment Method:</strong> {{ ucfirst($order->payment_method) }}</p>
                <p><strong>Status:</strong> {{ ucfirst($order->status) }}</p>
            </div>
        </div>

        <h5>Order Items</h5>
        <table class="table table-bordered">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Product Name</th>
                    <th>Attributes</th>
                    <th>Qty</th>
                    <th>Price (Tk)</th>
                    <th>Subtotal (Tk)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $key => $item)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $item->name }} (SKU:{{ $item->sku }})</td>
                        <td>
                            @if(isset($item->attributes) && count($item->attributes))
                                <ul class="attributes-list">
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
                        <td>{{ number_format($item->subtotal, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="row justify-content-end mt-4">
            <div class="col-md-6">
                <table class="table total-table">
                    <tr>
                        <th>Subtotal:</th>
                        <td>{{ number_format($order->grand_total + $order->voucher_amount, 2) }} Tk</td>
                    </tr>
                    <tr>
                        <th>Shipping Charge:</th>
                        <td>{{ number_format($order->shipping_amount, 2) }} Tk ({{ $order->shipping_area }})</td>
                    </tr>
                    <tr>
                        <th>Voucher:</th>
                        <td>{{ number_format($order->voucher_amount, 2) }} Tk</td>
                    </tr>
                    <tr>
                        <th>Grand Total:</th>
                        <td><strong>{{ number_format($order->grand_total, 2) }} Tk</strong></td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="text-center mt-5">
            <p>Thank you for your purchase!</p>
            <p>Powered by {{ $website->name ?? config('app.name') }}</p>
        </div>
    </div>
</body>
</html>
