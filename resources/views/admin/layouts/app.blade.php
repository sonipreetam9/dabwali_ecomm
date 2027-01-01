<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel') - {{ $company['name'] }}</title>
    <link rel="icon" type="image/png" href="{{ asset($company['logo']) }}">

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3.3 & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <!-- Custom Admin CSS -->
    <link rel="stylesheet" href="{{ asset('assets/admin/css/admin.css') }}">
    @stack('styles')
</head>
<body class="adm-body">

<div class="adm-wrapper">
    <!-- Mobile Backdrop -->
    <div class="adm-sidebar-backdrop" id="admSidebarBackdrop"></div>

    <!-- Left Sidebar -->
    <aside class="adm-sidebar" id="admSidebar">
        <div class="adm-sidebar-brand">
            <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center gap-2 text-decoration-none">
                <img src="{{ asset($company['logo']) }}" alt="{{ $company['name'] }}" class="bg-white rounded-3 p-1" style="height: 38px; width: 38px; object-fit: contain;">
                <div>
                    <div class="adm-brand-name">{{ $company['short_name'] }}</div>
                    <div class="adm-brand-tag">Admin Control</div>
                </div>
            </a>
            <button type="button" class="btn btn-sm text-white-50 d-lg-none" id="admCloseSidebar">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <div class="adm-sidebar-nav">
            <div class="adm-nav-label">Overview</div>
            <a href="{{ route('admin.dashboard') }}" class="adm-nav-item {{ request()->routeIs('admin.dashboard*') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i><span>Dashboard</span>
            </a>

            <div class="adm-nav-label">Catalog &amp; Storefront</div>
            <a href="{{ route('admin.banners.index') }}" class="adm-nav-item {{ request()->routeIs('admin.banners.*') ? 'active' : '' }}">
                <i class="bi bi-images"></i><span>Home Banners</span>
            </a>
            <a href="{{ route('admin.categories.index') }}" class="adm-nav-item {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                <i class="bi bi-tags"></i><span>Categories</span>
            </a>
            <a href="{{ route('admin.products.index') }}" class="adm-nav-item {{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
                <i class="bi bi-box-seam"></i><span>Products &amp; Packs</span>
            </a>
            <a href="{{ route('admin.products.create') }}" class="adm-nav-item {{ request()->routeIs('admin.products.create') ? 'active' : '' }}">
                <i class="bi bi-plus-circle"></i><span>Add New Product</span>
            </a>

            <div class="adm-nav-label">Customers &amp; Leads</div>
            <a href="{{ route('admin.carts.index') }}" class="adm-nav-item {{ request()->routeIs('admin.carts.*') ? 'active' : '' }}">
                <i class="bi bi-bag-check"></i><span>Active Carts</span>
            </a>
            <a href="{{ route('admin.users.index') }}" class="adm-nav-item {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i><span>Customers</span>
            </a>
            <a href="{{ route('admin.inquiries.index') }}" class="adm-nav-item {{ request()->routeIs('admin.inquiries.*') ? 'active' : '' }}">
                <i class="bi bi-chat-left-dots"></i><span>Contact Inquiries</span>
            </a>
        </div>

        <div class="adm-sidebar-footer">
            <a href="{{ route('home') }}" target="_blank" class="btn btn-sm adm-store-btn w-100 mb-2">
                <i class="bi bi-box-arrow-up-right me-1"></i> Visit Live Store
            </a>
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-sm adm-logout-btn w-100">
                    <i class="bi bi-box-arrow-right me-1"></i> Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Right Panel -->
    <div class="adm-main">
        <!-- Top Header -->
        <header class="adm-topbar">
            <div class="d-flex align-items-center gap-3">
                <button type="button" class="btn adm-menu-btn d-lg-none" id="admOpenSidebar">
                    <i class="bi bi-list fs-4"></i>
                </button>
                <div>
                    <h5 class="adm-page-title mb-0">@yield('page_title', 'Dashboard')</h5>
                </div>
            </div>

            <div class="d-flex align-items-center gap-3">
                <a href="{{ route('admin.products.create') }}" class="btn adm-btn-primary btn-sm d-none d-sm-inline-flex align-items-center gap-1">
                    <i class="bi bi-plus-lg"></i> Add Product
                </a>

                <div class="dropdown">
                    <button class="btn adm-profile-pill dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <span class="adm-avatar">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}</span>
                        <span class="d-none d-md-inline fw-semibold">{{ auth()->user()->name ?? 'Admin' }}</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2">
                        <li><a class="dropdown-item" href="{{ route('home') }}" target="_blank"><i class="bi bi-shop me-2"></i>View Storefront</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="{{ route('admin.logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="bi bi-box-arrow-right me-2"></i>Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <!-- Flash Alerts & Content -->
        <div class="adm-content">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show adm-alert" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show adm-alert" role="alert">
                    <i class="bi bi-exclamation-octagon-fill me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger adm-alert">
                    <div class="fw-bold mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i> Please fix the following errors:</div>
                    <ul class="mb-0 ps-3 small">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </div>
    </div>
</div>

<!-- Bootstrap JS & Custom Admin JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('assets/admin/js/admin.js') }}"></script>
@stack('scripts')
</body>
</html>
