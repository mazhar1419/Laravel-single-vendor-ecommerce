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

<!-- Cart Start -->
<div class="container-fluid pt-5">
    <div class="row px-xl-5">
        <div class="col-lg-12">
            <div class="cart-container">
                <div id="cartItems">
                    <!-- Cart items will load dynamically here -->
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Cart End -->

<div class="container-fluid pt-5">
    <div class="row px-xl-5">
        <!-- Left column: Billing Information -->
        <div class="col-lg-8">
            <div class="card border-secondary mb-4 p-4">
                <h4 class="font-weight-semi-bold mb-4">Billing Information</h4>
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input id="name" name="name" class="form-control" value="" required>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input id="email" name="email" class="form-control" type="email" value="" >
                </div>

                <div class="form-group">
                    <label for="phone">Phone</label>
                    <input id="phone" name="phone" class="form-control" type="tel" value="">
                </div>

                <div class="form-group">
                    <label for="address">Address</label>
                    <textarea id="address" name="address" class="form-control" rows="3" required></textarea>
                </div>
            </div>
        </div>

        <!-- Right column: Order Summary + Shipping + Voucher + Payment -->
        <div class="col-lg-4">
            <div class="mb-3">
        <button class="btn btn-danger mb-3" id="clearCartBtn">Cancel</button>
            </div>
            <form id="checkoutForm" method="POST" action="{{ route('checkout.buyNow') }}">
                @csrf
                <div class="card border-secondary mb-4">
                    <div class="card-header bg-secondary border-0">
                        <h4 class="font-weight-semi-bold m-0">Order Summary</h4>
                    </div>
                    <div class="card-body">
                        <p>Items in your cart: <strong id="cartItemsCount">0</strong></p>
                        <p>Subtotal: <strong id="cartSubtotal">0</strong> TK</p>
                        <p>Shipping: <strong id="cartShipping">0</strong> TK</p>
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

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteConfirmModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Confirm Remove</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span>&times;</span>
        </button>
      </div>
      <div class="modal-body">
        Are you sure you want to remove this item from your cart?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-danger" id="confirmRemoveBtn">Remove</button>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {

    const checkoutForm = document.getElementById('checkoutForm');
    const shippingSelect = document.getElementById('shipping');
    
    const cartItemsEl = document.getElementById('cartItems');
    const cartItemsCountEl = document.getElementById('cartItemsCount');
    const cartSubtotalEl = document.getElementById('cartSubtotal');
    const cartShippingEl = document.getElementById('cartShipping');
    const cartVoucherEl = document.getElementById('cartVoucher');
    const cartTotalEl = document.getElementById('cartTotal');

    let shippingAmount = 0;

    // Load cart from localStorage
    const cart = JSON.parse(localStorage.getItem('cart') || '[]');
    let subtotal = cart.reduce((sum, item) => sum + item.price * item.qty, 0);
    let totalItems = cart.reduce((sum, item) => sum + item.qty, 0);
    
    if(cart.length === 0){
          window.location.href = `/`;
      }



   // Display cart items in the cart section
cart.forEach(item => {
    const cartItemHTML = `
        <div class="cart-item">
            <div class="d-flex align-items-center mb-3">
                <img src="${item.img}" alt="${item.name}" class="img-fluid" style="width: 100px;">
                <div class="ml-3">
                    <h6>${item.name}</h6>
                    ${item.attributes && item.attributes.length ? `
                        <div class="small text-muted mt-1">
                            ${item.attributes.map(attr => `
                                <div><strong>${attr.name}:</strong> ${attr.option}</div>
                            `).join('')}
                        </div>
                    ` : ''}
                    <p>Price: Tk ${item.price}</p>
                    <p>Quantity: ${item.qty}</p>
                </div>
            </div>
        </div>
    `;
    cartItemsEl.insertAdjacentHTML('beforeend', cartItemHTML);
});


    // Update cart summary dynamically
    cartItemsCountEl.innerText = totalItems;
    cartSubtotalEl.innerText = subtotal;
    cartTotalEl.innerText = subtotal;

    // Update shipping dynamically
    shippingSelect?.addEventListener('change', () => {
        shippingAmount = parseFloat(shippingSelect.selectedOptions[0]?.dataset.value || 0);
        cartShippingEl.innerText = shippingAmount;
        updateTotal();
    });

    // Function to update totals
    function updateTotal() {
        let total = subtotal + shippingAmount;
        if (total < 0) total = 0;
        cartTotalEl.innerText = total;
    }
    
    
document.getElementById('clearCartBtn').onclick = function () {
    // Show the confirmation modal
    $('#deleteConfirmModal').modal('show');
};

document.getElementById('confirmRemoveBtn').onclick = function () {
    // Clear the cart from localStorage
    localStorage.removeItem('cart');

    // Redirect to home page
    window.location.href = '/';
};



    // Submit form via fetch
    checkoutForm?.addEventListener('submit', async (e) => {
        e.preventDefault();

        const total = parseFloat(cartTotalEl.innerText);

        // Remove old hidden fields if exist
        ['subtotal','total_items','shipping_amount','total','cart',
         'name','email','phone','address'].forEach(name => {
            const old = checkoutForm.querySelector(`input[name="${name}"]`);
            if (old) old.remove();
        });

        // Append hidden fields for cart totals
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
