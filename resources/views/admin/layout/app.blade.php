<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Online Auction - Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="{{ asset('css/adminstyle.css') }}">
    
</head>
<body>

<!-- Sidebar -->
<div class="sidebar p-3" id="sidebar">
    <div class="text-center mb-4">
        <img src="{{ asset('images/slider/logo.jpg') }}"
             class="rounded-circle"
             width="80" height="80">
        <h5 class="mt-2">Admin Panel</h5>
    </div>

    <ul class="nav flex-column">

        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
               href="{{ route('admin.dashboard') }}">
                <i class="fa fa-home me-2"></i> Dashboard
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link d-flex justify-content-between align-items-center"
                data-bs-toggle="collapse"
                href="#categorySubmenu"
                aria-expanded="false">
                 <span>
                     <i class="fa-solid fa-folder-tree me-2"></i> Categories
                 </span>
                 <i class="fa-solid fa-chevron-down dropdown-arrow"></i>
            </a>
            <div class="collapse ps-3" id="categorySubmenu">
                <a class="nav-link" href="{{ route('admin.categories.index') }}">Show Categories</a>
                <a class="nav-link" href="{{ route('admin.categories.create') }}">Add Categories</a>
            </div>
        </li>

        <li class="nav-item">
            <a class="nav-link d-flex justify-content-between align-items-center"
                data-bs-toggle="collapse"
                href="#productSubmenu"
                aria-expanded="false">
                 <span>
                     <i class="fa-solid fa-box-open me-2"></i> Products
                 </span>
                 <i class="fa-solid fa-chevron-down dropdown-arrow"></i>
            </a>
            <div class="collapse ps-3" id="productSubmenu">
                <a class="nav-link" href="{{ route('admin.product.index') }}">Show Products</a>
                <a class="nav-link" href="{{ route('admin.product.create') }}">Add Product</a>
            </div>
        </li>

        <li class="nav-item">
            <a class="nav-link d-flex justify-content-between align-items-center"
                data-bs-toggle="collapse"
                href="#auctionSubmenu"
                aria-expanded="false">
                 <span>
                  <i class="fa-solid fa-hammer me-2"></i> Auctions
                 </span>
                 <i class="fa-solid fa-chevron-down dropdown-arrow"></i>
            </a>
            <div class="collapse ps-3" id="auctionSubmenu">
                <a class="nav-link" href="{{ route('admin.auctions.create') }}">Add Auction</a>
                <a class="nav-link" href="{{ route('admin.auctions.index') }}">All Auction</a>
            </div>
        </li>

         <li class="nav-item">
            <a class="nav-link d-flex justify-content-between align-items-center"
                data-bs-toggle="collapse"
                href="#bidsSubmenu"
                aria-expanded="false">
                 <span>
                     <i class="fa-solid fa-gavel me-2"></i> Bids
                 </span>
                 <i class="fa-solid fa-chevron-down dropdown-arrow"></i>
            </a>
            <div class="collapse ps-3" id="bidsSubmenu">
                <a class="nav-link" href="{{ route('admin.bids.index') }}">All Bids</a>
                <a class="nav-link" href="{{ route('admin.bids.highest') }}">highest Bids</a>
                <a class="nav-link" href="{{ route('admin.bids.winning') }}">Winning Bids</a>
            </div>
        </li>

        <li class="nav-item">
            <a class="nav-link d-flex justify-content-between align-items-center"
                data-bs-toggle="collapse"
                href="#usersSubmenu"
                aria-expanded="false">
                 <span>
                    <i class="fa-solid fa-users me-2"></i> Users
                 </span>
                 <i class="fa-solid fa-chevron-down dropdown-arrow"></i>
            </a>
            <div class="collapse ps-3" id="usersSubmenu">
                <a class="nav-link" href="{{ route('admin.users.index') }}">All Users</a>
                <a class="nav-link" href="{{ route('admin.users.active') }}">Active Users</a>
               
            </div>
        </li>

        <li class="nav-item">
            <a class="nav-link d-flex justify-content-between align-items-center"
                data-bs-toggle="collapse"
                href="#orderSubmenu"
                aria-expanded="false">
                 <span>
                   <i class="fa-solid fa-box-open me-2"></i> Orders
                 </span>
                 <i class="fa-solid fa-chevron-down dropdown-arrow"></i>
            </a>
            <div class="collapse ps-3" id="orderSubmenu">
                <a class="nav-link" href="{{ route('admin.orders.index') }}">All order</a>
               
               
            </div>
        </li>

        <li class="nav-item mt-3">
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button class="btn btn-danger w-100 btn-sm">
                    Logout
                </button>
            </form>
        </li>

    </ul>
</div>

<!-- Main Content -->
<div class="main-content">

    <!-- Header -->
    <div class="admin-header d-flex justify-content-between align-items-center">

        <!-- Mobile Toggle Button -->
        <button class="btn btn-outline-light d-lg-none"
                onclick="toggleSidebar()">
            <i class="fa fa-bars"></i>
        </button>

        <h5 class="mb-0">Online Auction - Admin</h5>

        <span>Welcome, {{ Auth::user()->name ?? 'Admin' }}</span>
    </div>

    <!-- Page Content -->
    <div class="p-4">
        @yield('content')
    </div>

</div>

<script>
    function toggleSidebar() {
        document.getElementById("sidebar").classList.toggle("active");
    }
</script>

</body>
</html>






