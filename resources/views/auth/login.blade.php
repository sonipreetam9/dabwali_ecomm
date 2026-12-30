@extends('layouts.app')

@section('title', 'Login - ' . config('shop.name'))

@section('content')
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="bg-white p-4 p-md-5 rounded-4 border shadow-sm">
                    <div class="text-center mb-4">
                        <span class="eco-brand-icon mx-auto mb-2"><i class="bi bi-person-lock"></i></span>
                        <h3 class="fw-bold mb-1">Welcome Back</h3>
                        <p class="text-muted small mb-0">Login to add items to your cart and order on WhatsApp.</p>
                    </div>

                    <form action="{{ route('login.submit') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email Address</label>
                            <input type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="rajesh@example.com" required autofocus>
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Password</label>
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Enter password" required>
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="form-check mb-4">
                            <input type="checkbox" name="remember" class="form-check-input" id="rememberMe">
                            <label class="form-check-label small" for="rememberMe">Remember me</label>
                        </div>

                        <button type="submit" class="btn eco-btn-primary w-100 py-2 fw-semibold">
                            Login to Account
                        </button>
                    </form>

                    <div class="text-center mt-4 small">
                        New customer? <a href="{{ route('register') }}" class="fw-bold text-success text-decoration-none">Create an Account</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
