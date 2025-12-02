 @php
    $role = Session::get('user_role');
@endphp

<link href="https://fonts.googleapis.com/css2?family=Roboto+Slab:wght@400;700;900&display=swap" rel="stylesheet">

  
    <!-- [ Pre-loader ] start -->
<div class="loader-bg fixed inset-0 bg-white dark:bg-themedark-cardbg z-[1034]">
  <div class="loader-track h-[5px] w-full inline-block absolute overflow-hidden top-0">
    <div class="loader-fill w-[300px] h-[5px] bg-primary-500 absolute top-0 left-0 animate-[hitZak_0.6s_ease-in-out_infinite_alternate]"></div>
  </div>
</div>
<!-- [ Pre-loader ] End -->

 <!-- [ Sidebar Menu ] start -->
<nav class="pc-sidebar">
  <div class="navbar-wrapper">
<div class="m-header flex items-center py-4 px-6 h-header-height gap-3">
    <!-- Cart Icon -->
    <i data-feather="shopping-cart" class="text-white" style="stroke-width:2;"></i>
    
    <!-- Website Name / Panel -->
    <h3 class="text-white font-extrabold text-lg tracking-wide" style="font-family: 'Roboto Slab', serif;">
        {{ $website->name ?? 'Bazaar' }}
    </h3>
</div>


    <div class="navbar-content h-[calc(100vh_-_74px)] py-2.5">
      <ul class="pc-navbar">
        <li class="pc-item pc-caption">
          <label>Navigation</label>
        </li>
        <li class="pc-item">
          <a href="/dashboard" class="pc-link">
            <span class="pc-micon">
              <i data-feather="home"></i>
            </span>
            <span class="pc-mtext">Dashboard</span>
          </a>
        </li>
        @if($role === 'admin')
        <li class="pc-item pc-caption">
          <label>Main</label>
          <i data-feather="sidebar"></i>
        </li>
        <li class="pc-item pc-hasmenu">
          <a href="#!" class="pc-link"><span class="pc-micon"> <i data-feather="package"></i> </span><span
              class="pc-mtext">Products</span><span class="pc-arrow"><i class="ti ti-chevron-right"></i></span></a>
          <ul class="pc-submenu">
            <li class="pc-item"><a class="pc-link" href="/categories">Categories</a></li>
            <li class="pc-item"><a class="pc-link" href="/subcategories">Sub Categories</a></li>
            <li class="pc-item"><a class="pc-link" href="/brands">Brands</a></li>
            <li class="pc-item"><a class="pc-link" href="/attributes">Attributes</a></li>
            <li class="pc-item"><a class="pc-link" href="/products">List Products</a></li>
          </ul>
        </li>
        @endif
         <li class="pc-item pc-caption">
          <label>Orders</label>
          <i data-feather="sidebar"></i>
        </li>
        <li class="pc-item pc-hasmenu">
          <a href="/orders" class="pc-link"><span class="pc-micon"> <i data-feather="shopping-cart"></i> </span><span
              class="pc-mtext">Order List</span></a>
        </li>
         @if($role === 'admin')
         <li class="pc-item pc-caption">
          <label>Users</label>
          <i data-feather="sidebar"></i>
        </li>
        <li class="pc-item pc-hasmenu">
          <a href="/users" class="pc-link"><span class="pc-micon"> <i data-feather="users"></i> </span><span
              class="pc-mtext">User List</span></a>
        </li>
        <!-- <li class="pc-item pc-caption">-->
        <!--  <label>Shops</label>-->
        <!--  <i data-feather="sidebar"></i>-->
        <!--</li>-->
        <!--<li class="pc-item pc-hasmenu">-->
        <!--  <a href="/shops" class="pc-link"><span class="pc-micon"> <i data-feather="flag"></i> </span><span-->
        <!--      class="pc-mtext">Shop List</span></a>-->
        <!--</li>-->
         <li class="pc-item pc-caption">
          <label>Messages</label>
          <i data-feather="sidebar"></i>
        </li>
        <li class="pc-item pc-hasmenu">
             <a href="#!" class="pc-link"><span class="pc-micon"> <i data-feather="message-circle"></i> </span><span
              class="pc-mtext">Message And Mail</span><span class="pc-arrow"><i class="ti ti-chevron-right"></i></span></a>
          <ul class="pc-submenu">
            <li class="pc-item"><a class="pc-link" href="/admin/messages">Message List</a></li>
            <li class="pc-item"><a class="pc-link" href="/campaign/create">Message Campaign</a></li>
            <li class="pc-item"><a class="pc-link" href="/push-notifications">Push Notification</a></li>
          </ul>
            <li class="pc-item pc-caption">
          <label>Queries</label>
          <i data-feather="sidebar"></i>
        </li>
            <li class="pc-item pc-hasmenu">
          <a href="/queries" class="pc-link"><span class="pc-micon"> <i data-feather="flag"></i> </span><span
              class="pc-mtext">Customers Queries</span></a>
        </li>
            <li class="pc-item pc-caption">
          <label>Stock Request</label>
          <i data-feather="sidebar"></i>
        </li>
            <li class="pc-item pc-hasmenu">
          <a href="/stock-requests" class="pc-link"><span class="pc-micon"> <i data-feather="flag"></i> </span><span
              class="pc-mtext">List</span></a>
        </li>
         <li class="pc-item pc-caption">
          <label>Settings</label>
          <i data-feather="sidebar"></i>
        </li>
        <li class="pc-item pc-hasmenu">
           <a href="#!" class="pc-link"><span class="pc-micon"> <i data-feather="settings"></i> </span><span
              class="pc-mtext">All Setting</span><span class="pc-arrow"><i class="ti ti-chevron-right"></i></span></a>
          <ul class="pc-submenu">
            <li class="pc-item"><a class="pc-link" href="/admin/about">About</a></li>
            <li class="pc-item"><a class="pc-link" href="/admin/shipping">Shipping</a></li>
            <li class="pc-item"><a class="pc-link" href="/admin/terms">Terms</a></li>
            <li class="pc-item"><a class="pc-link" href="/admin/privacy">Privacy</a></li>
            <li class="pc-item"><a class="pc-link" href="/admin/banner">Banners</a></li>
            <li class="pc-item"><a class="pc-link" href="/admin/website">Website</a></li>
            <li class="pc-item"><a class="pc-link" href="/admin/voucher">Voucher</a></li>
          </ul>
        </li>
         <li class="pc-item pc-caption">
          <label>Report</label>
          <i data-feather="sidebar"></i>
        </li>
        <li class="pc-item pc-hasmenu">
          <a href="#!" class="pc-link"><span class="pc-micon"> <i data-feather="clipboard"></i> </span><span
              class="pc-mtext">All Report</span><span class="pc-arrow"><i class="ti ti-chevron-right"></i></span></a>
          <ul class="pc-submenu">
            <li class="pc-item"><a class="pc-link" href="/reports/orders">Orders</a></li>
        </li>
        @endif
      </ul>
    </div>
  </div>
</nav>
<!-- [ Sidebar Menu ] end -->

