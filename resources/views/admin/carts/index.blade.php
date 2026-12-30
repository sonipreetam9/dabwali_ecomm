@extends('admin.layouts.app')

@section('title', 'Active Carts')
@section('page_title', 'Active Customer Carts (WhatsApp Follow-Up)')

@section('content')
<div class="row g-4">
    @forelse($usersWithCarts as $cust)
        @php
            $cartTotal = $cust->cartItems->sum(fn($c) => $c->product ? $c->product->sale_price * $c->quantity : 0);
            $waItems = $cust->cartItems->filter(fn($c) => $c->product)->map(fn($c) => "- {$c->product->name} ({$c->product->formatted_packing}) x {$c->quantity}")->implode("\n");
            $followUpMsg = "Hello {$cust->name}, we noticed items in your cart at " . config('shop.name') . ":\n{$waItems}\nTotal: Rs. " . number_format($cartTotal, 2) . "\nWould you like us to confirm delivery?";
        @endphp
        <div class="col-lg-6">
            <div class="adm-card p-4 h-100 d-flex flex-column">
                <div class="d-flex justify-content-between align-items-start mb-3 pb-3 border-bottom">
                    <div>
                        <h6 class="fw-bold mb-0">{{ $cust->name }}</h6>
                        <small class="text-muted">{{ $cust->phone }} &bull; {{ $cust->city ?: 'No city' }}</small>
                    </div>
                    <span class="fs-5 fw-bold text-success">₹{{ number_format($cartTotal, 2) }}</span>
                </div>

                <div class="flex-grow-1 mb-3">
                    @foreach($cust->cartItems as $cItem)
                        @if($cItem->product)
                            <div class="d-flex justify-content-between align-items-center py-2 border-bottom small">
                                <div>
                                    <span class="fw-semibold">{{ $cItem->product->name }}</span>
                                    <span class="adm-badge-pack ms-1">{{ $cItem->product->formatted_packing }}</span>
                                </div>
                                <div class="text-end">
                                    <span>{{ $cItem->quantity }} x ₹{{ number_format($cItem->product->sale_price, 0) }}</span>
                                    <strong class="ms-2">₹{{ number_format($cItem->product->sale_price * $cItem->quantity, 0) }}</strong>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>

                <div class="d-flex gap-2">
                    <a href="https://wa.me/91{{ preg_replace('/[^0-9]/', '', $cust->phone) }}?text={{ urlencode($followUpMsg) }}"
                       target="_blank"
                       class="btn btn-sm btn-success flex-grow-1">
                        <i class="bi bi-whatsapp me-1"></i> WhatsApp Follow-Up
                    </a>
                    <form action="{{ route('admin.carts.clear', $cust) }}" method="POST" onsubmit="return confirm('Clear this customer cart?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger">Clear Cart</button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="adm-card p-5 text-center text-muted">
                <i class="bi bi-bag display-4 d-block mb-2"></i>
                No active customer carts right now.
            </div>
        </div>
    @endforelse
</div>

@if($usersWithCarts->hasPages())
    <div class="mt-4 d-flex justify-content-center">
        {{ $usersWithCarts->links('pagination::bootstrap-5') }}
    </div>
@endif
@endsection
