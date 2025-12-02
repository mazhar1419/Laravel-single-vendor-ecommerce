@extends('layouts.app')
@section('title', $product->product_name.' - '.($website->name ?? 'Bazaar'))
@section('meta_description', $product->short_description)
@section('meta_keywords', $product->product_name . ', ' . $product->short_description . ', ' . $product->keywords)
@section('content')

<style>
    /* --- Product Images --- */
    .product-main-image {
        width: 100%;
        max-height: 500px;
        object-fit: contain;
        border: 1px solid #ddd;
        padding: 5px;
        background: #fff;
        border-radius: 6px;
        margin-bottom: 15px;
    }
    
    /* Keyword Pills */
.keywords-container span {
    display: inline-block;
    background-color: #4CAF50;
    color: #fff;
    padding: 5px 12px;
    border-radius: 25px;
    margin: 3px 5px;
    font-size: 13px;
    transition: background 0.3s;
    cursor: default;
}
.keywords-container span:hover {
    background-color: #45a049;
}

    .product-thumbnails {
        display: flex;
        flex-direction: row;
        flex-wrap:wrap;
        gap: 10px;
        margin-top: 10px;
    }

    .product-thumbnail {
        width: 80px;
        height: 80px;
        object-fit: contain;
        border: 1px solid #ddd;
        cursor: pointer;
        border-radius: 4px;
        transition: transform 0.2s, border-color 0.2s;
    }

    .product-thumbnail:hover {
        transform: scale(1.1);
        border-color: #4CAF50;
    }

    /* --- Buttons --- */
    .btn-add-cart,
    .btn-wishlist {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 8px 16px;
        font-size: 14px;
        border-radius: 5px;
        cursor: pointer;
         margin:5px;
    }

    .btn-add-cart {
        background-color: #007bff;
        color: #fff;
        border: none;
       
    }

    .btn-wishlist {
        background-color: #84027E;
        color: #fff;
        border: none;
    }

    .btn-add-cart:disabled {
        background-color: #6c757d;
        cursor: not-allowed;
    }

    /* --- Modal --- */
    .modal {
        display: none;
        position: fixed;
        z-index: 9999;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        overflow: auto;
        background-color: rgba(0, 0, 0, 0.5);
        animation: fadein 0.5s;
    }
    .fade-out {
    animation: fadeout 0.5s forwards;
}

    .modal-content {
        background-color: #fff;
        margin: 10% auto;
        padding: 20px;
        border-radius: 6px;
        width: 50%;
        position: relative;
    }

    .modal-header {
        font-weight: bold;
        margin-bottom: 10px;
    }

    .modal-close {
        position: absolute;
        top: 10px;
        right: 15px;
        cursor: pointer;
        font-size: 20px;
         animation: fadein 0.5s, fadeout 0.5s 2.5s;
    }

    .modal-price {
        font-size: 18px;
        font-weight: bold;
        margin-top: 10px;
    }

   
    
@media (max-width: 768px) {
    .modal-content {
        width: 90%;   /* Bigger modal on mobile */
        margin: 20% auto;
        padding: 15px;
    }
}

@media (max-width: 480px) {
    .modal-content {
        width: 95%;   /* Almost full width on small phones */
        margin: 25% auto;
        padding: 12px;
    }
}

    .star-rating .star {
        font-size: 25px;
        color: #ccc;
        cursor: pointer;
        transition: color 0.2s;
    }

    .star-rating .star.hover,
    .star-rating .star.selected {
        color: #ffc107;
        /* golden */
    }
</style>
<style>
/* Make main container white */
.container-fluid.pt-5,{
    background-color: #fff !important;
}
/* Recommended Products */
.section-title span {
    font-size: 1.5rem; /* default title size */
}

/* Product card titles */
.card-body h6 {
    text-align: justify;
    font-size: 1rem; /* default */
}

/* Responsive adjustments */
@media (max-width: 768px) {
    /* 2 products per row on mobile */
    .col-sm-6 {
        flex: 0 0 50%;
        max-width: 50%;
    }

    /* Reduce title font size */
    .section-title span {
        font-size: 1.2rem;
    }

    .card-body h6 {
        font-size: 0.85rem;
    }

    /* Optional: reduce button size on mobile */
    .card-body .btn {
        font-size: 0.75rem;
        padding: 0.25rem 0.5rem;
    }
}

/* Attribute Option Buttons */
.btn-group .btn-check {
    display: none; /* hide radio input */
}

.btn-group label {
    cursor: pointer;
    border: 1px solid #84027E;
    border-radius: 25px;
    padding: 5px 15px;
    margin-right: 5px;
    transition: all 0.2s;
    color: #84027E;
    background-color: #fff;
}

.btn-group label:hover:not(.disabled) {
    background-color: #84027E;
    color: #fff;
}

.btn-group .btn-check:checked + label:not(.disabled) {
    background-color: #84027E;
    color: #fff;
    border-color: #84027E;
}

/* Disabled state */
.btn-group label.disabled {
    background-color: #e0e0e0;
    color: #000;
    border-color: #000;
    cursor: not-allowed;
    pointer-events: none;
}


</style>

<!-- Page Header -->
<div class="container-fluid bg-secondary mb-1">
    <div class="d-flex flex-column align-items-center justify-content-center" style="min-height:150px">
        <h1 class="font-weight-semi-bold text-uppercase mb-3">{{ $product->product_name }}</h1>
        <div class="d-inline-flex">
            <p class="m-0"><a href="/">Home</a></p>
            <p class="m-0 px-2">-</p>
            <p class="m-0">Product</p>
        </div>
    </div>
</div>

<!-- Product Details -->
<div class="container-fluid pt-5">
    <div class="row px-xl-5">

        <!-- Images -->
        <div class="col-md-4">
            <img id="mainImage" src="{{ asset($product->img_url) }}" class="product-main-image"
                alt="{{ $product->product_name }}">
            <div class="product-thumbnails">
                @foreach([$product->img_url, $product->img_url_2, $product->img_url_3, $product->img_url_4] as $img)
                @if($img)
                <img src="{{ asset($img) }}" class="product-thumbnail"
                    onmouseenter="document.getElementById('mainImage').src='{{ asset($img) }}'">
                @endif
                @endforeach
            </div>
        </div>

        <!-- Info -->
        <div class="col-md-8 mb-5">
            <h2 class="font-weight-semi-bold mt-2">{{ $product->product_name }}</h2>
            <!-- Average Rating -->
            @if(isset($avg_rating) && $review_count > 0)
            <div class="star-rating mb-2" style="min-height:20px;">
                @for($i=1;$i<=5;$i++) @if($i <=round($avg_rating)) <span class="text-warning">&#9733;</span>
                    @else
                    <span class="text-muted">&#9733;</span>
                    @endif
                    @endfor
                    <small>({{ $review_count }} review{{ $review_count > 1 ? 's' : '' }})</small>
            </div>
            @elseif(isset($avg_rating) && $review_count == 0)
            <div class="star-rating mb-2" style="min-height:20px;">
                @for($i=1;$i<=5;$i++) <span class="text-muted">&#9733;</span>
                    @endfor
                    <small>(0 reviews)</small>
            </div>
            @endif

            <h2 class="font-weight-semi-bold mb-4 text-primary">
                Tk<span id="displayPrice">{{ intval($product->discount_price) && intval($product->discount_price) >0 ?
                    intval($product->discount_price) : intval($product->price) }}</span>
            </h2>
            @if(intval($product->discount_price) && intval($product->discount_price) > 0)
            <h4><del>Tk{{ intval($product->price) }}</del></h4>
            @endif

            @if(!empty($product->category_name))
    <p class="mb-1"><strong><i class="fas fa-tags text-secondary"></i> Category:</strong> {{ $product->category_name }}</p>
@endif

@if(!empty($product->sub_category_name))
    <p class="mb-1"><strong><i class="fas fa-folder-open text-secondary"></i> Sub-category:</strong> {{ $product->sub_category_name }}</p>
@endif

@if(!empty($product->brand_name))
    <p class="mb-3"><strong><i class="fas fa-industry text-secondary"></i> Brand:</strong> {{ $product->brand_name }}</p>
@endif

{{-- Attribute Section (replaces Keywords) --}}
@if(count($attributes) > 0)
    @php
        $grouped = collect($attributes)->groupBy('attribute_name');
    @endphp
    <div class="mb-4">
        <p><strong>Select Attributes:</strong></p>
        @foreach($grouped as $groupName => $options)
          <div class="mb-2">
    <label class="d-block">{{ $groupName }}</label>
    <div class="btn-group" role="group" aria-label="{{ $groupName }}">
       @foreach($options as $opt)
    <input type="radio"
           class="btn-check attribute-option"
           name="attribute_{{ Str::slug($groupName, '_') }}"
           id="btn_{{ $opt->id }}"
           value="{{ $opt->id }}"
           data-group="{{ $groupName }}"
           data-price="{{ intval($opt->price) }}"
           data-discount="{{ intval($opt->discount_price) }}"
           {{ $opt->has_stock == 0 ? 'disabled' : '' }}>
    <label class="btn {{ $opt->has_stock == 0 ? 'disabled' : '' }}" for="btn_{{ $opt->id }}">
        {{ $opt->option_name }}
    </label>
@endforeach

    </div>
</div>

        @endforeach
    </div>
@endif


<!-- Qty Selector -->
<div class="input-group mb-3" style="max-width: 150px;">
    <div class="input-group-prepend">
        <button class="btn btn-outline-primary" type="button" id="qtyMinus">-</button>
    </div>
    <input type="text" class="form-control text-center" id="qtyInput" value="1" min="1">
    <div class="input-group-append">
        <button class="btn btn-outline-primary" type="button" id="qtyPlus">+</button>
    </div>
</div>

 <div id="totalPriceBox">
               <h6> Total: Tk<span id="totalPrice">
                    {{ intval($product->discount_price) && intval($product->discount_price) >0 ? intval($product->discount_price) : intval($product->price) }}
                </span></h6>
            </div>


            @php
            $hasAttributes = count($attributes) > 0;
            $grouped = collect($attributes)->groupBy('attribute_name');
            @endphp

            <!-- Buttons -->
            @if($product->out_qty == 1)
            <button class="btn btn-secondary" disabled>Out of Stock</button>
          
            @else
         <button id="addToCart" class="btn-add-cart" disabled
    data-id="{{ $product->id }}"
    data-name="{{ $product->product_name }}"
    data-img="{{ $product->img_url }}"
    data-price="{{ intval($product->discount_price) && intval($product->discount_price)>0 ? intval($product->discount_price) : intval($product->price) }}">
    <i class="fa fa-shopping-cart"></i> Add to Cart
</button>

<button id="buyNow" class="btn-add-cart" disabled
    data-id="{{ $product->id }}"
    data-name="{{ $product->product_name }}"
    data-img="{{ $product->img_url }}"
    data-price="{{ intval($product->discount_price) && intval($product->discount_price)>0 ? intval($product->discount_price) : intval($product->price) }}">
    <i class="fa fa-shopping-cart"></i> Buy Now
</button>

            
            @endif

            <button id="wishlist" class="btn-wishlist ml-2" data-id="{{ $product->id }}"
                data-name="{{ $product->product_name }}" data-img="{{ $product->img_url }}"
                data-price="{{ intval($product->discount_price) && intval($product->discount_price)>0 ? intval($product->discount_price) : intval($product->price) }}">
                <i class="fas fa-heart"></i> Wishlist
            </button>
            <button id="whatsappShare" class="btn btn-success">
  <i class="fab fa-whatsapp"></i>WhatsApp Contact
</button>

  <button id="requestStockBtn" 
    class="btn btn-warning" 
    data-id="{{ $product->id }}" 
    data-name="{{ $product->product_name }}" 
    data-img="{{ $product->img_url }}" 
    data-price="{{ intval($product->discount_price) && intval($product->discount_price)>0 ? intval($product->discount_price) : intval($product->price) }}">
    Request for Stock
</button>

    
            <h4 class="font-weight-bold mb-3 mt-2">Description</h4>
            <p class="mb-4 text-justify">{{ $product->short_description }}</p>
            <p class="mb-4 text-justify">{{ $product->long_description }}</p>


        </div>

    </div>
</div>


<!-- Modal -->
<div id="requestStockModal" class="modal" style="display:none;">
  <div class="modal-content" style="padding:20px; background:#fff; border-radius:10px; max-width:400px; margin:auto;">
    <h4>Request for Stock</h4>

    <label for="phoneInput">Your Phone Number</label>
    <input type="text" id="phoneInput" class="form-control" placeholder="Enter phone number">
    <label for="phoneInput">Your Name</label>
    <input type="text" id="nameInput" class="form-control" placeholder="Enter name">

    @if(count($attributes) > 0)
        @php
            $grouped = collect($attributes)->groupBy('attribute_name');
        @endphp
        @foreach($grouped as $groupName => $options)
            <div class="mb-2">
                <label>{{ $groupName }}</label>
                <select class="form-control stock-attribute-select" data-group="{{ $groupName }}">
                    <option value="">Select {{ $groupName }}</option>
                    @foreach($options as $opt)
                        <option value="{{ $opt->id }}">{{ $opt->option_name }}</option>
                    @endforeach
                </select>
            </div>
        @endforeach
    @endif

    <button id="sendStockRequest" class="btn btn-primary mt-2">Send Request</button>
    <button id="closeStockModal" class="btn btn-secondary mt-2">Close</button>
  </div>
</div>



<!-- Recommended Products -->
<div class="container-fluid pt-5">
    <h2 class="section-title px-5"><span class="px-2">Recommended</span></h2>
    <div class="row px-xl-5">
        @forelse($recommended as $rec)
        <div class="col-lg-3 col-md-4 col-sm-6 pb-1">
            <div class="card border-0 shadow-sm mb-4">
                <a href="{{ route('product.show', $rec->id) }}">
                    <img class="card-img-top" src="{{ asset($rec->img_url) }}" alt="{{ $rec->product_name }}">
                </a>
                <div class="card-body text-center">
                    <h6 class="text-truncate">{{ $rec->product_name }}</h6>
                    <div class="d-flex justify-content-center">
                        <h6>Tk{{ intval($rec->discount_price) && intval($rec->discount_price)>0 ?
                            intval($rec->discount_price) : intval($rec->price) }}</h6>
                        @if(intval($rec->discount_price) && intval($rec->discount_price)>0)
                        <h6 class="text-muted ml-2"><del>Tk{{ intval($rec->price) }}</del></h6>
                        @endif
                    </div>
                    <a href="{{ route('product.show', $rec->id) }}" class="btn btn-sm btn-outline-primary mt-2">View</a>
                </div>
            </div>
        </div>
        @empty
        <p class="px-5">No recommended products available.</p>
        @endforelse
    </div>
</div>

<!-- Product Reviews -->
<div class="container-fluid pt-5">

    <!-- Reviews List -->
    <h2 class="section-title px-5"><span class="px-2">Customer Reviews</span></h2>
    <div class="px-5 mb-4">
        @forelse($reviews as $review)
            <div class="border rounded p-3 mb-3 bg-light">
                <strong>{{ $review->user_name }}</strong>
                <div class="text-warning mb-1">
                    @for($i = 1; $i <= 5; $i++)
                        @if($i <= $review->rating)
                            ★
                        @else
                            <span class="text-muted">★</span>
                        @endif
                    @endfor
                </div>
                <p class="mb-1">{{ $review->comment }}</p>
                <small class="text-muted">{{ $review->created_at }}</small>
            </div>
        @empty
            <p class="px-2">No reviews yet. Be the first to write one!</p>
        @endforelse
    </div>

    <!-- Review Form -->
    <h2 class="section-title px-5"><span class="px-2">Give Your Review</span></h2>
    <div class="px-5">
        @auth
            <form action="{{ route('product.review', $product->id) }}" method="POST" class="mb-4">
                @csrf
                <div class="form-group mb-3">
                    <label>Rating</label>
                    <div id="starRating" class="star-rating">
                        @for($i = 1; $i <= 5; $i++)
                            <span class="star" data-value="{{ $i }}">&#9734;</span>
                        @endfor
                    </div>
                    <input type="hidden" name="rating" id="rating" required>
                </div>

                <div class="form-group mb-3">
                    <label for="comment">Comment</label>
                    <textarea name="comment" id="comment" class="form-control" rows="3" required></textarea>
                </div>

                <button type="submit" class="btn btn-primary">Submit Review</button>
            </form>
        @else
            <p>Please <a href="/login">login</a> to submit a review.</p>
        @endauth
    </div>

</div>



<script>

    function getStorage(key) { return JSON.parse(localStorage.getItem(key)) || []; }
    
    
    function trackEvent(eventName, eventData) {
    const token = localStorage.getItem('tracking_token');

    if (!token) return; // No token, skip

    fetch('/tracking/event', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
             'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            session_token: token,
            event_name: eventName,
            data: eventData
        })
    }).catch(err => console.error('Tracking error:', err));
}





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

    let wishlist = JSON.parse(localStorage.getItem('wishlist') || '[]');
    
    document.getElementById('wishlist').addEventListener('click', function () {
        const productId = this.dataset.id;
        const productName = this.dataset.name;
        const productImg = this.dataset.img;
        const price = parseInt(this.dataset.price);
        const img = this.dataset.img;

        let wishlist = JSON.parse(localStorage.getItem('wishlist')) || [];

        // Check localStorage first
        if (wishlist.find(w => w.id == productId)) {
            showToast('Already in wishlist');
            updateHeaderBadges();
            return;
        }

        fetch('/wishlist', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ product_id: productId })
        })
            .then(res => res.json())
            .then(data => {
                if (!data) return;

                if (data.success) {
                    wishlist.push({
                        id: productId,
                        name: productName,
                        price: price,
                        img: img,
                        qty: 1
                    });
                    localStorage.setItem('wishlist', JSON.stringify(wishlist));
                    showToast(data.message || 'Added to wishlist');
                    updateHeaderBadges();
                } else {
                    window.location.href = '/login';
                }
            })
            .catch(err => console.error(err));
    });

</script>


<script>
// WhatsApp share
document.getElementById('whatsappShare').addEventListener('click', function () {
    const productId = document.getElementById('requestStockBtn').dataset.id;
    const productName = document.getElementById('requestStockBtn').dataset.name;
    const productUrl = window.location.href; // current page URL
    const phoneNumber = "+8801797192725";

    const message = `Hi, I'm interested in this product:\n\n${productName}\n${productUrl}\n(Product ID: ${productId})`;

    const waLink = `https://wa.me/${phoneNumber}?text=${encodeURIComponent(message)}`;
    window.open(waLink, "_blank");
});
</script>

<script>
// Open modal
document.getElementById('requestStockBtn').addEventListener('click', function () {
    document.getElementById('requestStockModal').style.display = "block";
});

// Close modal
document.getElementById('closeStockModal').addEventListener('click', function () {
    document.getElementById('requestStockModal').style.display = "none";
});

document.getElementById('sendStockRequest').addEventListener('click', function () {
    const stockBtn = document.getElementById('requestStockBtn');
    const phone = document.getElementById('phoneInput').value.trim();
    const name = document.getElementById('nameInput').value.trim();

    const productId = stockBtn.dataset.id;
    const productName = stockBtn.dataset.name;
    const productImg = stockBtn.dataset.img;
    const price = parseInt(stockBtn.dataset.price, 10);

    // Collect attributes
    let attributes = [];
    document.querySelectorAll('.stock-attribute-select').forEach(s => {
        const opt = s.options[s.selectedIndex];
        if (!opt || !opt.value) {
            alert(`Please select ${s.dataset.group}`);
            return false;
        }
        attributes.push({
            id: s.value,
            name: s.dataset.group,
            option: opt.textContent.trim()
        });
    });

    if (!phone || !name || attributes.length !== document.querySelectorAll('.stock-attribute-select').length) return;

    fetch('/request-stock', {
        method: 'POST',
        headers: { 
            "Content-Type": "application/json", 
            "X-CSRF-TOKEN": "{{ csrf_token() }}" 
        },
        body: JSON.stringify({
            phone,
            name,
            product_id: productId,
            product_name: productName,
            product_img: productImg,
            price,
            attributes
        })
    }).then(res => res.json())
    .then(data => {
        showToast("Your request has been sent!");
        document.getElementById('requestStockModal').style.display = "none";
        document.getElementById('phoneInput').value = "";
        document.getElementById('nameInput').value = "";
        document.querySelectorAll('.stock-attribute-select').forEach(s => s.selectedIndex = 0);
    }).catch(err => {
        console.error(err);
        alert("Failed to send request. Please try again.");
    });
});


</script>

<script>
const qtyInput = document.getElementById('qtyInput');
const addToCartBtn = document.getElementById('addToCart');
const requestBtn = document.getElementById('requestStockBtn');
const buyNowBtn = document.getElementById('buyNow');
const displayPriceEl = document.getElementById('displayPrice');
const totalPriceEl = document.getElementById('totalPrice');
let cart = JSON.parse(localStorage.getItem('cart') || '[]');

// ===== Utility =====
function getSelectedAttributes() {
    const attrs = [];
    document.querySelectorAll('.attribute-option').forEach(radio => {
        if (radio.checked) {
            attrs.push({
                id: radio.value,
                name: radio.dataset.group,
                option: radio.nextElementSibling?.textContent?.trim() ?? ''
            });
        }
    });
    return attrs;
}

function updateHeaderBadges() {
    const cartCount = cart.reduce((acc, item) => acc + (item.qty || 1), 0);
    const wishlistCount = JSON.parse(localStorage.getItem("wishlist") || "[]").length;

    document.querySelectorAll('.btn .fa-shopping-cart + .badge').forEach(el => el.textContent = cartCount);
    document.querySelectorAll('.btn .fa-heart + .badge').forEach(el => el.textContent = wishlistCount);
}

// ===== Price & Button Update =====
function updateTotalPrice() {
    if (!displayPriceEl || !totalPriceEl) return;

    const basePrice = parseInt(addToCartBtn?.dataset.price ?? requestStockBtn.dataset.price, 10);
    let finalPrice = basePrice;

    const attrOptions = document.querySelectorAll('.attribute-option');
    const groups = {};

    attrOptions.forEach(opt => {
        const group = opt.dataset.group;
        if (!groups[group]) groups[group] = [];
        groups[group].push(opt);
    });

    let allSelected = true;
    let anyOutOfStock = false;

    for (let groupName in groups) {
        const selected = groups[groupName].find(opt => opt.checked);
        if (!selected) allSelected = false;
        else {
            const attrPrice = parseInt(selected.dataset.price ?? 0, 10);
            const attrDiscount = parseInt(selected.dataset.discount ?? 0, 10);

            finalPrice = attrDiscount > 0 ? attrDiscount : attrPrice > 0 ? attrPrice : finalPrice;
            if (selected.disabled) anyOutOfStock = true;
        }
    }

    const qty = Math.max(parseInt(qtyInput?.value ?? 1, 10), 1);
    displayPriceEl.innerText = finalPrice;
    totalPriceEl.innerText = finalPrice * qty;

    if (addToCartBtn) addToCartBtn.disabled = attrOptions.length > 0 && !allSelected;
    if (buyNowBtn) buyNowBtn.disabled = attrOptions.length > 0 && !allSelected;

   
}

// ===== Quantity Buttons =====
document.getElementById('qtyMinus')?.addEventListener('click', () => {
    let current = parseInt(qtyInput.value ?? 1, 10);
    if (current > 1) qtyInput.value = current - 1;
    updateTotalPrice();
});

document.getElementById('qtyPlus')?.addEventListener('click', () => {
    let current = parseInt(qtyInput.value ?? 1, 10);
    qtyInput.value = current + 1;
    updateTotalPrice();
});

// ===== Attribute Change =====
document.querySelectorAll('.attribute-option').forEach(opt => {
    opt.addEventListener('change', updateTotalPrice);
});

// ===== Add to Cart =====
addToCartBtn?.addEventListener('click', () => {
    const productId = addToCartBtn.dataset.id;
    const productName = addToCartBtn.dataset.name;
    const productImg = addToCartBtn.dataset.img;
    const finalPrice = parseInt(displayPriceEl?.innerText ?? 0, 10);
    const qty = parseInt(qtyInput?.value ?? 1, 10);

    const attributes = getSelectedAttributes();

    let existing = cart.find(c =>
        c.id == productId &&
        JSON.stringify(c.attributes.map(a => a.id).sort()) === JSON.stringify(attributes.map(a => a.id).sort())
    );

    if (existing) existing.qty += qty;
    else cart.push({ id: productId, name: productName, img: productImg, price: finalPrice, qty, attributes });

    localStorage.setItem('cart', JSON.stringify(cart));
    showToast('Added to cart');

    // Reset form
    qtyInput.value = 1;
    document.querySelectorAll('.attribute-option').forEach(r => r.checked = false);
    displayPriceEl.innerText = parseInt(addToCartBtn.dataset.price ?? 0, 10);
    totalPriceEl.innerText = parseInt(addToCartBtn.dataset.price ?? 0, 10);
    updateHeaderBadges();
    
     trackEvent('add_to_cart', {
        product_id: productId,
        name: productName,
        price: finalPrice,
        qty: qty,
        attributes: attributes
    });
});

// ===== Buy Now =====
buyNowBtn?.addEventListener('click', () => {
    const productId = buyNowBtn.dataset.id;
    const productName = buyNowBtn.dataset.name;
    const productImg = buyNowBtn.dataset.img;
    const finalPrice = parseInt(displayPriceEl?.innerText ?? 0, 10);
    const qty = parseInt(qtyInput?.value ?? 1, 10);

    const attributes = getSelectedAttributes();

    let existing = cart.find(c =>
        c.id == productId &&
        JSON.stringify(c.attributes.map(a => a.id).sort()) === JSON.stringify(attributes.map(a => a.id).sort())
    );

    if (existing) existing.qty += qty;
    else cart.push({ id: productId, name: productName, img: productImg, price: finalPrice, qty, attributes });

    localStorage.setItem('cart', JSON.stringify(cart));

    // Reset qty
    qtyInput.value = 1;
    updateHeaderBadges();

    window.location.href = '/checkoutNow';
});

// ===== Initial Price Update =====
updateTotalPrice();
</script>


@endsection
