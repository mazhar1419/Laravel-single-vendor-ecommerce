@extends('layouts.app')
@section('title', 'Checkout - ' . ($website->name ?? 'Bazaar'))

@section('content')
<div class="container-fluid bg-secondary mb-1">
    <div class="d-flex flex-column align-items-center justify-content-center" style="min-height:150px">
        <h1 class="font-weight-semi-bold text-uppercase mb-3">Checkout</h1>
        <div class="d-inline-flex">
            <p class="m-0"><a href="/">Home</a></p>
            <p class="m-0 px-2">-</p>
            <p class="m-0">Checkout</p>
        </div>
    </div>
</div>

<div class="container-fluid pt-5">
    <div class="row px-xl-5">
        <!-- Left column: Billing Information -->
        <div class="col-lg-8">
            <div class="card border-secondary mb-4 p-4">
                <h4 class="font-weight-semi-bold mb-4">Billing Information</h4>
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input id="name" name="name" class="form-control" value="{{ $user->name ?? '' }}" required>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input id="email" name="email" class="form-control" type="email" value="{{ $user->email ?? '' }}" readonly>
                </div>

                <div class="form-group">
                    <label for="phone">Phone</label>
                    <input id="phone" name="phone" class="form-control" type="tel" value="{{ $user->phone ?? '' }}">
                </div>

                @if($addresses->count())
                <div class="form-group">
                    <label for="locationSelect">Choose Saved Location</label>
                    <select id="locationSelect" class="custom-select">
                        <option value="">-- Select Location --</option>
                        @foreach($addresses as $address)
                        <option value="{{ $address->address }}">{{ $address->address }}</option>
                        @endforeach
                    </select>
                </div>
                @endif

                <div class="form-group">
                    <label for="address">Address</label>
                    <textarea id="address" name="address" class="form-control" rows="3" required>{{ old('address') ?? $user->address ?? '' }}</textarea>
                </div>
            </div>
        </div>

        <!-- Right column: Order Summary + Shipping + Voucher + Payment -->
        <div class="col-lg-4">
            <div class="mb-3">
        <a href="{{ route('cart.index') }}" class="btn btn-secondary">
            <i class="fa fa-arrow-left"></i> Back to Cart
        </a>
    </div>
            <form id="checkoutForm" method="POST" action="{{ route('checkout.submit') }}">
                @csrf
                <div class="card border-secondary mb-4">
                    <div class="card-header bg-secondary border-0">
                        <h4 class="font-weight-semi-bold m-0">Order Summary</h4>
                    </div>
                    <div class="card-body">
                        <p>Items in your cart: <strong id="cartItems">0</strong></p>
                        <p>Subtotal: <strong id="cartSubtotal">0</strong> TK</p>
                        <p>Shipping: <strong id="cartShipping">0</strong> TK</p>
                        <p>Voucher Discount: <strong id="cartVoucher">0</strong> TK</p>
                        <h5 class="font-weight-bold">Total: <span id="cartTotal">0</span> TK</h5>
                    </div>
                </div>

                <!-- Shipping select -->
                <div class="form-group">
                    <label for="shipping">Shipping Option</label>
                    <select id="shipping" name="shipping_id" class="custom-select" required>
                        <option value="">-- Select Shipping --</option>
                        @foreach($shippingOptions as $shipping)
                        <option value="{{ $shipping->id }}" data-value="{{ $shipping->value }}">
                            {{ $shipping->name }} ({{ $shipping->value }} TK)
                        </option>
                        @endforeach
                    </select>
                </div>

<!-- Available Vouchers -->
@if($vouchers->count() > 0)
<div id="availableVouchers" class="mb-3">
    <label>Available Vouchers:</label>
    <div class="d-flex flex-wrap gap-3">
        @foreach($vouchers as $voucher)
        <div class="voucher-card p-3" 
             data-id="{{ $voucher->id }}" 
             data-code="{{ $voucher->voucher_name }}" 
             style="cursor:pointer; min-width:220px; border-radius:12px; background:#f0f9f0; box-shadow:0 4px 10px rgba(0,0,0,0.1);">
            <h6 class="mb-1">{{ $voucher->voucher_name }}</h6>
            <p class="mb-1" style="font-size:14px;">
                Get <span style="color:#4CAF50;font-weight:600;">{{ $voucher->amount }} Taka</span> off 
                on shopping over <span style="color:#2196F3;font-weight:600;">{{ $voucher->shopping_limit }} Taka</span>
            </p>
            <small style="color:#555;font-size:12px;">Click to copy code and apply</small>
        </div>
        @endforeach
    </div>
</div>
@endif

<style>
.voucher-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 18px rgba(0,0,0,0.15);
    transition: all 0.3s ease;
}
</style>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const voucherInput = document.getElementById('voucher');
    const applyVoucherBtn = document.getElementById('applyVoucher');

    document.querySelectorAll('.voucher-card').forEach(card => {
        card.addEventListener('click', async () => {
            const code = card.dataset.code;
            voucherInput.value = code;

            // Copy to clipboard
            try {
                await navigator.clipboard.writeText(code);
            } catch(err) {
                console.warn('Clipboard write failed, fallback to manual copy.');
            }

            // Optionally auto-click apply button
            if(applyVoucherBtn){
                applyVoucherBtn.click();
            }
        });
    });
});
</script>
@endpush


<!-- Voucher input -->
<div class="form-group" id="voucherDiv">
    <label for="voucher">Voucher Code</label>
    <div class="input-group">
        <input type="hidden" id="voucher_id" class="form-control">
        <input type="text" id="voucher" class="form-control" placeholder="Enter voucher code">
        <div class="input-group-append">
            <button type="button" id="applyVoucher" class="btn btn-success">Apply</button>
        </div>
    </div>
    <small id="voucherMessage" class="text-success d-none"></small>
</div>


                <!-- Payment method -->
                <div class="form-group">
                    <label for="payment">Payment Method</label>
                    <select id="payment" name="payment_method" class="custom-select" required>
                        <option value="">-- Select Payment --</option>
                        <option value="cod">Cash on Delivery</option>
                        <option value="card">Credit/Debit Card</option>
                        <option value="bkash">bKash</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary py-3 px-5 mt-3 w-100">Place Order</button>
            </form>
        </div>
    </div>
</div>


<!-- Random Products Start -->
<div class="container-fluid pt-5">
    <h3 class="mb-4">You May Also Like</h3>
    <div class="row px-xl-5">
        @forelse($randomProducts as $product)
        <div class="col-lg-3 col-md-4 col-sm-6 col-6 mb-4">
            <div class="card h-100">
                <a href="/product/{{ $product->id }}">
                    <img class="card-img-top" src="{{ asset($product->img_url ?? 'placeholder.png') }}" alt="{{ $product->product_name }}">
                </a>
                <div class="card-body text-center">
                    <h6 class="card-title">{{ $product->product_name }}</h6>
                    @php
                        $discountPrice = $product->price;
                        if($product->category_discount) {
                            $discountPrice = $discountPrice * (1 - $product->category_discount / 100);
                        }
                        if($product->sub_category_discount) {
                            $discountPrice = $discountPrice * (1 - $product->sub_category_discount / 100);
                        }
                    @endphp
                    <p class="text-muted mb-1">
                        @if($discountPrice != $product->price)
                            <span class="text-danger">Tk{{ number_format($discountPrice, 2) }}</span>
                            <del class="text-secondary">Tk{{ number_format($product->price, 2) }}</del>
                        @else
                            Tk{{ number_format($product->price, 2) }}
                        @endif
                    </p>
                    <p class="small text-muted">{{ $product->brand_name ?? '' }}</p>
                </div>
            </div>
        </div>
        @empty
            <p>No products found.</p>
        @endforelse
    </div>
</div>
<!-- Random Products End -->
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {

    const checkoutForm = document.getElementById('checkoutForm');
    const locationSelect = document.getElementById('locationSelect');
    const addressField = document.getElementById('address');
    const shippingSelect = document.getElementById('shipping');
    const voucherInput = document.getElementById('voucher');
    const voucherId = document.getElementById('voucher_id');
    const applyVoucherBtn = document.getElementById('applyVoucher');
    const voucherMsg = document.getElementById('voucherMessage');

    const cartItemsEl = document.getElementById('cartItems');
    const cartSubtotalEl = document.getElementById('cartSubtotal');
    const cartShippingEl = document.getElementById('cartShipping');
    const cartVoucherEl = document.getElementById('cartVoucher');
    const cartTotalEl = document.getElementById('cartTotal');
    

    let voucherAmount = 0;
    let shippingAmount = 0;

    // Load cart from localStorage
    const cart = JSON.parse(localStorage.getItem('cart') || '[]');
    let subtotal = cart.reduce((sum, item) => sum + item.price * item.qty, 0);
    let totalItems = cart.reduce((sum, item) => sum + item.qty, 0);
    
    
      if(cart.length === 0){
          window.location.href = `/`;
      }

    cartItemsEl.innerText = totalItems;
    cartSubtotalEl.innerText = subtotal;
    cartTotalEl.innerText = subtotal;

    // Fill address from saved location or fallback to user address
    if(locationSelect){
        if(locationSelect.value){
            addressField.value = locationSelect.value;
        } else {
            addressField.value = '{{ $user->address ?? '' }}';
        }

        locationSelect.addEventListener('change', () => {
            if(locationSelect.value){
                addressField.value = locationSelect.value;
            } else {
                addressField.value = '{{ $user->address ?? '' }}';
            }
        });
    }

// Apply voucher button click
applyVoucherBtn?.addEventListener('click', async () => {
    try {
        // Read clipboard text and paste to input
        const text = await navigator.clipboard.readText();
        voucherInput.value = text.trim(); 
    } catch (err) {
        console.error('Failed to read clipboard: ', err);
        // If clipboard fails, just use whatever is already in the input
    }

    // Now call the unified apply function
    const code = voucherInput.value.trim();
    if (!code) return;

    const res = await fetch("{{ route('voucher.apply') }}", {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ voucher: code, subtotal })
    });

    const data = await res.json();

    if (data.success) {
        voucherAmount = parseFloat(data.amount);
        voucherId.value = data.voucher_id;

        voucherMsg.classList.remove('d-none', 'text-danger');
        voucherMsg.classList.add('text-success');
        voucherMsg.innerText = `${data.message} (-${voucherAmount} TK)`;

        let existing = checkoutForm.querySelector('input[name="voucher_id"]');
        if (!existing) {
            checkoutForm.insertAdjacentHTML(
                'beforeend',
                `<input type="hidden" name="voucher_id" value="${data.voucher_id}">`
            );
        } else {
            existing.value = data.voucher_id;
        }
    } else {
        voucherAmount = 0;
        voucherMsg.classList.remove('d-none', 'text-success');
        voucherMsg.classList.add('text-danger');
        voucherMsg.innerText = data.message;
    }

    updateTotal();
});

    // Update shipping dynamically
    shippingSelect?.addEventListener('change', () => {
        shippingAmount = parseFloat(shippingSelect.selectedOptions[0]?.dataset.value || 0);
        cartShippingEl.innerText = shippingAmount;
        updateTotal();
    });

    // Function to update totals
    function updateTotal() {
        let total = subtotal + shippingAmount - voucherAmount;
        if (total < 0) total = 0;
        cartVoucherEl.innerText = voucherAmount;
        cartTotalEl.innerText = total;
    }

    // Submit form via fetch
    checkoutForm?.addEventListener('submit', async (e) => {
        e.preventDefault();

        const total = parseFloat(cartTotalEl.innerText);

        // Remove old hidden fields if exist
        ['voucher_amount','subtotal','total_items','shipping_amount','total','cart',
         'name','email','phone','address'].forEach(name => {
            const old = checkoutForm.querySelector(`input[name="${name}"]`);
            if (old) old.remove();
        });

        // Append hidden fields for cart totals
        checkoutForm.insertAdjacentHTML('beforeend', `<input type="hidden" name="voucher_amount" value="${voucherAmount}">`);
        checkoutForm.insertAdjacentHTML('beforeend', `<input type="hidden" name="subtotal" value="${subtotal}">`);
        checkoutForm.insertAdjacentHTML('beforeend', `<input type="hidden" name="total_items" value="${totalItems}">`);
        checkoutForm.insertAdjacentHTML('beforeend', `<input type="hidden" name="shipping_amount" value="${shippingAmount}">`);
        checkoutForm.insertAdjacentHTML('beforeend', `<input type="hidden" name="total" value="${total}">`);
        checkoutForm.insertAdjacentHTML('beforeend', `<input type="hidden" name="cart" value='${JSON.stringify(cart)}'>`);

        // Append hidden fields for billing info
        const nameVal = document.getElementById('name').value;
        const emailVal = document.getElementById('email').value;
        const phoneVal = document.getElementById('phone').value;
        const addressVal = document.getElementById('address').value;

        checkoutForm.insertAdjacentHTML('beforeend', `<input type="hidden" name="name" value="${nameVal}">`);
        checkoutForm.insertAdjacentHTML('beforeend', `<input type="hidden" name="email" value="${emailVal}">`);
        checkoutForm.insertAdjacentHTML('beforeend', `<input type="hidden" name="phone" value="${phoneVal}">`);
        checkoutForm.insertAdjacentHTML('beforeend', `<input type="hidden" name="address" value='${addressVal}'>`);

        // Create FormData and send
        const formData = new FormData(checkoutForm);
        

        try {
            const response = await fetch(checkoutForm.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            });

            const result = await response.json();
            
            if (result.success) {
                showToast(result.message);
                 localStorage.removeItem("cart");
                  window.location.href = `/greet`;
                // window.location.href = `/orders/${result.order_id}`;
            } else if (result.error) {
                showToast("Error: " + result.error);
            }
        } catch (err) {
            console.error("Request failed:", err);
            showToast("Request failed: " + err.message);
        }
    });
});
</script>
@endpush
