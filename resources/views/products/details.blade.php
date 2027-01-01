@extends('layouts.app')

@section('title', $product->name . ' (' . $product->formatted_packing . ') - ' . $company['name'])

@section('content')
@php
    $galleryImages = $product->images->isNotEmpty()
        ? $product->images
        : collect([(object)['image_url' => $product->thumbnail_url, 'alt_text' => $product->name]]);
@endphp

<section class="py-4">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-success text-decoration-none">Home</a></li>
                @if($product->category)
                    <li class="breadcrumb-item"><a href="{{ route('products.category', $product->category->slug) }}" class="text-success text-decoration-none">{{ $product->category->name }}</a></li>
                @endif
                <li class="breadcrumb-item active">{{ $product->name }}</li>
            </ol>
        </nav>

        <div class="bg-white p-3 p-md-4 rounded-4 border">
            <div class="row g-4 align-items-start">
                <!-- Left: Multi-Image Slider + Thumbnails -->
                <div class="col-lg-6">
                    <div id="ecoProductSlider" class="carousel slide eco-detail-slider mb-3" data-bs-ride="false">
                        <div class="carousel-inner rounded-4 overflow-hidden border">
                            @foreach($galleryImages as $idx => $img)
                                <div class="carousel-item {{ $idx === 0 ? 'active' : '' }}">
                                    <img src="{{ $img->image_url }}" class="d-block w-100 eco-detail-main-img" alt="{{ $img->alt_text ?? $product->name }}">
                                </div>
                            @endforeach
                        </div>

                        @if($galleryImages->count() > 1)
                            <button class="carousel-control-prev" type="button" data-bs-target="#ecoProductSlider" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon eco-slider-arrow"></span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#ecoProductSlider" data-bs-slide="next">
                                <span class="carousel-control-next-icon eco-slider-arrow"></span>
                            </button>
                        @endif
                    </div>

                    <!-- Clickable Thumbnail Strip -->
                    @if($galleryImages->count() > 1)
                        <div class="d-flex gap-2 flex-wrap justify-content-center justify-content-lg-start">
                            @foreach($galleryImages as $idx => $img)
                                <button type="button"
                                        class="eco-thumb-btn js-slider-thumb {{ $idx === 0 ? 'active' : '' }}"
                                        data-bs-target="#ecoProductSlider"
                                        data-bs-slide-to="{{ $idx }}">
                                    <img src="{{ $img->image_url }}" alt="{{ $img->alt_text ?? $product->name }}">
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Right: Product Info & Actions -->
                <div class="col-lg-6">
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                        @if($product->category)
                            <span class="badge bg-success-subtle text-success px-3 py-2">{{ $product->category->name }}</span>
                        @endif
                        <span class="badge bg-warning-subtle text-dark px-3 py-2">
                            <i class="bi bi-box-seam me-1"></i>Pack Size: <strong>{{ $product->formatted_packing }}</strong>
                        </span>
                    </div>

                    <h1 class="h2 fw-bold mb-2">{{ $product->name }}</h1>

                    @if($product->sku)
                        <div class="small text-muted mb-3">SKU: {{ $product->sku }} &bull; Unit: {{ strtoupper($product->weight_unit) }}</div>
                    @endif

                    <div class="d-flex align-items-baseline gap-3 mb-3">
                        <span class="display-6 fw-bold text-success">₹{{ number_format($product->sale_price, 2) }}</span>
                        @if($product->mrp_price > $product->sale_price)
                            <span class="fs-5 text-muted text-decoration-line-through">₹{{ number_format($product->mrp_price, 2) }}</span>
                            <span class="badge bg-danger">Save {{ $product->discount_percent }}%</span>
                        @endif
                    </div>

                    <p class="text-muted mb-4">{{ $product->short_description }}</p>

                    <!-- Packing, Manufacturing & FSSAI Specifications -->
                    <div class="eco-spec-box p-3 rounded-3 mb-4">
                        <div class="row g-2 small">
                            <div class="col-6"><strong>Net Weight / Volume:</strong> {{ $product->formatted_packing }}</div>
                            <div class="col-6"><strong>Unit Type:</strong> {{ strtoupper($product->weight_unit) }}</div>
                            <div class="col-6"><strong>Availability:</strong>
                                @if($product->stock_qty > 0)
                                    <span class="text-success fw-semibold">In Stock</span>
                                @else
                                    <span class="text-danger fw-semibold">Out of Stock</span>
                                @endif
                            </div>
                            <div class="col-6"><strong>Quality:</strong> 100% Organic &amp; Chemical Free</div>
                            <div class="col-6"><strong>Mfg. &amp; Mkt. By:</strong> {{ $company['manufactured_by'] }}</div>
                            <div class="col-6"><strong>FSSAI Lic. No.:</strong> {{ $company['fssai_no'] }}</div>
                        </div>
                    </div>

                    <!-- Add to Cart Form -->
                    @auth
                        <form action="{{ route('cart.add') }}" method="POST" class="mb-3">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <div class="row g-2 align-items-center">
                                <div class="col-auto">
                                    <div class="input-group eco-qty-group">
                                        <button type="button" class="btn btn-outline-secondary js-detail-qty-minus">-</button>
                                        <input type="number" name="quantity" value="1" min="1" max="50" class="form-control text-center js-detail-qty-input" readonly>
                                        <button type="button" class="btn btn-outline-secondary js-detail-qty-plus">+</button>
                                    </div>
                                </div>
                                <div class="col">
                                    <button type="submit" class="btn eco-btn-primary btn-lg w-100">
                                        <i class="bi bi-bag-plus me-2"></i>Add to Cart
                                    </button>
                                </div>
                            </div>
                        </form>
                    @else
                        <div class="alert alert-warning py-2 px-3 small mb-3">
                            <i class="bi bi-info-circle me-1"></i> Please <a href="{{ route('login') }}" class="fw-bold text-dark">Login</a> or <a href="{{ route('register') }}" class="fw-bold text-dark">Register</a> to add items to your cart.
                        </div>
                        <a href="{{ route('login') }}" class="btn eco-btn-primary btn-lg w-100 mb-3">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Login to Add to Cart
                        </a>
                    @endauth

                    <!-- Quick Single-Product WhatsApp Inquiry -->
                    @php
                        $singleWaText = "Hello " . $company['name'] . ", I am interested in:\n*" . $product->name . "* (" . $product->formatted_packing . ") - Rs. " . number_format($product->sale_price, 2);
                    @endphp
                    <a href="https://wa.me/{{ $company['whatsapp'] }}?text={{ urlencode($singleWaText) }}"
                       target="_blank"
                       class="btn btn-outline-success w-100 py-2">
                        <i class="bi bi-whatsapp me-2"></i>Quick Inquiry on WhatsApp
                    </a>

                    <hr class="my-4">

                    <h5 class="fw-bold mb-2">Product Description</h5>
                    <p class="text-muted mb-0" style="line-height: 1.7;">{{ $product->description }}</p>
                </div>
            </div>
        </div>

        <!-- Related Products -->
        @if($relatedProducts->isNotEmpty())
            <div class="mt-5">
                <h3 class="eco-section-title mb-4">Related Products</h3>
                <div class="row g-3 g-md-4">
                    @foreach($relatedProducts as $rel)
                        <div class="col-6 col-md-4 col-lg-3">
                            <div class="eco-product-card h-100 d-flex flex-column">
                                <div class="eco-product-img-wrap position-relative">
                                    <span class="eco-weight-badge">{{ $rel->formatted_packing }}</span>
                                    <a href="{{ route('products.details', $rel->slug) }}">
                                        <img src="{{ $rel->thumbnail_url }}" alt="{{ $rel->name }}" class="img-fluid eco-product-img">
                                    </a>
                                </div>
                                <div class="p-3 d-flex flex-column flex-grow-1">
                                    <h6 class="eco-product-title mb-2">
                                        <a href="{{ route('products.details', $rel->slug) }}" class="text-dark text-decoration-none">{{ $rel->name }}</a>
                                    </h6>
                                    <div class="mt-auto">
                                        <span class="eco-price-sale">₹{{ number_format($rel->sale_price, 0) }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
@endsection
