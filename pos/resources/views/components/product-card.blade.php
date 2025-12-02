<div class="col-lg-3 col-md-4 col-sm-6 col-12 pb-1 d-flex">
    <div class="card product-item border-0 mb-4 w-100 d-flex flex-column">
        
        <!-- Product Image -->
        <div class="card-header product-img position-relative overflow-hidden bg-transparent border p-0">
            <a href="/product/{{ $product->id }}">
                <img class="img-fluid w-100 product-image" 
                     src="{{ $product->img_url }}" 
                     data-hover="{{ $product->img_url_2 ?? $product->img_url }}" 
                     alt="{{ $product->product_name }}">
            </a>
            
            <!-- Wishlist -->
            <button class="wishlist-btn position-absolute d-flex justify-content-center align-items-center"
                data-id="{{ $product->id }}"
                data-name="{{ $product->product_name }}"
                data-price="{{ intval($product->price) }}"
                data-img="{{ $product->img_url }}">
                <i class="fas fa-heart fa-lg"></i>
            </button>
        </div>

        <!-- Product Title, Rating & Price -->
        <div class="card-body border-left border-right text-center p-0 pt-4 pb-3 flex-grow-1">
         <a href="/product/{{ $product->id }}" class="no-underline">

            <h6 class="product-title mb-3" title="{{ $product->product_name }}">
                {{ $product->product_name }}
            </h6>
 </a>
            @if(property_exists($product, 'avg_rating') && property_exists($product, 'review_count'))
                <div class="star-rating mb-2" style="min-height:20px;">
                    @php
                        $rating = $product->avg_rating ?? 0;
                        $count = $product->review_count ?? 0;
                    @endphp

                    @for($i = 1; $i <= 5; $i++)
                        <span class="{{ $i <= round($rating) ? 'text-warning' : 'text-muted' }}">&#9733;</span>
                    @endfor

                    @if($count > 0)
                        <small>({{ $count }})</small>
                    @endif
                </div>
            @endif

            <!-- Price -->
            <div class="d-flex justify-content-center">
                @if($product->discount_price)
                    <h6>{{ intval($product->discount_price) }} TK</h6>
                    <h6 class="text-muted ml-2"><del>{{ intval($product->price) }} TK</del></h6>
                @else
                    <h6>{{ intval($product->price) }} TK</h6>
                @endif
            </div>
        </div>

        <!-- Action Buttons -->
       <div class="card-footer d-flex justify-content-between bg-light border mt-auto">
    @if($product->out_qty != 1)
        @if($product->has_attribute)
            <button class="btn btn-sm text-dark p-0 d-flex justify-content-center align-items-center select-option-btn"
                data-id="{{ $product->id }}"
                data-name="{{ $product->product_name }}"
                data-price="{{ intval($product->price) }}"
                data-discount="{{ intval($product->discount_price) }}"
                data-img="{{ $product->img_url }}">
                <i class="fas fa-list fa-lg text-primary"></i>
            </button>
        @else
            <button class="btn btn-sm text-dark p-0 d-flex justify-content-center align-items-center add-to-cart"
                data-id="{{ $product->id }}"
                data-name="{{ $product->product_name }}"
                data-price="{{ intval($product->price) }}"
                data-discount="{{ intval($product->discount_price) }}"
                data-img="{{ $product->img_url }}">
                <i class="fas fa-shopping-cart fa-lg text-primary"></i>
            </button>
            
             <!-- Buy Now Button (Icon Only) -->
<button class="btn btn-sm text-dark p-0 d-flex justify-content-center align-items-center buy-now"
    data-id="{{ $product->id }}"
    data-name="{{ $product->product_name }}"
    data-price="{{ intval($product->price) }}"
    data-discount="{{ intval($product->discount_price) }}"
    data-img="{{ $product->img_url }}">
    <i class="fas fa-credit-card fa-lg text-primary"></i> <!-- Just the icon -->
</button>
        @endif
    @else
        <button class="btn btn-sm text-dark p-0 d-flex justify-content-center align-items-center out-of-Stock">
            <i class="fas fa-ban fa-lg text-danger"></i>
        </button>
    @endif
    
   


    <a href="/product/{{ $product->id }}" 
       class="btn btn-sm text-dark p-0 d-flex justify-content-center align-items-center">
        <i class="fas fa-eye fa-lg text-primary"></i>
    </a>
</div>

    </div>
</div>

<style>
.product-image {
    transition: opacity 0.4s ease-in-out;
}

.product-title {
    display: -webkit-box;
    -webkit-line-clamp: 2;  /* max 2 lines */
    -webkit-box-orient: vertical;
    overflow: hidden;
    text-overflow: ellipsis;
    min-height: 40px;
    line-height: 1.2rem;
}

/* Responsive grid */
.col-lg-3.col-md-4.col-sm-6.col-12.pb-1.d-flex {
    display: flex;
}

/* Mobile adjustments: 2 per row */
@media (max-width: 576px) {
    .col-lg-3.col-md-4.col-sm-6.col-12.pb-1.d-flex {
        flex: 0 0 50%;
        max-width: 50%;
        padding-right: 0.5rem;
        padding-left: 0.5rem;
        margin-bottom: 1rem;
    }

    .product-title {
        font-size: 14px;
    }

    .card-footer i {
        font-size: 14px;
    }
}
</style>

<style>
    .no-underline {
        text-decoration: none;
    }

    .no-underline:hover {
        text-decoration: none;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const productImages = document.querySelectorAll('.product-image');

    productImages.forEach(img => {
        const originalSrc = img.src;
        const hoverSrc = img.dataset.hover;

        if (!hoverSrc || hoverSrc === originalSrc) return;

        img.addEventListener('mouseenter', () => {
            img.src = hoverSrc;
        });

        img.addEventListener('mouseleave', () => {
            img.src = originalSrc;
        });
    });
});
</script>
