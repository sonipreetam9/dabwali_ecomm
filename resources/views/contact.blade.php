@extends('layouts.app')

@section('title', 'Contact Us - ' . config('shop.name'))

@section('content')
<section class="eco-page-banner py-5">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white-50">Home</a></li>
                <li class="breadcrumb-item active text-white">Contact Us</li>
            </ol>
        </nav>
        <h1 class="fw-bold text-white mb-2">Contact Us</h1>
        <p class="text-white-50 mb-0">Have a question about bulk packs, delivery, or product freshness? Reach out anytime.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-5">
                <div class="bg-white p-4 rounded-4 border h-100">
                    <h4 class="fw-bold mb-4">Get In Touch</h4>

                    <div class="d-flex gap-3 mb-4">
                        <div class="eco-contact-icon"><i class="bi bi-geo-alt-fill"></i></div>
                        <div>
                            <h6 class="fw-bold mb-1">Store Address</h6>
                            <p class="text-muted mb-0">{{ config('shop.address') }}</p>
                        </div>
                    </div>

                    <div class="d-flex gap-3 mb-4">
                        <div class="eco-contact-icon"><i class="bi bi-telephone-fill"></i></div>
                        <div>
                            <h6 class="fw-bold mb-1">Phone / WhatsApp</h6>
                            <p class="text-muted mb-0">{{ config('shop.phone_display') }}</p>
                        </div>
                    </div>

                    <div class="d-flex gap-3 mb-4">
                        <div class="eco-contact-icon"><i class="bi bi-envelope-fill"></i></div>
                        <div>
                            <h6 class="fw-bold mb-1">Email</h6>
                            <p class="text-muted mb-0">{{ config('shop.email') }}</p>
                        </div>
                    </div>

                    <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', config('shop.whatsapp_number')) }}" target="_blank" class="btn btn-success w-100 py-2">
                        <i class="bi bi-whatsapp me-2"></i>Chat Directly on WhatsApp
                    </a>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="bg-white p-4 p-md-5 rounded-4 border">
                    <h4 class="fw-bold mb-4">Send Us a Message</h4>
                    <form action="{{ route('contact.submit') }}" method="POST">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Full Name *</label>
                                <input type="text" name="name" value="{{ old('name', auth()->user()->name ?? '') }}" class="form-control @error('name') is-invalid @enderror" required>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Phone Number *</label>
                                <input type="text" name="phone" value="{{ old('phone', auth()->user()->phone ?? '') }}" class="form-control @error('phone') is-invalid @enderror" required>
                                @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Email Address *</label>
                                <input type="email" name="email" value="{{ old('email', auth()->user()->email ?? '') }}" class="form-control @error('email') is-invalid @enderror" required>
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Subject</label>
                                <input type="text" name="subject" value="{{ old('subject') }}" class="form-control" placeholder="e.g. Bulk Order Inquiry">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Your Message *</label>
                                <textarea name="message" rows="4" class="form-control @error('message') is-invalid @enderror" required>{{ old('message') }}</textarea>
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
    </div>
</section>
@endsection
