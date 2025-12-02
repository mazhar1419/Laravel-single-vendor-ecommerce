@extends('layouts.app')
@section('title', 'Home - ' . ($website && $website->name ? $website->name : 'Bazaar'))
@section('content')

<meta name="csrf-token" content="{{ csrf_token() }}">

<!-- ================= Category Head Section ================= -->
@if(isset($categoryHead) && $categoryHead->count() > 0)
<div class="container-fluid bg-white py-2 my-3 shadow-sm category-head-desktop">
    <div class="d-flex align-items-center justify-content-center px-2">

        <!-- Prev Arrow -->
        <button class="cat-nav cat-prev">&lt;</button>

        <!-- Category Carousel -->
        <div class="category-carousel-wrapper flex-grow-1 mx-2">
            <div class="category-carousel d-flex">
                @foreach($categoryHead as $cat)
                <div class="cat-item top-small-item text-center position-relative" data-cat-id="{{ $cat->id }}">
                    <div class="category-head-circle mb-1 shadow-sm">
                        <img src="{{ asset($cat->img_url ?? 'uploads/img/default.jpg') }}" alt="{{ $cat->category_name }}">
                    </div>
                    <small class="d-block text-center">{{ $cat->category_name }}</small>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Next Arrow -->
        <button class="cat-nav cat-next">&gt;</button>
    </div>
</div>

<!-- Subcategory Modal -->
<div id="subcat-global-modal" class="subcat-modal-global">
    <div class="subcat-content"></div>
</div>

<style>
/* Arrows inline */
.cat-nav {
    background:#fff;
    border:1px solid #ddd;
    font-size:20px;
    width:35px;
    height:35px;
    border-radius:50%;
    cursor:pointer;
    transition:0.3s;
    flex-shrink:0;
    display:flex;
    align-items:center;
    justify-content:center;
}
.cat-nav:hover { background:#f8f9fa; }

/* Hide scroll bar but keep scroll */
.category-carousel-wrapper {
    overflow:hidden;
}
.category-carousel {
    gap:15px; /* reduced gap (was 25px) */
    overflow-x:auto;
    overflow-y:visible;
    scroll-behavior:smooth;
    padding:8px 0; /* reduced padding */
    scrollbar-width:none; /* Firefox */
}
.category-carousel::-webkit-scrollbar { display:none; }

/* Category Circle */
.category-head-circle {
    width:80px;
    height:80px;
    border-radius:50%;
    overflow:hidden;
    border:2px solid #eee;
    display:flex;
    align-items:center;
    justify-content:center;
    transition: transform 0.3s, border-color 0.3s;
}
.category-head-circle img {
    width:100%;
    height:100%;
    object-fit:cover;
    border-radius:50%;
    transition:transform 0.3s;
}
.cat-item:hover .category-head-circle {
    transform:scale(1.1);
    border-color:#ff9800;
}
.cat-item:hover img { transform:scale(1.05); }

/* Subcategory Modal */
.subcat-modal-global {
    position:absolute;
    top:100px; left:0;
    display:none; flex-direction:column;
    background:#fff; border-radius:10px; padding:10px 15px;
    box-shadow:0 8px 20px rgba(0,0,0,0.2); z-index:9999; min-width:180px;
}
.subcat-modal-global .subcat-link {
    font-size:14px; color:#555; text-decoration:none; margin-bottom:5px;
}
.subcat-modal-global .subcat-link:hover { color:#ff9800; }

/* Mobile: completely hide */
@media (max-width: 768px) { 
    .category-head-desktop { display:none !important; }
}
/* Cat item container */
.top-small-item {
    width: 100px;           /* fixed width for equal sizing */
    flex: 0 0 auto;         /* prevent shrinking/stretching */
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: flex-start;
    text-align: center;
}

/* Category name (always 2 lines, ellipsis if too long) */
.top-small-item small {
    display: block;
    max-width: 100%;
    font-size: 13px;
    line-height: 1.2;
    margin-top: 5px;
    white-space: nowrap;       /* keep single line */
    overflow: hidden;
    text-overflow: ellipsis;   /* ... if too long */
}

/* Make carousel items centered */
.category-carousel {
    display: flex;
    justify-content: center;   /* center items horizontally */
    align-items: flex-start;
    gap: 20px;
    padding: 10px 0;
    overflow-x: auto;
    scrollbar-width: none;
}
.category-carousel::-webkit-scrollbar { display: none; }

</style>

<script>
document.addEventListener('DOMContentLoaded', function(){
    const carousel = document.querySelector('.category-carousel');
    const prev = document.querySelector('.cat-prev');
    const next = document.querySelector('.cat-next');
    if(prev && next && carousel){
        prev.addEventListener('click', ()=>carousel.scrollBy({ left:-200, behavior:'smooth' }));
        next.addEventListener('click', ()=>carousel.scrollBy({ left:200, behavior:'smooth' }));
    }

    const catItems = document.querySelectorAll('.cat-item');
    const modal = document.getElementById('subcat-global-modal');
    const modalContent = modal.querySelector('.subcat-content');
    let hideTimeout;
    const isTouchDevice = 'ontouchstart' in window || navigator.maxTouchPoints > 0;

    catItems.forEach(item => {
        const catId = item.dataset.catId;

        const showModal = () => {
            fetch(`/categories/${catId}/subcategories`).then(res=>res.json()).then(data=>{
                if(data.length > 0){
                    modalContent.innerHTML='';
                    data.forEach(sub=>{
                        const link=document.createElement('a');
                        link.href=`/product?sub_category=${sub.id}`;
                        link.textContent=sub.sub_category_name;
                        link.className='subcat-link';
                        modalContent.appendChild(link);
                    });
                    const rect=item.getBoundingClientRect();
                    modal.style.top = rect.bottom + window.scrollY + 'px';
                    modal.style.left = rect.left + window.scrollX + 'px';
                    modal.style.display='flex';
                } else { modal.style.display='none'; }
            }).catch(()=>{ modal.style.display='none'; });
        };

        if(isTouchDevice){
            let tapped=false;
            item.addEventListener('click', e=>{
                if(!tapped){ e.preventDefault(); showModal(); tapped=true;
                    document.addEventListener('click', function hideModal(ev){
                        if(!item.contains(ev.target) && !modal.contains(ev.target)){
                            modal.style.display='none'; tapped=false;
                            document.removeEventListener('click', hideModal);
                        }
                    });
                } else { window.location.href=`/product?category=${catId}`; }
            });
        } else {
            item.addEventListener('mouseenter', ()=>{ clearTimeout(hideTimeout); showModal(); });
            item.addEventListener('mouseleave', ()=>{ hideTimeout=setTimeout(()=>{ if(!modal.matches(':hover')) modal.style.display='none'; },200); });
            item.addEventListener('click', ()=>window.location.href=`/product?category=${catId}`);
        }
    });

    modal.addEventListener('mouseenter', ()=>{ clearTimeout(hideTimeout); modal.style.display='flex'; });
    modal.addEventListener('mouseleave', ()=>{ hideTimeout=setTimeout(()=>{ modal.style.display='none'; },200); });
});
</script>
@endif
<!-- ================= End Category Head ================= -->

<!-- ================= Header Carousel ================= -->
<div class="container-fluid bg-white py-2 my-3">
    <div id="header-carousel" class="carousel slide" data-ride="carousel">
        <div class="carousel-inner">
            @foreach([1,2] as $i)
            <div class="carousel-item {{ $i==1?'active':'' }}" style="height: 350px;">
                <img class="img-fluid" src="{{ asset($banners->{'slider_image'.$i} ?? 'default.jpg' ) }}" alt="Banner {{ $i }}">

                @if(!empty($banners->{'slider_text'.$i.'_h4'}) || !empty($banners->{'slider_text'.$i.'_h3'}))
                <div class="carousel-caption d-flex flex-column align-items-center justify-content-center">
                    <div class="p-3" style="max-width:700px;">
                        @if(!empty($banners->{'slider_text'.$i.'_h4'}))
                            <h4 class="text-light text-uppercase font-weight-medium mb-3">
                                {{ $banners->{'slider_text'.$i.'_h4'} }}
                            </h4>
                        @endif

                        @if(!empty($banners->{'slider_text'.$i.'_h3'}))
                            <h3 class="display-4 text-white font-weight-semi-bold mb-4">
                                {{ $banners->{'slider_text'.$i.'_h3'} }}
                            </h3>
                        @endif

                        <a href="/product" class="btn btn-light py-2 px-3">Shop Now</a>
                    </div>
                </div>
                @endif

            </div>
            @endforeach
        </div>

        <a class="carousel-control-prev" href="#header-carousel" data-slide="prev">
            <div class="btn btn-dark" style="width:45px; height:45px;">
                <span class="carousel-control-prev-icon mb-n2"></span>
            </div>
        </a>
        <a class="carousel-control-next" href="#header-carousel" data-slide="next">
            <div class="btn btn-dark" style="width:45px; height:45px;">
                <span class="carousel-control-next-icon mb-n2"></span>
            </div>
        </a>
    </div>
</div>

    <!-- ================= Discount / Marquee ================= -->
@if($discountHeading)
    <div class="news-ticker" id="newsTicker">
        <div class="news-ticker__content" id="newsTickerContent">
            <span style="margin-right:250px;">{!! $discountHeading !!}</span>
            <span style="margin-right:250px;">{!! $discountHeading !!}</span>
            <span style="margin-right:250px;">{!! $discountHeading !!}</span>
        </div>
    </div>

</div>


<style>
.news-ticker{background:#ff9800;width:100%;overflow:hidden;position:relative;}
.news-ticker__content{display:inline-block;white-space:nowrap;color:#fff;font-weight:600;font-size:16px;padding:8px 0;position:relative;left:0;}
@media(max-width:768px){.news-ticker__content{font-size:14px;}}
</style>
<script>
document.addEventListener('DOMContentLoaded',()=>{ 
    const ticker=document.getElementById('newsTickerContent'); 
    let currentX=0, speed=1; 
    const contentWidth=ticker.offsetWidth; 
    function animate(){ 
        currentX-=speed; 
        if(currentX <= -contentWidth/3) currentX=0; 
        ticker.style.transform=`translateX(${currentX}px)`; 
        requestAnimationFrame(animate); 
    } 
    animate(); 
});
</script>
@endif

<!-- ================= Featured Section ================= -->
<div class="container-fluid bg-white py-4 my-3 shadow-sm d-none d-md-block">
    <div class="row px-xl-5">
        @foreach([
            ['icon'=>'fa fa-check','title'=>'Quality Product'],
            ['icon'=>'fa fa-shipping-fast','title'=>'Free Shipping'],
            ['icon'=>'fas fa-exchange-alt','title'=>'14-Day Return'],
            ['icon'=>'fa fa-phone-volume','title'=>'24/7 Support']
        ] as $feature)
        <div class="col-lg-3 col-md-6 col-sm-12 mb-3">
            <div class="feature-box border bg-light rounded p-4 h-100 d-flex flex-column justify-content-center align-items-center text-center">
                <h2 class="{{ $feature['icon'] }} text-primary mb-3"></h2>
                <h5 class="font-weight-semi-bold m-0">{{ $feature['title'] }}</h5>
            </div>
        </div>
        @endforeach
    </div>
</div>


<style>
.feature-box {
    transition: transform 0.3s, box-shadow 0.3s;
}
.feature-box:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 20px rgba(0,0,0,0.15);
}
</style>

<!-- ================= Categories Grid: Desktop ================= -->
<div class="container-fluid bg-white py-5 my-3 shadow-sm categories-grid-desktop">
    <div class="row px-xl-5">
        @foreach($categoriesAll as $category)
        <div class="col-lg-4 col-md-6 mb-3 desktop-category-item">
            <div class="cat-item d-flex flex-column border bg-light p-3 rounded h-100 text-center">
                <a href="/product?category={{ $category->id }}" class="cat-img position-relative overflow-hidden mb-3">
                    <img class="img-fluid" src="{{ asset($category->img_url ?? 'uploads/img/default.jpg') }}" alt="{{ $category->category_name }}">
                </a>
                 <a href="/product?category={{ $category->id }}" class="no-underline">
                <h5 class="font-weight-semi-bold m-0">{{ $category->category_name }}</h5> </a>
            </div>
        </div>
        @endforeach
    </div>
</div>

<!-- ================= Categories Grid: Mobile ================= -->
<div class="container-fluid bg-white py-5 my-3 shadow-sm categories-grid-mobile">
    <div class="row px-xl-5 no-gutters">
        @foreach($categoryHead as $category)
        <div class="col-4 mobile-category-item">
            <div class="cat-item d-flex flex-column border bg-light p-2 rounded h-100 text-center">
                <a href="/product?category={{ $category->id }}" class="cat-img position-relative overflow-hidden mb-2">
                    <img class="img-fluid" src="{{ asset($category->img_url ?? 'uploads/img/default.jpg') }}" alt="{{ $category->category_name }}">
                </a>
                  <a href="/product?category={{ $category->id }}" class="no-underline">
                <h5 class="font-weight-semi-bold m-0 category-title">{{ $category->category_name }}</h5> </a>
            </div>
        </div>
        @endforeach
    </div>
</div>
<script>
    // Ensure that only one tap is needed by setting the link in JS
    document.querySelectorAll('.mobile-category-item').forEach(item => {
        item.addEventListener('click', function() {
            // On click, redirect to the category URL
            const link = this.querySelector('a');
            if (link) {
                window.location.href = link.href;
            }
        });
    });
</script>
<style>
/* ------------------ Desktop ------------------ */
.categories-grid-desktop {
    display: flex;
}

.desktop-category-item {
    display: block;
}

/* ------------------ Mobile ------------------ */
.categories-grid-mobile {
    display: none; /* hidden by default */
}
/* ------------------ Media Queries ------------------ */
@media (max-width: 767px) {
    /* Hide desktop */
    .categories-grid-desktop {
        display: none;
    }

    /* Show mobile grid */
    .categories-grid-mobile {
        display: flex;
        flex-wrap: wrap;
    }

    .mobile-category-item {
        flex: 0 0 33.333%; /* 3 per row */
        padding: 0;
        text-align: center;
    }

    .mobile-category-item .cat-item {
        padding: 0.5rem;
        border-radius: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    /* Fixed image size */
    .mobile-category-item .cat-img {
        width: 80px;   /* fixed width */
        height: 80px;  /* fixed height */
        margin: 0 auto 5px auto;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .mobile-category-item .cat-img img {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain; /* keep aspect ratio */
    }

    /* Fixed title position */
    .mobile-category-item .category-title {
        font-size: 12px;
        line-height: 1.2;
        margin: 0;
        min-height: 28px; /* reserve space so all titles align */
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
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


<!-- Offer Start -->
<div class="container-fluid offer pt-5">
    <div class="row px-xl-5">
        <!-- First Offer -->
        <div class="col-md-6 pb-4">
            <div class="position-relative bg-secondary text-center text-md-right text-white mb-2 py-5 px-5" style="box-shadow: rgba(0, 0, 0, 0.24) 0px 3px 8px;">
                <img src="{{ asset($banners->short_banner1_image ?? 'default.jpg')  }}" alt="Offer 1">
                <div class="position-relative" style="z-index: 1;">
                    <h5 class="text-uppercase text-primary mb-3">{{ $banners->short_banner1_h5 ?? 'default.jpg' }}</h5>
                    <h1 class="mb-4 font-weight-semi-bold">{{ $banners->short_banner1_h1 ?? 'default.jpg' }}</h1>
                    <a href="/product" class="btn btn-outline-primary py-md-2 px-md-3">Shop Now</a>
                </div>
            </div>
        </div>

        <!-- Second Offer -->
        <div class="col-md-6 pb-4">
            <div class="position-relative bg-secondary text-center text-md-left text-white  mb-2 py-5 px-5" style="box-shadow: rgba(0, 0, 0, 0.24) 0px 3px 8px;">
                <img src="{{ asset($banners->short_banner2_image ?? 'default.jpg') }}" alt="Offer 2">
                <div class="position-relative" style="z-index: 1;">
                    <h5 class="text-uppercase text-primary mb-3">{{ $banners->short_banner2_h5 ?? 'default.jpg' }}</h5>
                    <h1 class="mb-4 font-weight-semi-bold">{{ $banners->short_banner2_h1 ?? 'default.jpg' }}</h1>
                    <a href="/product" class="btn btn-outline-primary py-md-2 px-md-3">Shop Now</a>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Offer End -->

<!-- ================= Products - Trendy ================= -->
<div class="container-fluid bg-white py-3 my-3 shadow-sm"> <!-- py-5 -> py-3 -->
    <div class="text-center mb-3"> <!-- mb-4 -> mb-3 -->
        <h2 class="section-title px-3"><span class="px-2">Trendy Products</span></h2> <!-- px-xl-5 -> px-3 -->
    </div>
    <div class="row px-3 pb-2"> <!-- px-xl-5 -> px-3, pb-3 -> pb-2 -->
        @foreach($randomProducts as $product)
            @include('components.product-card', ['product' => $product])
        @endforeach
    </div>
</div>

<!-- ================= Advertising Banner ================= -->
<div class="container-fluid py-3 my-3">
    <div class="row justify-content-center">
        <!-- First Banner -->
        <div class="col-md-6 col-12 mb-3 mb-md-0">
            <a href="{{ $banners->ad1_url ?? '#' }}">
                <img src="{{ asset($banners->ad_banner1 ?? 'default.jpg') }}" alt="Special Offer Banner 1" 
                     class="img-fluid w-100 rounded shadow-lg" 
                     style="max-height: 250px; object-fit: cover; box-shadow: rgba(0, 0, 0, 0.16) 0px 3px 6px, rgba(0, 0, 0, 0.23) 0px 3px 6px;">
            </a>
        </div>
        <!-- Second Banner -->
        <div class="col-md-6 col-12">
             <a href="{{ $banners->ad2_url ?? '#' }}">
                <img src="{{ asset($banners->ad_banner2 ?? 'default.jpg') }}" alt="Special Offer Banner 1" 
                     class="img-fluid w-100 rounded shadow-lg" 
                     style="max-height: 250px; object-fit: cover; box-shadow: rgba(0, 0, 0, 0.16) 0px 3px 6px, rgba(0, 0, 0, 0.23) 0px 3px 6px;">
            </a>
        </div>
    </div>
</div>



<!-- ================= Products - Just Arrived ================= -->
<div class="container-fluid bg-white py-3 my-3 shadow-sm"> <!-- py-5 -> py-3 -->
    <div class="text-center mb-3"> <!-- mb-4 -> mb-3 -->
        <h2 class="section-title px-3"><span class="px-2">Just Arrived</span></h2>
    </div>
    <div class="row px-3 pb-2"> <!-- px-xl-5 -> px-3, pb-3 -> pb-2 -->
        @foreach($latestProducts as $product)
            @include('components.product-card', ['product' => $product])
        @endforeach
    </div>
</div>

<!-- ================= Brands Carousel ================= -->
<div class="container-fluid bg-white py-3 my-3 shadow-sm">
    <div class="row px-3">
        <div class="col">
            <div class="owl-carousel vendor-carousel">
                @foreach($brands as $brand)
                <div class="vendor-item px-2">
                    <a href="/product?brand={{ $brand->id }}" class="cat-img position-relative overflow-hidden mb-2">
                        <img src="{{ asset($brand->img_url ?? 'uploads/img/default-brand.jpg') }}" 
                             alt="{{ $brand->brand_name }}" 
                             class="img-fluid rounded border"> <!-- box effect -->
                    </a>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<style>
.vendor-item img {
    max-height: 120px; /* larger size for brand logos */
    object-fit: contain;
}
</style>



<!-- ================= Available Voucher Modal ================= -->
<div id="availableVoucherModal" class="custom-modal">
  <div class="custom-modal-content modern-modal">
   <div class="modal-icon">
  <!-- Voucher Ticket SVG -->
  <svg height="84px" width="104px" viewBox="0 0 512 512" xmlns="http://www.w3.org/2000/svg" xml:space="preserve">
    <path style="fill:#FF507D;" d="M503.172,114.759H392.828c-2.438,0-4.414,1.976-4.414,4.414v3.915
      c0,9.506-7.306,17.686-16.801,18.134c-10.138,0.478-18.509-7.602-18.509-17.635v-4.414c0-2.438-1.976-4.414-4.414-4.414H8.828
      c-4.875,0-8.828,3.953-8.828,8.828v264.828c0,4.875,3.953,8.828,8.828,8.828H348.69c2.438,0,4.414-1.976,4.414-4.414v-3.915
      c0-9.506,7.306-17.686,16.801-18.134c10.138-0.478,18.509,7.602,18.509,17.635v4.414c0,2.438,1.976,4.414,4.414,4.414h110.345
      c4.875,0,8.828-3.953,8.828-8.828V123.586C512,118.711,508.047,114.759,503.172,114.759z M379.586,344.276
      c0,4.875-3.948,8.828-8.828,8.828c-4.879,0-8.828-3.953-8.828-8.828v-17.655c0-4.875,3.948-8.828,8.828-8.828
      c4.879,0,8.828,3.953,8.828,8.828V344.276z M379.586,291.31c0,4.875-3.948,8.828-8.828,8.828c-4.879,0-8.828-3.953-8.828-8.828
      v-17.655c0-4.875,3.948-8.828,8.828-8.828c4.879,0,8.828,3.953,8.828,8.828V291.31z M379.586,238.345
      c0,4.875-3.948,8.828-8.828,8.828c-4.879,0-8.828-3.953-8.828-8.828V220.69c0-4.875,3.948-8.828,8.828-8.828
      c4.879,0,8.828,3.953,8.828,8.828V238.345z M379.586,185.379c0,4.875-3.948,8.828-8.828,8.828c-4.879,0-8.828-3.953-8.828-8.828
      v-17.655c0-4.875,3.948-8.828,8.828-8.828c4.879,0,8.828,3.953,8.828,8.828V185.379z"/>
    <path style="fill:#D23C69;" d="M379.586,167.724v17.655c0,4.875-3.948,8.828-8.828,8.828v17.655c4.879,0,8.828,3.953,8.828,8.828
      v17.655c0,4.875-3.948,8.828-8.828,8.828v17.655c4.879,0,8.828,3.953,8.828,8.828v17.655c0,4.875-3.948,8.828-8.828,8.828v17.655
      c4.879,0,8.828,3.953,8.828,8.828v17.655c0,4.875-3.948,8.828-8.828,8.828v17.655c9.75,0,17.655,7.905,17.655,17.655v4.414
      c0,2.438,1.976,4.414,4.414,4.414h110.345c4.875,0,8.828-3.953,8.828-8.828V123.586c0-4.875-3.953-8.828-8.828-8.828H392.828
      c-2.438,0-4.414,1.976-4.414,4.414v4.414c0,9.75-7.905,17.655-17.655,17.655v17.655
      C375.638,158.897,379.586,162.849,379.586,167.724z"/>
    <polygon style="fill:#FFDC64;" points="512,247.172 194.207,247.172 194.207,114.759 176.552,114.759 176.552,247.172 0,247.172 
      0,264.828 176.552,264.828 176.552,397.241 194.207,397.241 194.207,264.828 512,264.828 "/>
    <path style="fill:#FFC850;" d="M275.985,264.737c-5.807-4.467-5.807-13.009,0-17.474c0.039-0.03,0.078-0.061,0.117-0.09h-81.895
      v-81.895c-0.03,0.039-0.061,0.078-0.09,0.117c-4.467,5.807-13.009,5.807-17.474,0c-0.03-0.039-0.061-0.078-0.09-0.117v81.895H94.657
      c0.039,0.03,0.078,0.061,0.117,0.09c5.807,4.467,5.807,13.009,0,17.474c-0.039,0.03-0.078,0.061-0.117,0.09h81.895v81.895
      c0.03-0.039,0.061-0.078,0.09-0.117c4.467-5.807,13.009-5.807,17.474,0c0.03,0.039,0.061,0.078,0.09,0.117v-81.895h81.895
      C276.063,264.798,276.023,264.767,275.985,264.737z"/>
    <path style="fill:#FFDC64;" d="M217.517,256c18.711-6.222,41.292-15.551,52.973-27.233c7.734-7.732,11.992-18.008,11.992-28.939
      c0-10.931-4.258-21.216-11.991-28.94c-7.724-7.733-18.008-11.991-28.94-11.991s-21.207,4.258-28.94,11.991
      c-11.681,11.681-21.011,34.262-27.233,52.973c-6.222-18.711-15.551-41.292-27.233-52.973c-7.731-7.733-18.007-11.991-28.938-11.991
      s-21.216,4.258-28.94,11.991c-7.733,7.724-11.991,18.008-11.991,28.94c0,10.931,4.258,21.207,11.991,28.94
      c11.681,11.681,34.262,21.011,52.973,27.233c-18.711,6.222-41.292,15.551-52.973,27.233c-7.733,7.732-11.991,18.007-11.991,28.938
      c0,10.931,4.258,21.216,11.991,28.94c7.724,7.733,18.008,11.991,28.94,11.991s21.207-4.258,28.94-11.991
      c11.681-11.681,21.011-34.262,27.233-52.973c6.222,18.711,15.551,41.292,27.233,52.973c7.732,7.733,18.007,11.991,28.938,11.991
      s21.216-4.258,28.94-11.991c7.733-7.724,11.991-18.008,11.991-28.94c0-10.932-4.258-21.207-11.991-28.94
      C258.809,271.551,236.23,262.222,217.517,256z M225.095,183.371c4.396-4.396,10.241-6.819,16.457-6.819s12.061,2.422,16.457,6.819
      c4.396,4.397,6.819,10.241,6.819,16.457c0,6.216-2.422,12.061-6.819,16.457c-11.577,11.577-40.526,21.725-60.293,27.38
      C203.371,223.896,213.517,194.948,225.095,183.371z M105.931,199.828c0-6.216,2.422-12.061,6.819-16.457
      c4.397-4.396,10.241-6.819,16.457-6.819c6.216,0,12.061,2.422,16.457,6.819c11.577,11.577,21.725,40.526,27.38,60.294
      c-19.767-5.655-48.715-15.801-60.294-27.38C108.353,211.887,105.931,206.044,105.931,199.828z M145.664,328.629
      c-8.793,8.793-24.12,8.793-32.914,0c-4.396-4.396-6.819-10.241-6.819-16.457c0-6.216,2.422-12.061,6.819-16.457
      c11.577-11.577,40.526-21.725,60.294-27.38C167.388,288.104,157.241,317.052,145.664,328.629z M258.008,328.629
      c-8.793,8.793-24.12,8.793-32.914,0c-11.577-11.577-21.725-40.526-27.38-60.293c19.767,5.655,48.715,15.801,60.294,27.38
      c4.396,4.396,6.819,10.241,6.819,16.457C264.828,318.388,262.406,324.233,258.008,328.629z"/>
  </svg>
</div>

    <h5 class="modal-title">Available Vouchers</h5>
    <div id="voucherList">
      @if($vouchers->count() > 0)
        <div class="voucher-list">
          @foreach($vouchers as $voucher)
            <div class="voucher-card">
              <div class="voucher-info">
                <h3>{{ $voucher->voucher_name }}</h3>
                <p>Get <span class="voucher-amount">{{ $voucher->amount }} Taka</span> off on shopping over <span class="voucher-limit">{{ $voucher->shopping_limit }} Taka</span></p>
              </div>
              <div class="voucher-badge use-now" data-voucher="{{ $voucher->voucher_name }}">Use Now</div>
            </div>
          @endforeach
        </div>
      @else
        <p class="no-vouchers">No vouchers available right now.</p>
      @endif
    </div>
    <div class="text-end mt-3">
      <button class="btn btn-gradient closeVoucherModal">Close</button>
    </div>
  </div>
</div>

<style>
/* Voucher Modal Styles */
.custom-modal{display:flex;justify-content:center;align-items:center;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.6);z-index:1500;padding:10px;opacity:0;pointer-events:none;transition:opacity 0.4s ease;}
.show{opacity:1;pointer-events:auto;}
.custom-modal-content.modern-modal{background:#fff;border-radius:15px;width:450px;max-width:95%;max-height:80vh;overflow-y:auto;position:relative;padding:30px 20px 20px;box-shadow:0 15px 35px rgba(0,0,0,0.3);text-align:center;transform:translateY(-50px);opacity:0;transition:all 0.4s ease;}
.custom-modal.show .custom-modal-content{transform:translateY(0);opacity:1;}
.modal-icon{margin-bottom:15px;animation:bounce 1s infinite alternate;}
.modal-title{font-size:22px;font-weight:600;margin-bottom:20px;color:#333;}
.voucher-list{display:flex;flex-direction:column;gap:15px;}
.voucher-card{background:#f8f9fa;border-radius:12px;padding:15px 12px;display:flex;justify-content:space-between;align-items:center;box-shadow:0 5px 15px rgba(0,0,0,0.05);transition:all 0.3s ease;cursor:pointer;}
.voucher-card:hover{transform:translateY(-3px) scale(1.02);box-shadow:0 8px 20px rgba(0,0,0,0.12);}
.voucher-info h3{font-size:16px;color:#222;margin:0;}
.voucher-info p{margin:5px 0 0;font-size:14px;color:#555;}
.voucher-amount{color:#4CAF50;font-weight:600;}
.voucher-limit{color:#2196F3;font-weight:600;}
.voucher-badge.use-now{background:#ff9800;color:#fff;padding:6px 14px;border-radius:50px;font-size:13px;font-weight:500;transition:0.3s;}
.voucher-badge.use-now:hover{background:#fb8c00;}
.btn-gradient{background:linear-gradient(90deg,#4CAF50,#81C784);border:none;color:#fff;padding:8px 18px;border-radius:50px;font-weight:500;cursor:pointer;transition:0.3s;}
.btn-gradient:hover{background:linear-gradient(90deg,#388E3C,#66BB6A);}
.no-vouchers{color:#888;font-style:italic;}
@keyframes bounce{0%{transform:translateY(0);}100%{transform:translateY(-8px);}}
@media(max-width:500px){.custom-modal-content.modern-modal{width:90%;padding:25px 15px;}.voucher-info p{font-size:13px;}.voucher-info h3{font-size:15px;}}
</style>

<!-- Modal Overlay -->
<div id="notifyOverlay" style="
    position: fixed;
    inset: 0;
    background: rgba(0,0,0,0.5);
    z-index: 9998;
    display: none;
"></div>

<!-- Bottom Notification Modal -->
<div id="notifyModal" style="
    position: fixed;
    bottom: -300px;
    left: 0;
    width: 100%;
    background: #fff;
    border-top-left-radius: 10px;
    border-top-right-radius: 10px;
    box-shadow: 0 -2px 15px rgba(0,0,0,0.3);
    padding: 20px;
    text-align: center;
    z-index: 9999;
    transition: bottom 0.5s ease;
">
    <h3 style="margin-bottom: 10px;">Stay Updated!</h3>
    <p style="margin-bottom: 10px;">Enable notifications to get instant updates about our latest offers and products.</p>
    <p style="font-size: 12px; color: #888; margin-bottom: 15px;">
        We respect your privacy. Your data will not be shared and you can unsubscribe anytime.
    </p>
    <button id="notifyOkBtn" style="
        background-color: #007bff;
        color: #fff;
        border: none;
        padding: 10px 20px;
        border-radius: 5px;
        cursor: pointer;
        font-size: 16px;
    ">OK</button>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {

    // ======= Helper =======
    function urlBase64ToUint8Array(base64String) {
        const padding = '='.repeat((4 - base64String.length % 4) % 4);
        const base64 = (base64String + padding).replace(/-/g, '+').replace(/_/g, '/');
        const rawData = window.atob(base64);
        return Uint8Array.from([...rawData].map(c => c.charCodeAt(0)));
    }

    // ======= Push Notification Modal Logic (declared early so voucher callback can call it) =======
    const NOTIFY_INTERVAL = 24 * 60 * 60 * 1000; // 24 hours
    const notifyModal = document.getElementById('notifyModal');
    const notifyOverlay = document.getElementById('notifyOverlay');
    const notifyOkBtn = document.getElementById('notifyOkBtn');

    function showNotifyModal() {
        if (!notifyModal) return;
        if (notifyOverlay) notifyOverlay.style.display = 'block';
        notifyModal.style.display = 'block';
        // small delay so CSS transition applies
        setTimeout(() => { notifyModal.style.bottom = '0'; }, 50);
    }

    function hideNotifyModal() {
        if (!notifyModal) return;
        if (notifyOverlay) notifyOverlay.style.display = 'none';
        notifyModal.style.bottom = '-300px';
        setTimeout(() => { notifyModal.style.display = 'none'; }, 500);
    }

    function shouldShowNotifyModal() {
        if (!notifyModal) return false;
        const notifyAllowed = localStorage.getItem('notifyAllowed');
        const notifyDeclined = localStorage.getItem('notifyDeclined');
        const now = Date.now();
        if (notifyAllowed) return false; // already allowed -> don't show
        if (!notifyDeclined) return true; // never declined -> show
        return now - parseInt(notifyDeclined, 10) > NOTIFY_INTERVAL; // declined but expired
    }

    async function subscribePush() {
        try {
            if (!("serviceWorker" in navigator) || !("PushManager" in window)) {
                console.log("Push notifications not supported in this browser.");
                hideNotifyModal();
                return;
            }

            const permission = await Notification.requestPermission();
            if (permission !== "granted") {
                localStorage.setItem('notifyDeclined', Date.now());
                hideNotifyModal();
                return;
            }

            const register = await navigator.serviceWorker.register("/sw.js", { scope: "/" });
            const readySW = await navigator.serviceWorker.ready;

            const subscription = await readySW.pushManager.subscribe({
                userVisibleOnly: true,
                applicationServerKey: urlBase64ToUint8Array("{{ env('VAPID_PUBLIC_KEY') }}"),
            });

            await fetch("/subscribe/notification", {
                method: "POST",
                body: JSON.stringify(subscription),
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute("content")
                },
            });

            localStorage.setItem('notifyAllowed', true);
            localStorage.removeItem('notifyDeclined');
            hideNotifyModal();
        } catch (err) {
            console.error("Push subscription error:", err);
            alert("Subscription failed: " + (err.message || err));
            hideNotifyModal();
        }
    }

    if (notifyOkBtn) {
        notifyOkBtn.addEventListener('click', subscribePush);
    }

    // ======= Voucher Modal Logic =======
    const voucherModal = document.getElementById('availableVoucherModal');
    if (voucherModal) {
        const closeVoucherButtons = voucherModal.querySelectorAll('.closeVoucherModal');
        const useButtons = voucherModal.querySelectorAll('.use-now');
        const modalContent = voucherModal.querySelector('.custom-modal-content'); // inner content
        const VOUCHER_STORAGE_KEY = 'lastVoucherModalShown';
        const VOUCHER_INTERVAL = 6 * 60 * 60 * 1000; // 6 hours

        let voucherClosedCallback = null; // callback to run once voucher closes

        function shouldShowVoucherModal() {
            const lastShown = localStorage.getItem(VOUCHER_STORAGE_KEY);
            if (!lastShown) return true;
            return Date.now() - parseInt(lastShown, 10) > VOUCHER_INTERVAL;
        }

        function showVoucherModal() {
            // set display first so transitions work
            voucherModal.style.display = 'flex';
            // small delay to allow browser to apply display before opacity
            setTimeout(() => {
                voucherModal.classList.add('show');
                voucherModal.style.opacity = '1';
            }, 10);
            localStorage.setItem(VOUCHER_STORAGE_KEY, Date.now().toString());
        }

        function closeVoucherModal() {
            // If already hidden, do nothing
            if (voucherModal.style.display === 'none' || !voucherModal.classList.contains('show')) {
                // still ensure callback runs once if it's set (but only if closed state hasn't triggered it)
                if (typeof voucherClosedCallback === 'function') {
                    const cb = voucherClosedCallback;
                    voucherClosedCallback = null;
                    cb();
                }
                return;
            }

            // Visual hide
            voucherModal.classList.remove('show');
            voucherModal.style.opacity = '0';
            setTimeout(() => {
                voucherModal.style.display = 'none';
                // call the callback (once) after the hide transition finishes
                if (typeof voucherClosedCallback === 'function') {
                    const cb = voucherClosedCallback;
                    voucherClosedCallback = null;
                    try { cb(); } catch (e) { console.error(e); }
                }
            }, 400);
        }

        // stop clicks inside modal content from bubbling to overlay (avoid accidental close)
        if (modalContent) {
            modalContent.addEventListener('click', function (e) { e.stopPropagation(); });
        }

        // close buttons
        closeVoucherButtons.forEach(btn => {
            btn.addEventListener('click', closeVoucherModal);
        });

        // overlay click -> close
        voucherModal.addEventListener('click', function (e) {
            if (e.target === voucherModal) {
                closeVoucherModal();
            }
        });

        // Escape key closes
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && voucherModal.style.display === 'flex') {
                closeVoucherModal();
            }
        });

        // "Use Now" buttons: copy & then close
        useButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                const voucherName = btn.dataset.voucher;
                // if clipboard isn't available, just show copied text via prompt fallback
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(voucherName).then(() => {
                        const originalText = btn.textContent;
                        btn.textContent = 'Copied!';
                        btn.style.background = '#4CAF50';
                        setTimeout(() => {
                            closeVoucherModal();
                            btn.textContent = originalText || 'Use Now';
                            btn.style.background = ''; // reset
                        }, 900);
                    }).catch(err => {
                        console.error('Clipboard error', err);
                        alert('Copied: ' + voucherName);
                        closeVoucherModal();
                    });
                } else {
                    // fallback
                    try {
                        const ta = document.createElement('textarea');
                        ta.value = voucherName;
                        ta.setAttribute('readonly', '');
                        ta.style.position = 'absolute';
                        ta.style.left = '-9999px';
                        document.body.appendChild(ta);
                        ta.select();
                        document.execCommand('copy');
                        document.body.removeChild(ta);
                        const originalText = btn.textContent;
                        btn.textContent = 'Copied!';
                        btn.style.background = '#4CAF50';
                        setTimeout(() => {
                            closeVoucherModal();
                            btn.textContent = originalText || 'Use Now';
                            btn.style.background = '';
                        }, 900);
                    } catch (ex) {
                        console.error('Fallback clipboard failure', ex);
                        alert('Copied: ' + voucherName);
                        closeVoucherModal();
                    }
                }
            });
        });

        // Show voucher modal after 3s if allowed; set up notify callback to run once voucher closes.
        if (shouldShowVoucherModal()) {
            setTimeout(() => {
                showVoucherModal();
                // If notify should be shown after voucher closes, set the callback
                if (shouldShowNotifyModal && typeof shouldShowNotifyModal === 'function') {
                    const notifyAllowed = localStorage.getItem('notifyAllowed');
                    if (!notifyAllowed && shouldShowNotifyModal()) {
                        voucherClosedCallback = showNotifyModal;
                    }
                }
            }, 3000);
        } else {
            // Voucher not shown — if notify modal should show now, show it immediately
            if (shouldShowNotifyModal && typeof shouldShowNotifyModal === 'function') {
                const notifyAllowed = localStorage.getItem('notifyAllowed');
                if (!notifyAllowed && shouldShowNotifyModal()) {
                    showNotifyModal();
                }
            }
        }
    } else {
        // voucherModal not found — if notify should show, show immediately
        if (shouldShowNotifyModal && typeof shouldShowNotifyModal === 'function') {
            const notifyAllowed = localStorage.getItem('notifyAllowed');
            if (!notifyAllowed && shouldShowNotifyModal()) {
                showNotifyModal();
            }
        }
    }

});
</script>
@endpush


