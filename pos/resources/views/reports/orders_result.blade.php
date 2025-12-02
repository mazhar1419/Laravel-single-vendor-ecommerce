@extends('layouts.app')
@section('title', 'Order Report')
@section('content')

<div class="container my-4">
  <h4 class="mb-4">Order Report</h4>
  <table class="table table-bordered table-hover">
    <thead class="bg-primary text-white">
      <tr>
        <th>Product</th>
        <th>User</th>
        <th>Total Quantity</th>
        <th>Total Amount (৳)</th>
        <th>Attributes</th>
      </tr>
    </thead>
    <tbody>
      @forelse($results as $item)
      <tr>
        <td>{{ $item->product_name }}</td>
        <td>{{ $item->user_name }}</td>
        <td>{{ $item->total_quantity }}</td>
        <td>৳{{ number_format($item->total_amount, 2) }}</td>
        <td>
          @if(!empty($item->attributes))
            {{ implode(', ', $item->attributes) }}
          @else
            -
          @endif
        </td>
      </tr>
      @empty
      <tr>
        <td colspan="5" class="text-center">No data found</td>
      </tr>
      @endforelse
    </tbody>
  </table>
</div>

@endsection
