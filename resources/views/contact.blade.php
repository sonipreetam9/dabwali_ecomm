@extends('layouts.app')

@section('title', 'Contact Us - ' . $company['name'])

@section('content')
<!-- Page Banner -->
<section class="eco-page-banner py-5">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white-50 text-decoration-none">Home</a></li>
                <li class="breadcrumb-item active text-white" aria-current="page">Contact Us</li>
            </ol>
        </nav>
        <h1 class="fw-bold text-white mb-2">Contact {{ $company['name'] }}</h1>
        <p class="text-white-50 mb-0">{{ $company['intro_line'] }} Reach out for orders, bulk packs, or product inquiries.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <!-- Left: Contact Details -->
            <div class="col-lg-5">
                <div class="bg-white p-4 rounded-4 border h-100">
                    <h4 class="fw-bold mb-4">Get In Touch</h4>

                    <div class="d-flex gap-3 mb-3">
                        <div class="eco-contact-icon"><i class="bi bi-building"></i></div>
                        <div>
                            <h6 class="fw-bold mb-1">Head Office</h6>
                            <p class="text-muted mb-1">{{ $company['office_address'] }}</p>
                            <a href="{{ $company['office_map_link'] }}" target="_blank" class="small fw-semibold text-success text-decoration-none">
                                <i class="bi bi-geo-alt me-1"></i>Open Office on Google Maps
                            </a>
                        </div>
                    </div>

                    <div class="d-flex gap-3 mb-3">
                        <div class="eco-contact-icon"><i class="bi bi-shop"></i></div>
                        <div>
                            <h6 class="fw-bold mb-1">Branch Office</h6>
                            <p class="text-muted mb-1">{{ $company['branch_address'] }}</p>
                            <a href="{{ $company['branch_map_link'] }}" target="_blank" class="small fw-semibold text-success text-decoration-none">
                                <i class="bi bi-geo-alt me-1"></i>Open Branch on Google Maps
                            </a>
                        </div>
                    </div>

                    <div class="d-flex gap-3 mb-3">
                        <div class="eco-contact-icon"><i class="bi bi-telephone-fill"></i></div>
                        <div>
                            <h6 class="fw-bold mb-1">Mobile / WhatsApp</h6>
                            <p class="mb-0">
                                <a href="tel:+91{{ $company['mobile'] }}" class="text-dark fw-semibold text-decoration-none">
                                    {{ $company['mobile_display'] }}
                                </a>
                            </p>
                        </div>
                    </div>

                    <div class="d-flex gap-3 mb-4">
                        <div class="eco-contact-icon"><i class="bi bi-patch-check-fill"></i></div>
                        <div>
                            <h6 class="fw-bold mb-1">Manufacturing &amp; FSSAI</h6>
                            <p class="text-muted small mb-0">
                                <strong>Manufacturing By:</strong> {{ $company['manufactured_by'] }}<br>
                                <strong>Marketing By:</strong> {{ $company['marketed_by'] }}<br>
                                <strong>FSSAI Lic. No.:</strong> {{ $company['fssai_no'] }}
                            </p>
                        </div>
                    </div>

                    <a href="https://wa.me/{{ $company['whatsapp'] }}?text={{ urlencode('Hello ' . $company['name'] . ', I have a query regarding your products.') }}"
                       target="_blank"
                       class="btn btn-success w-100 py-2 fw-semibold">
                        <i class="bi bi-whatsapp me-2"></i>Chat Directly on WhatsApp
                    </a>
                </div>
            </div>

            <!-- Right: Contact Inquiry Form -->
            <div class="col-lg-7">
                <div class="bg-white p-4 p-md-5 rounded-4 border h-100">
                    <h4 class="fw-bold mb-4">Send Us a Message</h4>
                    <form action="{{ route('contact.submit') }}" method="POST">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Full Name *</label>
                                <input type="text" name="name" value="{{ old('name', auth()->user()->name ?? '') }}" class="form-control @error('name') is-invalid @enderror" placeholder="Enter your name" required>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Phone Number *</label>
                                <input type="text" name="phone" value="{{ old('phone', auth()->user()->phone ?? '') }}" class="form-control @error('phone') is-invalid @enderror" placeholder="10-digit mobile number" required>
                                @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Email Address *</label>
                                <input type="email" name="email" value="{{ old('email', auth()->user()->email ?? '') }}" class="form-control @error('email') is-invalid @enderror" placeholder="you@example.com" required>
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Subject</label>
                                <input type="text" name="subject" value="{{ old('subject') }}" class="form-control" placeholder="e.g. Bulk Order / Product Inquiry">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Your Message *</label>
                                <textarea name="message" rows="4" class="form-control @error('message') is-invalid @enderror" placeholder="Write your message or required pack details..." required>{{ old('message') }}</textarea>
                                @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn eco-btn-primary px-4 py-2">
                                    <i class="bi bi-send me-2"></i>Submit Message
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Google Maps Section (Head Office & Branch Office from AppServiceProvider) -->
        <div class="row g-4 mt-4">
            <div class="col-lg-6">
                <div class="bg-white p-3 rounded-4 border h-100">
                    <div class="d-flex justify-content-between align-items-center mb-3 gap-2">
                        <div>
                            <span class="badge bg-success-subtle text-success mb-1">Head Office</span>
                            <h6 class="fw-bold mb-0">{{ $company['office_address'] }}</h6>
                        </div>
                        <a href="{{ $company['office_map_link'] }}" target="_blank" class="btn btn-sm eco-btn-outline text-nowrap">
                            <i class="bi bi-sign-turn-right me-1"></i>Directions
                        </a>
                    </div>
                    <div class="ratio ratio-16x9 rounded-3 overflow-hidden border">
                        <iframe src="{{ $company['office_map_embed'] }}"
                                style="border:0;"
                                allowfullscreen=""
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="bg-white p-3 rounded-4 border h-100">
                    <div class="d-flex justify-content-between align-items-center mb-3 gap-2">
                        <div>
                            <span class="badge bg-warning-subtle text-dark mb-1">Branch Office</span>
                            <h6 class="fw-bold mb-0">{{ $company['branch_address'] }}</h6>
                        </div>
                        <a href="{{ $company['branch_map_link'] }}" target="_blank" class="btn btn-sm eco-btn-outline text-nowrap">
                            <i class="bi bi-sign-turn-right me-1"></i>Directions
                        </a>
                    </div>
                    <div class="ratio ratio-16x9 rounded-3 overflow-hidden border">
                        <iframe src="{{ $company['branch_map_embed'] }}"
                                style="border:0;"
                                allowfullscreen=""
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
