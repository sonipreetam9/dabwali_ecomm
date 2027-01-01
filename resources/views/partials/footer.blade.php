@php
    $footerCategories = \App\Models\Category::where('status', 1)->take(5)->get();
@endphp

<footer class="eco-footer mt-5 pt-5 pb-4">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <img src="{{ asset($company['logo']) }}" alt="{{ $company['name'] }}" class="bg-white rounded-3 p-1" style="height: 48px; width: auto;">
                    <div>
                        <h5 class="fw-bold text-white mb-0">{{ $company['name'] }}</h5>
                        <small class="text-warning">{{ $company['tagline'] }}</small>
                    </div>
                </div>
                <p class="eco-footer-text mb-3">
                    {{ $company['intro_line'] }} 100% Chemical Free, No Preservatives — {{ $company['slogan'] }}.
                </p>
                <div class="d-inline-block bg-white bg-opacity-10 rounded-3 px-3 py-2 small text-white mb-3">
                    <i class="bi bi-patch-check-fill text-warning me-1"></i>
                    <strong>FSSAI Lic. No.:</strong> {{ $company['fssai_no'] }}
                </div>
                <div class="d-flex gap-2">
                    <a href="https://wa.me/{{ $company['whatsapp'] }}" target="_blank" class="eco-social-btn" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>
                    <a href="tel:+91{{ $company['mobile'] }}" class="eco-social-btn" aria-label="Call"><i class="bi bi-telephone-fill"></i></a>
                    <a href="{{ $company['office_map_link'] }}" target="_blank" class="eco-social-btn" aria-label="Location"><i class="bi bi-geo-alt-fill"></i></a>
                </div>
            </div>

            <div class="col-lg-2 col-md-6 col-6">
                <h6 class="fw-bold text-white mb-3">Quick Links</h6>
                <ul class="list-unstyled eco-footer-links">
                    <li><a href="{{ route('home') }}">Home</a></li>
                    <li><a href="{{ route('products.index') }}">Shop Products</a></li>
                    <li><a href="{{ route('about') }}">About Us</a></li>
                    <li><a href="{{ route('contact') }}">Contact Us</a></li>
                    <li><a href="{{ auth()->check() ? route('cart.index') : route('login') }}">My Cart</a></li>
                </ul>
            </div>

            <div class="col-lg-2 col-md-6 col-6">
                <h6 class="fw-bold text-white mb-3">Categories</h6>
                <ul class="list-unstyled eco-footer-links">
                    @foreach($footerCategories as $fCat)
                        <li><a href="{{ route('products.category', $fCat->slug) }}">{{ $fCat->name }}</a></li>
                    @endforeach
                </ul>
            </div>

            <div class="col-lg-4 col-md-6">
                <h6 class="fw-bold text-white mb-3">Office &amp; Manufacturing Details</h6>
                <ul class="list-unstyled eco-footer-contact">
                    <li><i class="bi bi-building text-warning me-2"></i><strong>Office:</strong> {{ $company['office_address'] }}</li>
                    <li><i class="bi bi-shop text-warning me-2"></i><strong>Branch:</strong> {{ $company['branch_address'] }}</li>
                    <li><i class="bi bi-telephone-fill text-warning me-2"></i><strong>Mobile:</strong> <a href="tel:+91{{ $company['mobile'] }}" class="text-white text-decoration-none">{{ $company['mobile_display'] }}</a></li>
                    <li><i class="bi bi-gear-fill text-warning me-2"></i><strong>Manufacturing By:</strong> {{ $company['manufactured_by'] }}</li>
                    <li><i class="bi bi-megaphone-fill text-warning me-2"></i><strong>Marketing By:</strong> {{ $company['marketed_by'] }}</li>
                </ul>
            </div>
        </div>

        <hr class="border-secondary my-4">

        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 small eco-footer-text">
            <div>&copy; {{ date('Y') }} {{ $company['name'] }} ({{ $company['short_name'] }}). All rights reserved.</div>
            <div>FSSAI Lic. No.: {{ $company['fssai_no'] }} &bull; {{ $company['slogan'] }}</div>
        </div>
    </div>
</footer>

<!-- Floating WhatsApp Quick Chat Button -->
<a href="https://wa.me/{{ $company['whatsapp'] }}?text={{ urlencode('Hello ' . $company['name'] . ', I want to know more about your products.') }}"
   target="_blank"
   class="eco-whatsapp-float"
   title="Chat on WhatsApp">
    <i class="bi bi-whatsapp"></i>
</a>
