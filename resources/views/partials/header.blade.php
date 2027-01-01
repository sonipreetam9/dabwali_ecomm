@php
    $navCategories = \App\Models\Category::where('status', 1)->get();
    $navCartCount = auth()->check() ? \App\Models\Cart::where('user_id', auth()->id())->sum('quantity') : 0;
@endphp

<!-- Top Announcement Bar -->
<div class="eco-topbar py-2">
    <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div class="eco-topbar-text">
            <i class="bi bi-patch-check-fill text-warning me-1"></i>
            {{ $company['tagline'] }} &bull; FSSAI Lic. No.: <strong>{{ $company['fssai_no'] }}</strong>
        </div>
        <div class="d-flex align-items-center gap-3 eco-topbar-links">
            <a href="tel:+91{{ $company['mobile'] }}">
                <i class="bi bi-telephone-fill me-1"></i>{{ $company['mobile_display'] }}
            </a>
            <a href="https://wa.me/{{ $company['whatsapp'] }}?text={{ urlencode('Hello ' . $company['name'] . ', I want to place an order.') }}" target="_blank" class="text-warning fw-semibold">
                <i class="bi bi-whatsapp me-1"></i>WhatsApp Order
            </a>
        </div>
    </div>
</div>

<!-- Main Navbar -->
<header class="eco-header sticky-top">
    <nav class="navbar navbar-expand-lg bg-white py-2">
        <div class="container">
            <!-- Brand Logo -->
            <a class="navbar-brand eco-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
                <img src="{{ asset($company['logo']) }}" alt="{{ $company['name'] }}" style="height: 48px; width: auto; object-fit: contain;">
                <div>
                    <span class="eco-brand-title d-block">{{ $company['name'] }}</span>
                    <small class="eco-brand-sub d-none d-sm-block">{{ $company['tagline'] }}</small>
                </div>
            </a>

            <!-- Mobile Right Actions -->
            <div class="d-flex align-items-center gap-2 d-lg-none">
                <a href="{{ auth()->check() ? route('cart.index') : route('login') }}" class="btn eco-cart-icon-btn position-relative">
                    <i class="bi bi-bag-fill"></i>
                    <span class="badge rounded-pill eco-cart-badge js-cart-count">{{ $navCartCount }}</span>
                </a>
                <button class="navbar-toggler eco-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#ecoMobileNav" aria-controls="ecoMobileNav">
                    <i class="bi bi-list fs-4"></i>
                </button>
            </div>

            <!-- Desktop Search Bar -->
            <div class="eco-search-wrapper mx-lg-4 d-none d-lg-block position-relative flex-grow-1">
                <form action="{{ route('products.search') }}" method="GET" class="eco-search-form">
                    <input type="text"
                           name="q"
                           value="{{ request('q') }}"
                           class="form-control eco-search-input js-live-search"
                           data-suggest-url="{{ route('products.suggestions') }}"
                           placeholder="Search Atta, Bajra, Desi Ghee, Mustard Oil, 5 kg..."
                           autocomplete="off">
                    <button type="submit" class="btn eco-search-btn" aria-label="Search">
                        <i class="bi bi-search"></i>
                    </button>
                </form>
                <div class="eco-search-dropdown js-search-dropdown d-none"></div>
            </div>

            <!-- Desktop Navigation -->
            <div class="collapse navbar-collapse flex-grow-0" id="ecoDesktopNav">
                <ul class="navbar-nav align-items-lg-center gap-lg-1 me-lg-3">
                    <li class="nav-item">
                        <a class="nav-link eco-nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link eco-nav-link dropdown-toggle {{ request()->routeIs('products.category') ? 'active' : '' }}" href="#" role="button" data-bs-toggle="dropdown">
                            Categories
                        </a>
                        <ul class="dropdown-menu eco-dropdown shadow-sm border-0">
                            @foreach($navCategories as $cat)
                                <li>
                                    <a class="dropdown-item" href="{{ route('products.category', $cat->slug) }}">
                                        {{ $cat->name }}
                                    </a>
                                </li>
                            @endforeach
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item fw-semibold text-success" href="{{ route('products.index') }}">View All Products</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link eco-nav-link {{ request()->routeIs('products.index') ? 'active' : '' }}" href="{{ route('products.index') }}">Products</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link eco-nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link eco-nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Contact</a>
                    </li>
                </ul>

                <div class="d-flex align-items-center gap-2">
                    @auth
                        <div class="dropdown">
                            <button class="btn eco-user-btn dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle me-1"></i>{{ \Illuminate\Support\Str::limit(auth()->user()->name, 12) }}
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                                <li><a class="dropdown-item" href="{{ route('cart.index') }}"><i class="bi bi-bag me-2"></i>My Cart</a></li>
                                @if(auth()->user()->is_admin)
                                    <li><a class="dropdown-item text-success fw-semibold" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>Admin Panel</a></li>
                                @endif
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="bi bi-box-arrow-right me-2"></i>Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="btn eco-btn-outline btn-sm">Login</a>
                        <a href="{{ route('register') }}" class="btn eco-btn-primary btn-sm">Sign Up</a>
                    @endauth

                    <a href="{{ auth()->check() ? route('cart.index') : route('login') }}" class="btn eco-cart-icon-btn position-relative">
                        <i class="bi bi-bag-fill"></i>
                        <span class="badge rounded-pill eco-cart-badge js-cart-count">{{ $navCartCount }}</span>
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Mobile Search Bar -->
    <div class="container pb-2 d-lg-none">
        <form action="{{ route('products.search') }}" method="GET" class="eco-search-form">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control eco-search-input" placeholder="Search Atta, Ghee, Oil, Bajra...">
            <button type="submit" class="btn eco-search-btn"><i class="bi bi-search"></i></button>
        </form>
    </div>
</header>

<!-- Mobile Offcanvas Drawer Menu -->
<div class="offcanvas offcanvas-start eco-offcanvas" tabindex="-1" id="ecoMobileNav" aria-labelledby="ecoMobileNavLabel">
    <div class="offcanvas-header border-bottom">
        <div class="d-flex align-items-center gap-2" id="ecoMobileNavLabel">
            <img src="{{ asset($company['logo']) }}" alt="{{ $company['name'] }}" style="height: 36px; width: auto;">
            <span class="fw-bold text-success">{{ $company['name'] }}</span>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column justify-content-between">
        <div>
            <ul class="nav flex-column gap-1 mb-4">
                <li class="nav-item"><a class="nav-link eco-mobile-link" href="{{ route('home') }}"><i class="bi bi-house me-2"></i>Home</a></li>
                <li class="nav-item"><a class="nav-link eco-mobile-link" href="{{ route('products.index') }}"><i class="bi bi-grid me-2"></i>All Products</a></li>
                <li class="nav-item"><a class="nav-link eco-mobile-link" href="{{ route('about') }}"><i class="bi bi-info-circle me-2"></i>About Us</a></li>
                <li class="nav-item"><a class="nav-link eco-mobile-link" href="{{ route('contact') }}"><i class="bi bi-envelope me-2"></i>Contact Us</a></li>
                <li class="nav-item"><a class="nav-link eco-mobile-link" href="{{ auth()->check() ? route('cart.index') : route('login') }}"><i class="bi bi-bag me-2"></i>My Cart ({{ $navCartCount }})</a></li>
            </ul>

            <h6 class="text-uppercase text-muted small fw-bold px-2 mb-2">Shop By Category</h6>
            <ul class="nav flex-column gap-1 mb-4">
                @foreach($navCategories as $cat)
                    <li class="nav-item">
                        <a class="nav-link eco-mobile-link py-1" href="{{ route('products.category', $cat->slug) }}">
                            <i class="bi bi-chevron-right small me-1 text-success"></i>{{ $cat->name }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="border-top pt-3">
            @auth
                <div class="mb-2 small text-muted">Logged in as <strong>{{ auth()->user()->name }}</strong></div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger w-100">
                        <i class="bi bi-box-arrow-right me-1"></i>Logout
                    </button>
                </form>
            @else
                <div class="d-grid gap-2">
                    <a href="{{ route('login') }}" class="btn eco-btn-outline">Login</a>
                    <a href="{{ route('register') }}" class="btn eco-btn-primary">Create Account</a>
                </div>
            @endauth
        </div>
    </div>
</div>
