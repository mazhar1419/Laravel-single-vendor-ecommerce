@extends('layouts.app')
@section('title', 'Cart - '.($website->name ?? 'Bazaar'))
@section('content')

<style>
    /* Responsive Cart Items */
    .cart-container {
        background-color: #fff;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(0,0,0,0.05);
    }
    .cart-item {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        border-bottom: 1px solid #eee;
        padding: 10px 0;
    }
    .cart-item:last-child { border-bottom: none; }

    .cart-item img {
        width: 60px;
        height: auto;
        margin-right: 15px;
    }
    .cart-item-info {
        flex: 2;
        min-width: 150px;
    }
    .cart-item-qty {
        display: flex;
        align-items: center;
        margin: 5px 0;
    }
    .cart-item-qty input {
        width: 60px;
        text-align: center;
        margin: 0 5px;
    }
    .cart-item-price,
    .cart-item-total {
        flex: 1;
        text-align: right;
        min-width: 80px;
    }
    .cart-item-action {
        flex: 0.5;
        text-align: center;
    }

    @media (max-width: 768px) {
        .cart-item {
            flex-direction: column;
            align-items: flex-start;
        }
        .cart-item-price,
        .cart-item-total,
        .cart-item-action {
            text-align: left;
            margin-top: 5px;
        }
    }
</style>

<!-- Page Header Start -->
<div class="container-fluid bg-secondary mb-1">
    <div class="d-flex flex-column align-items-center justify-content-center" style="min-height:150px">
        <h1 class="font-weight-semi-bold text-uppercase mb-3">Shopping Cart</h1>
        <div class="d-inline-flex">
            <p class="m-0"><a href="/">Home</a></p>
            <p class="m-0 px-2">-</p>
            <p class="m-0">Shopping Cart</p>
        </div>
    </div>
</div>
<!-- Page Header End -->

<!-- Cart Start -->
<div class="container-fluid pt-5">
    <div class="row px-xl-5">
        <div class="col-lg-12">
            <div class="cart-container">
                <button class="btn btn-danger mb-3" id="clearCartBtn">Clear Cart</button>
                <div id="cartItems">
                    <!-- Cart items will load dynamically here -->
                </div>
                <div id="emptyCart" class="text-center py-5 d-none">
                    <h4>Your cart is empty</h4>
                    <a href="/" class="btn btn-primary mt-3">Return Home</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Cart Summary BELOW cart items -->
    <div class="row px-xl-5 mt-4">
        <div class="col-lg-6 offset-lg-3">
            <div class="card border-secondary mb-5">
                <div class="card-header bg-secondary border-0">
                    <h4 class="font-weight-semi-bold m-0">Cart Summary</h4>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-3 pt-1">
                        <h6 class="font-weight-medium">Subtotal</h6>
                        <h6 class="font-weight-medium" id="subtotal-amount">Tk0.00</h6>
                    </div>
                </div>
                <div class="card-footer border-secondary bg-transparent">
                    <div class="d-flex justify-content-between mt-2">
                        <h5 class="font-weight-bold">Total</h5>
                        <h5 class="font-weight-bold" id="total-amount">Tk0.00</h5>
                    </div>
                     
                    <button class="btn btn-block btn-primary my-3 py-3" id="checkout-btn">Proceed To Checkout</button>
                    <a href="/product" class="btn btn-block btn-secondary py-3">Continue Shopping</a>
                    
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Cart End -->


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
document.addEventListener('DOMContentLoaded', function () {
    const cartItemsContainer = document.getElementById('cartItems');
    const subtotalEl = document.getElementById('subtotal-amount');
    const totalAmountEl = document.getElementById('total-amount');
    const checkoutBtn = document.getElementById('checkout-btn');
    const emptyCart = document.getElementById('emptyCart');

    let removeIndex = null; 
    let cart = JSON.parse(localStorage.getItem("cart")) || [];

    
    function updateHeaderBadges() {
        const cartCount = cart.reduce((acc, item) => acc + (item.qty || 1), 0);
        const wishlistCount = JSON.parse(localStorage.getItem("wishlist") || "[]").length;

        // Desktop badges
        document.querySelectorAll('.btn .fa-shopping-cart + .badge').forEach(el => el.textContent = cartCount);
        document.querySelectorAll('.btn .fa-heart + .badge').forEach(el => el.textContent = wishlistCount);

        // Mobile badges
        document.querySelectorAll('.mobile-bottom-nav .fa-shopping-cart + .badge').forEach(el => el.textContent = cartCount);
        document.querySelectorAll('.mobile-bottom-nav .fa-heart + .badge').forEach(el => el.textContent = wishlistCount);
    }

    function renderCart() {
        cartItemsContainer.innerHTML = '';
        if(cart.length === 0){
            emptyCart.classList.remove('d-none');
            updateTotals();
            updateHeaderBadges();
            return;
        }
        emptyCart.classList.add('d-none');

        cart.forEach((item, index) => {
            const itemDiv = document.createElement('div');
            itemDiv.className = 'cart-item';
            itemDiv.innerHTML = `
                <div class="cart-item-info">
                    <a href="/product/${item.id}" style="text-decoration:none;">
                        <img src="${item.img}" alt="${item.name}">
                        <span>${item.name}</span>
                    </a>
                    ${item.attributes && item.attributes.length ? `
                        <div class="small text-muted mt-1">
                            ${item.attributes.map(attr => `<div>${attr.name}: ${attr.option}</div>`).join('')}
                        </div>
                    ` : ''}
                </div>
                <div class="cart-item-price">Tk${item.price}</div>
                <div class="cart-item-qty">
                    <button class="btn btn-sm btn-primary btn-minus" data-index="${index}"><i class="fa fa-minus"></i></button>
                    <input type="text" readonly value="${item.qty}" class="quantity-input">
                    <button class="btn btn-sm btn-primary btn-plus" data-index="${index}"><i class="fa fa-plus"></i></button>
                </div>
                <div class="cart-item-total">Tk${item.price * item.qty}</div>
                <div class="cart-item-action">
                    <button class="btn btn-sm btn-danger btn-remove" data-index="${index}"><i class="fa fa-times"></i></button>
                </div>
            `;
            cartItemsContainer.appendChild(itemDiv);
        });

        attachEvents();
        updateTotals();
        updateHeaderBadges();
    }

    function attachEvents() {
        document.querySelectorAll('.btn-minus').forEach(btn => {
            btn.onclick = function(){
                const idx = this.dataset.index;
                if(cart[idx].qty > 1){
                    cart[idx].qty--;
                    localStorage.setItem('cart', JSON.stringify(cart));
                    renderCart();
                }
            };
        });
        document.querySelectorAll('.btn-plus').forEach(btn => {
            btn.onclick = function(){
                const idx = this.dataset.index;
                cart[idx].qty++;
                localStorage.setItem('cart', JSON.stringify(cart));
                renderCart();
            };
        });
        document.querySelectorAll('.btn-remove').forEach(btn => {
            btn.onclick = function(){
                removeIndex = this.dataset.index;
                $('#deleteConfirmModal').modal('show');
            };
        });
    }

    function updateTotals() {
        let subtotal = cart.reduce((sum, item) => sum + item.price * item.qty, 0);
        subtotalEl.innerText = `Tk${subtotal}`;
        totalAmountEl.innerText = `Tk${subtotal}`;
    }

    document.getElementById('clearCartBtn').onclick = function(){
        if(cart.length === 0){ showToast("Cart is empty!"); return; }
        removeIndex = null;
        $('#deleteConfirmModal').modal('show');
    };

    document.getElementById('confirmRemoveBtn').onclick = function(){
        if(removeIndex !== null){
            cart.splice(removeIndex,1);
        } else {
            cart = [];
        }
        localStorage.setItem('cart', JSON.stringify(cart));
        renderCart();
        $('#deleteConfirmModal').modal('hide');
        showToast(removeIndex !== null ? "Item removed!" : "Cart cleared!");
        removeIndex = null;
    };

    checkoutBtn.onclick = function(){
        if(cart.length === 0){ showToast("Cart is empty!"); return; }
        window.location.href = '/checkout';
    };

    renderCart();
    updateHeaderBadges();
});

</script>
@endpush
