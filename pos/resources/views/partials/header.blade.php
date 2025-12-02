<!-- Topbar + Navbar Start -->
<div class="sticky-header">
  <div class="container-fluid">
    <div class="row align-items-center py-1 px-2 px-xl-5"> <!-- py-1 instead of py-2 -->

      <!-- Logo (centered on mobile, left on desktop) -->
      <div class="col-12 col-lg-3 text-center text-lg-start mb-2 mb-lg-0">
        <a href="/" class="text-decoration-none">
          @if(!empty($website->logo))
            <img src="{{ asset($website->logo) }}" 
                 alt="{{ $website->name ?? 'Logo' }}" 
                 class="img-fluid"
                 style="max-height: 50px; width: auto;"> <!-- decreased max-height for mobile -->
          @else
            <h2 class="m-0 fw-bold text-primary" style="font-size: 1.5rem;">
              {{ $website->name ?? 'Bazaar' }}
            </h2>
          @endif
        </a>
      </div>

      <!-- Search (desktop only, middle) -->
      <div class="col-lg-6 d-none d-lg-block text-center">
        <form action="javascript:void(0)" class="position-relative">
          <div class="input-group">
            <input type="text" class="form-control" id="search-box" style="background-color: #F1F2F4; " placeholder="Search products..." autocomplete="off"/>
            <button type="button" class="btn btn-light border"><i class="fa fa-search text-primary"></i></button>
          </div>
          <div id="searchResults" class="position-absolute bg-white border w-100 mt-1" style="z-index:1050; display:none; max-height:400px; overflow-y:auto;"></div>
        </form>
      </div>

      <!-- Right icons (desktop only) -->
      <div class="col-lg-3 d-none d-lg-flex justify-content-end gap-2">
        <a href="/wishlist" class="btn border px-3 py-2">
          <i class="fas fa-heart text-primary"></i>
          <span class="badge">0</span>
        </a>
        <a href="/cart" class="btn border px-3 py-2">
          <i class="fas fa-shopping-cart text-primary"></i>
          <span class="badge">0</span>
        </a>
        @if(Session::has('user_id'))
          <a href="/dashboard" class="btn border px-3 py-2">
            <i class="fas fa-user-circle text-primary"></i>
          </a>
        @else
          <a href="/login" class="btn border px-3 py-2">
            <i class="fas fa-user text-primary"></i>
          </a>
        @endif
      </div>

    </div>
  </div>
</div>
<!-- Topbar + Navbar End -->


<!-- Bottom Navbar (mobile only) -->
<div class="mobile-bottom-nav d-lg-none">
  <a href="/product" class="nav-item">
    <i class="fa fa-search"></i>
  </a>
  <a href="/wishlist" class="nav-item">
    <i class="fas fa-heart"></i>
    <span class="badge">0</span>
  </a>
  <a href="/cart" class="nav-item">
    <i class="fas fa-shopping-cart"></i>
    <span class="badge">0</span>
  </a>
  @if(Session::has('user_id'))
    <a href="/dashboard" class="nav-item">
      <i class="fas fa-user-circle"></i>
    </a>
  @else
    <a href="/login" class="nav-item">
      <i class="fas fa-user"></i>
    </a>
  @endif
</div>


<style>
.sticky-header .badge {
    width: 24px;
    height: 24px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 0.75rem;
    border-radius: 50%;
}

.mobile-bottom-nav .nav-item span.small {
  font-size: 10px;
  display: block;
  margin-top: 2px;
  color: #333;
}

/* Bottom navbar for mobile */
.mobile-bottom-nav {
  position: fixed;
  bottom: 0;
  left: 0;
  right: 0;
  height: 55px;
  background: #fff;
  border-top: 1px solid #ddd;
  display: flex;
  justify-content: space-around;
  align-items: center;
  z-index: 2000;
}
.mobile-bottom-nav .nav-item {
  flex: 1;
  text-align: center;
  font-size: 1.2rem;
  color: #333;
  position: relative;
}
.mobile-bottom-nav .nav-item .badge {
  position: absolute;
  top: 5px;
  right: 25%;
  background: #84027E;
  color: #fff;
  font-size: 0.7rem;
  padding: 2px 5px;
  border-radius: 50%;
}
@media (max-width: 768px) {
  .sticky-header .row {
    padding-top: 5px !important;
    padding-bottom: 5px !important;
  }

  .sticky-header img {
    max-height: 55px !important;
  }
}

</style>
