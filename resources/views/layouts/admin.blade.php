<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin — @yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background: #f0f2f5; font-family: 'Segoe UI', sans-serif; }
        .sidebar { background: #1a1a2e; min-height: 100vh; width: 250px; position: fixed; top: 0; left: 0; z-index: 100; }
        .sidebar-brand { padding: 20px; border-bottom: 1px solid #2d2d44; }
        .sidebar-brand h4 { color: #e94560; margin: 0; font-weight: 700; }
        .sidebar-brand small { color: #888; font-size: 12px; }
        .sidebar .nav-link { color: #aaa; padding: 12px 20px; font-size: 14px; border-radius: 8px; margin: 2px 10px; transition: 0.3s; }
        .sidebar .nav-link:hover { background: #2d2d44; color: white; }
        .sidebar .nav-link.active { background: #e94560; color: white; }
        .sidebar .nav-link i { margin-right: 10px; }
        .sidebar-section { color: #555; font-size: 11px; padding: 15px 20px 5px; text-transform: uppercase; }
        .main-content { margin-left: 250px; min-height: 100vh; }
        .top-navbar { background: white; padding: 15px 25px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); display: flex; align-items: center; justify-content: space-between; }
        .top-navbar h5 { margin: 0; font-weight: 600; color: #1a1a2e; }
        .stat-card { border-radius: 15px; padding: 25px; color: white; border: none; }
        .stat-card h2 { font-size: 36px; font-weight: 700; margin: 0; }
        .content-card { background: white; border-radius: 15px; box-shadow: 0 2px 15px rgba(0,0,0,0.05); border: none; }
        .content-card .card-header { background: white; border-bottom: 1px solid #f0f0f0; padding: 20px 25px; border-radius: 15px 15px 0 0; }
        .table th { background: #f8f9fa; font-weight: 600; font-size: 13px; color: #555; border: none; padding: 12px 15px; }
        .table td { padding: 12px 15px; vertical-align: middle; border-color: #f0f0f0; }
        .btn-primary { background: #e94560; border-color: #e94560; }
        .btn-primary:hover { background: #c73652; border-color: #c73652; }
        .page-header { padding: 25px; }
        .alert { border-radius: 10px; border: none; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-brand">
        <h4><i class="bi bi-bag-heart-fill"></i> MyShop</h4>
        <small>Admin Panel</small>
    </div>

    <div class="sidebar-section">Main</div>
    <ul class="nav flex-column">
        <li>
            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
               href="{{ route('admin.dashboard') }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
        </li>
    </ul>

    <div class="sidebar-section">Products</div>
    <ul class="nav flex-column">
        <li>
            <a class="nav-link {{ request()->routeIs('admin.products.index') ? 'active' : '' }}"
               href="{{ route('admin.products.index') }}">
                <i class="bi bi-box-seam"></i> All Products
            </a>
        </li>
        <li>
            <a class="nav-link {{ request()->routeIs('admin.products.create') ? 'active' : '' }}"
               href="{{ route('admin.products.create') }}">
                <i class="bi bi-plus-circle"></i> Add Product
            </a>
        </li>
        <li>
            <a class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}"
               href="{{ route('admin.categories.index') }}">
                <i class="bi bi-grid"></i> Categories
            </a>
        </li>
    </ul>

    <div class="sidebar-section">Orders</div>
    <ul class="nav flex-column">
        <li>
            <a class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}"
               href="{{ route('admin.orders.index') }}">
                <i class="bi bi-receipt"></i> All Orders
            </a>
        </li>
    </ul>

    <div class="sidebar-section">Other</div>
    <ul class="nav flex-column">
        <li>
            <a class="nav-link" href="{{ route('home') }}" target="_blank">
                <i class="bi bi-shop"></i> Website Dekho
            </a>
        </li>
        <li>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="nav-link text-start w-100 border-0 bg-transparent" style="color:#e94560;">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </button>
            </form>
        </li>
    </ul>
</div>

<div class="main-content">
    <div class="top-navbar">
        <h5>@yield('title', 'Dashboard')</h5>
        <span class="text-muted small">
            <i class="bi bi-person-circle"></i> {{ auth()->user()->name }}
        </span>
    </div>

    <div class="px-4 pt-3">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-exclamation-circle-fill me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    </div>

    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>