@extends('layouts.dashboard')
@section('title', 'Dashboard')
@section('content')

<div class="pc-container">
  <div class="pc-content">

    <!-- [ breadcrumb ] start -->
    <div class="page-header">
      <div class="page-block">
        <div class="page-header-title">
          <h5 class="mb-0 font-medium">Dashboard</h5>
        </div>
        <ul class="breadcrumb">
          <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">Home</a></li>
          <li class="breadcrumb-item"  aria-current="page">Dashboard</li>
        </ul>
      </div>
    </div>
    <!-- [ breadcrumb ] end -->

    <!-- [ Main Content ] start -->
    <div class="grid grid-cols-12 gap-x-6">
      
      <!-- Total Orders -->
      <div class="col-span-12 xl:col-span-4 md:col-span-6">
        <div class="card">
          <div class="card-header !pb-0 !border-b-0">
            <h5>Total Orders</h5>
          </div>
          <div class="card-body">
            <h3 class="font-light mb-0">{{ $totalOrders }}</h3>
          </div>
        </div>
      </div>

      <!-- Pending Orders -->
      <div class="col-span-12 xl:col-span-4 md:col-span-6">
        <div class="card">
          <div class="card-header !pb-0 !border-b-0">
            <h5>Pending Orders</h5>
          </div>
          <div class="card-body">
            <h3 class="font-light mb-0 text-warning-500">{{ $totalPending }}</h3>
          </div>
        </div>
      </div>

      <!-- Delivered Orders -->
      <div class="col-span-12 xl:col-span-4 md:col-span-6">
        <div class="card">
          <div class="card-header !pb-0 !border-b-0">
            <h5>Delivered Orders</h5>
          </div>
          <div class="card-body">
            <h3 class="font-light mb-0 text-success-500">{{ $totalDelivered }}</h3>
          </div>
        </div>
      </div>

      <!-- Shipped Orders -->
      <div class="col-span-12 xl:col-span-4 md:col-span-6">
        <div class="card">
          <div class="card-header !pb-0 !border-b-0">
            <h5>Shipped Orders</h5>
          </div>
          <div class="card-body">
            <h3 class="font-light mb-0">{{ $totalShipped }}</h3>
          </div>
        </div>
      </div>

      <!-- Confirmed Orders -->
      <div class="col-span-12 xl:col-span-4 md:col-span-6">
        <div class="card">
          <div class="card-header !pb-0 !border-b-0">
            <h5>Confirmed Orders</h5>
          </div>
          <div class="card-body">
            <h3 class="font-light mb-0">{{ $totalConfirmed }}</h3>
          </div>
        </div>
      </div>

      <!-- Canceled Orders -->
      <div class="col-span-12 xl:col-span-4 md:col-span-6">
        <div class="card">
          <div class="card-header !pb-0 !border-b-0">
            <h5>Canceled Orders</h5>
          </div>
          <div class="card-body">
            <h3 class="font-light mb-0 text-danger-500">{{ $totalCancel }}</h3>
          </div>
        </div>
      </div>

      <!-- Latest Orders -->
      <div class="col-span-12">
        <div class="card">
          <div class="card-header">
            <h5>Latest Orders</h5>
          </div>
          <div class="card-body">
            @forelse($latestOrders as $order)
              <div class="border rounded-md p-4 mb-4 bg-light hover:shadow transition">
                <div class="flex flex-col md:flex-row justify-between md:items-center">
                  
                  <!-- Left Info -->
                  <div class="mb-3 md:mb-0">
                    <h6 class="font-semibold mb-1">Order #{{ $order->id }}</h6>
                    <p class="mb-1"><strong>Customer:</strong> {{ $order->customer_name }}</p>
                    <p class="mb-1"><strong>Email:</strong> {{ $order->customer_email }}</p>
                    <p class="mb-1"><strong>Address:</strong> {{ $order->customer_address }}</p>
                  </div>

                  <!-- Right Info -->
                  <div class="text-right">
                    <span class="badge 
                      @if($order->status == 'pending') bg-warning 
                      @elseif($order->status == 'delivered') bg-success 
                      @elseif($order->status == 'cancel') bg-danger 
                      @elseif($order->status == 'shipped') bg-primary 
                      @else bg-secondary @endif">
                      {{ ucfirst($order->status) }}
                    </span>
                    <p class="text-muted text-sm mt-2">
                      {{ \Carbon\Carbon::parse($order->created_at)->format('d M Y H:i') }}
                    </p>
                  </div>

                </div>
              </div>
            @empty
              <p class="text-center text-muted">No recent orders</p>
            @endforelse
          </div>
        </div>
      </div>

    </div>
    <!-- [ Main Content ] end -->

  </div>
</div>

@endsection
