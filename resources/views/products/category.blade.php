@extends('layouts.app')

@section('title', $category->name . ' - ' . config('shop.name'))

@section('content')
<section class="eco-page-banner py-5">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white-50">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('products.index') }}" class="text-white-50">Products</a></li>
                <li class="breadcrumb-item active text-white">{{ $category->name }}</li>
            </ol>
        </nav>
        <h1 class="fw-bold text-white mb-2">{{ $category->name }}</h1>
        @if($category->description)
            <p class="text-white-50 mb-0">{{ $category->description }}</p>
        @endif
    </div>
</section>

<section class="py-5">
    <div class="container">
        <!-- Quick Category Pills -->
        <div class="d-flex flex-wrap gap-2 mb-4">
            <a href="{{ route('products.index') }}" class="btn btn-sm btn-outline-secondary">All Products</a>
            @foreach($categories as $cat)
                <a href="{{ route('products.category', $cat->slug) }}"
                   class="btn btn-sm {{ $cat->id === $category->id ? 'eco-btn-primary' : 'btn-outline-secondary' }}">
                    {{ $cat->name }} ({{ $cat->products_count }})
                </a>
            @endforeach
        </div>

        @if($products->isEmpty())
            <div class="bg-white p-5 rounded-4 border text-center">
                <h5 class="fw-bold">No products available in this category yet.</h5>
                <a href="{{ route('products.index') }}" class="btn eco-btn-primary mt-2">Browse All Products</a>
            </div>
        @else
            <div class="row g-3 g-md-4">
                @foreach($products as $product)
                    <div class="col-6 col-md-4 col-lg-3">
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
</section>
@endsection
