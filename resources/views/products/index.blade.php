@extends('layouts.app')

@section('title', 'All Products - ' . config('shop.name'))

@section('content')
<section class="eco-page-banner py-4">
    <div class="container">
        <h1 class="fw-bold text-white mb-1">
            @if(request('q'))
                Search Results for "{{ request('q') }}"
            @else
                Our Organic &amp; Desi Products
            @endif
        </h1>
        <p class="text-white-50 mb-0">Filter by category, packing unit (g, kg, ltr), or price.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <!-- Filter Sidebar -->
            <div class="col-lg-3">
                <div class="bg-white p-4 rounded-4 border sticky-lg-top" style="top: 90px;">
                    <form action="{{ route('products.index') }}" method="GET">
                        <h6 class="fw-bold mb-3">Search Products</h6>
                        <div class="input-group mb-4">
                            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Atta, Ghee, Oil...">
                            <button class="btn eco-btn-primary" type="submit"><i class="bi bi-search"></i></button>
                        </div>

                        <h6 class="fw-bold mb-2">Categories</h6>
                        <div class="list-group list-group-flush mb-4">
                            <a href="{{ route('products.index', request()->except('category', 'page')) }}"
                               class="list-group-item list-group-item-action px-0 border-0 {{ !request('category') ? 'fw-bold text-success' : '' }}">
                                All Categories
                            </a>
                            @foreach($categories as $cat)
                                <a href="{{ route('products.index', array_merge(request()->except('page'), ['category' => $cat->slug])) }}"
                                   class="list-group-item list-group-item-action px-0 border-0 d-flex justify-content-between align-items-center {{ request('category') === $cat->slug ? 'fw-bold text-success' : '' }}">
                                    <span>{{ $cat->name }}</span>
                                    <span class="badge bg-light text-dark">{{ $cat->products_count }}</span>
                                </a>
                            @endforeach
                        </div>

                        <h6 class="fw-bold mb-2">Packing Unit</h6>
                        <div class="d-flex flex-wrap gap-2 mb-4">
                            @foreach(['kg' => 'KG', 'g' => 'Gram (g)', 'ltr' => 'Litre (ltr)', 'ml' => 'ML'] as $uKey => $uLabel)
                                <a href="{{ route('products.index', array_merge(request()->except('page'), ['unit' => request('unit') === $uKey ? null : $uKey])) }}"
                                   class="btn btn-sm {{ request('unit') === $uKey ? 'eco-btn-primary' : 'btn-outline-secondary' }}">
                                    {{ $uLabel }}
                                </a>
                            @endforeach
                        </div>

                        @if(request()->anyFilled(['q', 'category', 'unit', 'sort']))
                            <a href="{{ route('products.index') }}" class="btn btn-sm btn-outline-danger w-100">Reset Filters</a>
                        @endif
                    </form>
                </div>
            </div>

            <!-- Products Grid -->
            <div class="col-lg-9">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4 bg-white p-3 rounded-3 border">
                    <div class="small text-muted">
                        Showing <strong>{{ $products->count() }}</strong> of <strong>{{ $products->total() }}</strong> products
                    </div>
                    <form action="{{ route('products.index') }}" method="GET" class="d-flex align-items-center gap-2">
                        @foreach(request()->except('sort', 'page') as $key => $val)
                            <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                        @endforeach
                        <label class="small text-muted mb-0">Sort:</label>
                        <select name="sort" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="">Newest First</option>
                            <option value="price_low" {{ request('sort') === 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                            <option value="price_high" {{ request('sort') === 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                        </select>
                    </form>
                </div>

                @if($products->isEmpty())
                    <div class="bg-white p-5 rounded-4 border text-center">
                        <i class="bi bi-search display-4 text-muted mb-3 d-block"></i>
                        <h5 class="fw-bold">No products found</h5>
                        <p class="text-muted">Try searching with another keyword or clear your filters.</p>
                        <a href="{{ route('products.index') }}" class="btn eco-btn-primary">View All Products</a>
                    </div>
                @else
                    <div class="row g-3 g-md-4">
                        @foreach($products as $product)
                            <div class="col-6 col-md-4">
                                <div class="eco-product-card h-100 d-flex flex-column">
                                    <div class="eco-product-img-wrap position-relative">
                                        @if($product->discount_percent > 0)
                                            <span class="eco-discount-badge">{{ $product->discount_percent }}% OFF</span>
                                        @endif
                                        <span class="eco-weight-badge">{{ $product->formatted_packing }}</span>
                                        <a href="{{ route('products.details', $product->slug) }}">
                                            <img src="{{ $product->thumbnail_url }}" alt="{{ $product->name }}" class="img-fluid eco-product-img">
                                        </a>
                                    </div>
                                    <div class="p-3 d-flex flex-column flex-grow-1">
                                        <small class="text-success fw-semibold mb-1">{{ $product->category->name ?? '' }}</small>
                                        <h6 class="eco-product-title mb-2">
                                            <a href="{{ route('products.details', $product->slug) }}" class="text-dark text-decoration-none">
                                                {{ $product->name }}
                                            </a>
                                        </h6>
                                        <div class="mt-auto">
                                            <div class="d-flex align-items-baseline gap-2 mb-3">
                                                <span class="eco-price-sale">₹{{ number_format($product->sale_price, 0) }}</span>
                                                @if($product->mrp_price > $product->sale_price)
                                                    <span class="eco-price-mrp">₹{{ number_format($product->mrp_price, 0) }}</span>
                                                @endif
                                            </div>
                                            @auth
                                                <form action="{{ route('cart.add') }}" method="POST" class="js-add-to-cart-form">
                                                    @csrf
                                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                                    <input type="hidden" name="quantity" value="1">
                                                    <button type="submit" class="btn eco-btn-primary w-100 btn-sm">
                                                        <i class="bi bi-bag-plus me-1"></i>Add to Cart
                                                    </button>
                                                </form>
                                            @else
                                                <a href="{{ route('login') }}" class="btn eco-btn-outline w-100 btn-sm">
                                                    <i class="bi bi-lock me-1"></i>Login to Add
                                                </a>
                                            @endauth
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-4 d-flex justify-content-center">
                        {{ $products->links('pagination::bootstrap-5') }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
