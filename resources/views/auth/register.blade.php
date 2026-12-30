@extends('layouts.app')

@section('title', 'Create Account - ' . config('shop.name'))

@section('content')
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="bg-white p-4 p-md-5 rounded-4 border shadow-sm">
                    <div class="text-center mb-4">
                        <span class="eco-brand-icon mx-auto mb-2"><i class="bi bi-person-plus"></i></span>
                        <h3 class="fw-bold mb-1">Create Account</h3>
                        <p class="text-muted small mb-0">Register once for faster cart &amp; WhatsApp checkout.</p>
                    </div>

                    <form action="{{ route('register.submit') }}" method="POST">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Full Name *</label>
                                <input type="text" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Mobile Number *</label>
                                <input type="text" name="phone" value="{{ old('phone') }}" class="form-control @error('phone') is-invalid @enderror" required>
                                @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Email Address *</label>
                                <input type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required>
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold">Delivery Address</label>
                                <input type="text" name="address" value="{{ old('address') }}" class="form-control" placeholder="House No., Street, Locality">
                            </div>
                            <div class="col-md-7">
                                <label class="form-label fw-semibold">City</label>
                                <input type="text" name="city" value="{{ old('city') }}" class="form-control" placeholder="e.g. Hisar, Sirsa">
                            </div>
                            <div class="col-md-5">
                                <label class="form-label fw-semibold">Pincode</label>
                                <input type="text" name="pincode" value="{{ old('pincode') }}" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Password *</label>
                                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Confirm Password *</label>
                                <input type="password" name="password_confirmation" class="form-control" required>
                            </div>
                            <div class="col-12 mt-4">
                                <button type="submit" class="btn eco-btn-primary w-100 py-2 fw-semibold">
                                    Register &amp; Start Shopping
                                </button>
                            </div>
                        </div>
                    </form>

                    <div class="text-center mt-4 small">
                        Already have an account? <a href="{{ route('login') }}" class="fw-bold text-success text-decoration-none">Login Here</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
