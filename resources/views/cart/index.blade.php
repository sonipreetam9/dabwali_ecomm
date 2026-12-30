@extends('layouts.app')

@section('title', 'My Cart & WhatsApp Checkout - ' . config('shop.name'))

@section('content')
<section class="eco-page-banner py-4">
    <div class="container">
        <h1 class="fw-bold text-white mb-1">Your Shopping Cart</h1>
        <p class="text-white-50 mb-0">Adjust pack quantities and confirm your order directly on WhatsApp.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        @if($cartItems->isEmpty())
            <div class="bg-white p-5 rounded-4 border text-center">
                <i class="bi bi-bag-x display-3 text-muted mb-3 d-block"></i>
                <h4 class="fw-bold mb-2">Your cart is empty</h4>
                <p class="text-muted mb-4">Add fresh Chakki Atta, Desi Ghee, Bajra, or Mustard Oil to get started.</p>
                <a href="{{ route('products.index') }}" class="btn eco-btn-primary px-4">Browse Products</a>
            </div>
        @else
            <div class="row g-4">
                <!-- Left: Cart Items List -->
                <div class="col-lg-7">
                    <div class="bg-white rounded-4 border p-3 p-md-4">
                        <h5 class="fw-bold mb-4">Cart Items ({{ $cartItems->sum('quantity') }})</h5>

                        @foreach($cartItems as $item)
                            @php $p = $item->product; @endphp
                            <div class="eco-cart-row py-3 border-bottom d-flex flex-column flex-sm-row align-items-sm-center gap-3" data-cart-id="{{ $item->id }}">
                                <img src="{{ $p->thumbnail_url }}" alt="{{ $p->name }}" class="eco-cart-thumb rounded-3 border">

                                <div class="flex-grow-1">
                                    <a href="{{ route('products.details', $p->slug) }}" class="fw-bold text-dark text-decoration-none d-block">
                                        {{ $p->name }}
                                    </a>
                                    <div class="small text-muted mb-1">
                                        Packing: <span class="badge bg-light text-dark border">{{ $p->formatted_packing }}</span>
                                    </div>
                                    <div class="fw-semibold text-success">
                                        ₹{{ number_format($p->sale_price, 2) }} <small class="text-muted fw-normal">/ pack</small>
                                    </div>
                                </div>

                                <!-- Quantity Increase / Decrease Buttons -->
                                <div class="d-flex align-items-center justify-content-between gap-3">
                                    <div class="input-group eco-qty-group" style="width: 120px;">
                                        <button type="button"
                                                class="btn btn-outline-secondary btn-sm js-cart-qty-btn"
                                                data-url="{{ route('cart.update', $item->id) }}"
                                                data-action="decrease">-</button>
                                        <input type="text"
                                               class="form-control form-control-sm text-center fw-bold js-cart-qty-val"
                                               value="{{ $item->quantity }}"
                                               readonly>
                                        <button type="button"
                                                class="btn btn-outline-secondary btn-sm js-cart-qty-btn"
                                                data-url="{{ route('cart.update', $item->id) }}"
                                                data-action="increase">+</button>
                                    </div>

                                    <div class="text-end" style="min-width: 90px;">
                                        <div class="fw-bold text-dark">₹<span class="js-item-subtotal">{{ number_format($p->sale_price * $item->quantity, 2) }}</span></div>
                                    </div>

                                    <form action="{{ route('cart.remove', $item->id) }}" method="POST" onsubmit="return confirm('Remove this item from cart?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Remove">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach

                        <div class="mt-3">
                            <a href="{{ route('products.index') }}" class="btn btn-link text-success text-decoration-none px-0">
                                <i class="bi bi-arrow-left me-1"></i>Continue Shopping
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Right: Order Summary & Direct WhatsApp Checkout Form -->
                <div class="col-lg-5">
                    <div class="bg-white rounded-4 border p-4 sticky-lg-top" style="top: 90px;">
                        <h5 class="fw-bold mb-3">Order Summary</h5>

                        <div class="d-flex justify-content-between mb-2 small text-muted">
                            <span>Total MRP</span>
                            <span>₹<span id="jsTotalMrp">{{ number_format($totalMrp, 2) }}</span></span>
                        </div>
                        <div class="d-flex justify-content-between mb-2 small text-success">
                            <span>Total Savings</span>
                            <span>- ₹<span id="jsTotalSavings">{{ number_format($totalSavings, 2) }}</span></span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <span class="fw-bold fs-5">Total Payable</span>
                            <span class="fw-bold fs-4 text-success">₹<span id="jsGrandTotal">{{ number_format($subtotal, 2) }}</span></span>
                        </div>

                        <h6 class="fw-bold mb-3">Delivery Details (Sent on WhatsApp)</h6>
                        <form action="{{ route('cart.whatsapp.checkout') }}" method="POST" target="_blank">
                            @csrf
                            <div class="mb-2">
                                <label class="form-label small fw-semibold mb-1">Full Name *</label>
                                <input type="text" name="customer_name" value="{{ old('customer_name', auth()->user()->name) }}" class="form-control form-control-sm" required>
                            </div>
                            <div class="mb-2">
                                <label class="form-label small fw-semibold mb-1">Mobile / WhatsApp Number *</label>
                                <input type="text" name="customer_phone" value="{{ old('customer_phone', auth()->user()->phone) }}" class="form-control form-control-sm" required>
                            </div>
                            <div class="mb-2">
                                <label class="form-label small fw-semibold mb-1">Complete Address *</label>
                                <textarea name="customer_address" rows="2" class="form-control form-control-sm" required>{{ old('customer_address', auth()->user()->address) }}</textarea>
                            </div>
                            <div class="row g-2 mb-2">
                                <div class="col-7">
                                    <label class="form-label small fw-semibold mb-1">City *</label>
                                    <input type="text" name="customer_city" value="{{ old('customer_city', auth()->user()->city) }}" class="form-control form-control-sm" required>
                                </div>
                                <div class="col-5">
                                    <label class="form-label small fw-semibold mb-1">Pincode</label>
                                    <input type="text" name="customer_pincode" value="{{ old('customer_pincode', auth()->user()->pincode) }}" class="form-control form-control-sm">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold mb-1">Order Note (Optional)</label>
                                <input type="text" name="order_note" class="form-control form-control-sm" placeholder="e.g. Deliver after 5 PM">
                            </div>

                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" name="clear_cart" value="1" id="clearCartCheck" checked>
                                <label class="form-check-label small text-muted" for="clearCartCheck">
                                    Empty my cart after opening WhatsApp order
                                </label>
                            </div>

                            <button type="submit" class="btn btn-success btn-lg w-100 fw-semibold">
                                <i class="bi bi-whatsapp me-2"></i>Checkout on WhatsApp
                            </button>
                            <small class="d-block text-center text-muted mt-2">
                                Clicking checkout opens WhatsApp with your complete product list &amp; pack sizes.
                            </small>
                        </form>
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>
@endsection
