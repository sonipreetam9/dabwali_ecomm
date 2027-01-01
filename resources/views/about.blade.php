@extends('layouts.app')

@section('title', 'About Us - ' . $company['name'])

@section('content')
<!-- Page Banner -->
<section class="eco-page-banner py-5">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white-50 text-decoration-none">Home</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">About Us</li>
            </ol>
        </nav>
        <h1 class="fw-bold text-white mb-2">About {{ $company['name'] }}</h1>
        <p class="text-white-50 mb-0">{{ $company['tagline'] }} &bull; {{ $company['slogan'] }}</p>
    </div>
</section>

<!-- Brand Story Section -->
<section class="py-5">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-5 text-center">
                <div class="bg-white p-4 p-md-5 rounded-4 border shadow-sm">
                    <img src="{{ asset($company['logo']) }}" alt="{{ $company['name'] }}" class="img-fluid mb-3" style="max-height: 230px; object-fit: contain;">
                    <div class="mb-2">
                        <span class="badge bg-success-subtle text-success px-3 py-2">100% Organic &amp; Traditional</span>
                    </div>
                    <p class="small text-muted mb-0">
                        <strong>FSSAI Lic. No.:</strong> {{ $company['fssai_no'] }}
                    </p>
                </div>
            </div>

            <div class="col-lg-7">
                <span class="eco-section-kicker">Who We Are</span>
                <h2 class="eco-section-title mb-3">Pure Organic &amp; Ayurvedic Staples Directly From Farm to Kitchen</h2>

                <p class="text-muted">
                    Welcome to <strong>{{ $company['name'] }}</strong>, your trusted source for 100% pure, organic, and Ayurvedic daily food essentials. Operating from Haryana and Punjab, we follow traditional processing methods to deliver honest, chemical-free nutrition to every family.
                </p>

                <p class="text-muted">
                    From freshly stone-ground <strong>Chakki Atta</strong> and nutritious <strong>Desi Bajra Flour</strong> to hand-churned <strong>Pure Desi Ghee</strong>, wood-pressed <strong>Kachi Ghani Oils</strong>, and authentic <strong>Ayurvedic &amp; kitchen products</strong>, every batch is carefully packed with zero preservatives and zero artificial colours.
                </p>

                <p class="text-muted mb-4">
                    Manufactured and marketed by <strong>{{ $company['manufactured_by'] }}</strong>, our products are available in convenient family pack sizes—from 500 g and 1 kg to 2 kg, 5 kg, and 1 ltr packs—with quick and direct WhatsApp ordering.
                </p>

                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('products.index') }}" class="btn eco-btn-primary px-4">
                        Explore Products <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                    <a href="{{ route('contact') }}" class="btn eco-btn-outline px-4">
                        Contact Us
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 4 Core Purity Promises -->
<section class="py-5 bg-white border-top border-bottom">
    <div class="container">
        <div class="text-center mb-5">
            <span class="eco-section-kicker">Our Purity Standards</span>
            <h2 class="eco-section-title mb-2">Why Families Trust {{ $company['name'] }}</h2>
            <p class="text-muted mb-0">{{ $company['intro_line'] }}</p>
        </div>

        <div class="row g-4">
            <div class="col-sm-6 col-lg-3">
                <div class="p-4 rounded-4 border h-100 text-center bg-light">
                    <div class="eco-contact-icon mx-auto mb-3"><i class="bi bi-shield-check"></i></div>
                    <h5 class="fw-bold mb-2">Chemical Free</h5>
                    <p class="small text-muted mb-0">
                        Zero bleaching agents, zero chemical refining, and zero synthetic additives in our flours, ghee, and oils.
                    </p>
                </div>
            </div>

            <div class="col-sm-6 col-lg-3">
                <div class="p-4 rounded-4 border h-100 text-center bg-light">
                    <div class="eco-contact-icon mx-auto mb-3"><i class="bi bi-flower1"></i></div>
                    <h5 class="fw-bold mb-2">No Preservatives</h5>
                    <p class="small text-muted mb-0">
                        Prepared in fresh small batches so natural taste, aroma, and essential nutrients stay intact.
                    </p>
                </div>
            </div>

            <div class="col-sm-6 col-lg-3">
                <div class="p-4 rounded-4 border h-100 text-center bg-light">
                    <div class="eco-contact-icon mx-auto mb-3"><i class="bi bi-award"></i></div>
                    <h5 class="fw-bold mb-2">Ayurvedic Care</h5>
                    <p class="small text-muted mb-0">
                        Inspired by traditional Indian Vedic &amp; Ayurvedic food practices that support everyday wellness.
                    </p>
                </div>
            </div>

            <div class="col-sm-6 col-lg-3">
                <div class="p-4 rounded-4 border h-100 text-center bg-light">
                    <div class="eco-contact-icon mx-auto mb-3"><i class="bi bi-heart-pulse"></i></div>
                    <h5 class="fw-bold mb-2">Healthy Life</h5>
                    <p class="small text-muted mb-0">
                        FSSAI-licensed quality standards built to keep your family's daily meals pure and nourishing.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Mission & Company Certification Details -->
<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-6">
                <div class="bg-white p-4 rounded-4 border h-100">
                    <h4 class="fw-bold mb-3">Our Mission &amp; Promise</h4>
                    <p class="text-muted">
                        Our goal is simple: <strong>{{ $company['slogan'] }}</strong>. We want every household to have easy access to pure, unadulterated staples at fair prices—without worrying about hidden chemicals or poor quality.
                    </p>
                    <p class="text-muted mb-4">
                        Browse products online, add your required pack sizes to cart, and confirm your order directly with our team on WhatsApp for fast delivery.
                    </p>
                    <a href="https://wa.me/{{ $company['whatsapp'] }}?text={{ urlencode('Hello ' . $company['name'] . ', I want to know more about your products.') }}"
                       target="_blank"
                       class="btn btn-success px-4">
                        <i class="bi bi-whatsapp me-2"></i>Chat on WhatsApp
                    </a>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="bg-white p-4 rounded-4 border h-100">
                    <h4 class="fw-bold mb-3">Company &amp; FSSAI Details</h4>
                    <ul class="list-unstyled mb-0">
                        <li class="py-2 border-bottom"><strong>Brand Name:</strong> {{ $company['name'] }}</li>
                        <li class="py-2 border-bottom"><strong>Manufacturing By:</strong> {{ $company['manufactured_by'] }}</li>
                        <li class="py-2 border-bottom"><strong>Marketing By:</strong> {{ $company['marketed_by'] }}</li>
                        <li class="py-2 border-bottom">
                            <strong>FSSAI License No.:</strong>
                            <span class="badge bg-success ms-1">{{ $company['fssai_no'] }}</span>
                        </li>
                        <li class="py-2 border-bottom"><strong>Head Office:</strong> {{ $company['office_address'] }}</li>
                        <li class="py-2 border-bottom"><strong>Branch Office:</strong> {{ $company['branch_address'] }}</li>
                        <li class="pt-2">
                            <strong>Mobile / WhatsApp:</strong>
                            <a href="tel:+91{{ $company['mobile'] }}" class="text-success fw-bold text-decoration-none">
                                {{ $company['mobile_display'] }}
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
