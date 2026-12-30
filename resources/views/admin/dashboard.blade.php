@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard Overview')

@section('content')

<!-- KPI Stat Cards -->
<div class="row g-3 g-md-4 mb-4">
    <div class="col-6 col-xl-3">
        <div class="adm-stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="adm-stat-label">Total Products</div>
                    <div class="adm-stat-value">{{ $stats['total_products'] }}</div>
                    <div class="adm-stat-sub text-success">{{ $stats['active_products'] }} Active</div>
                </div>
                <div class="adm-stat-icon adm-icon-green"><i class="bi bi-box-seam"></i></div>
            </div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="adm-stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="adm-stat-label">Categories</div>
                    <div class="adm-stat-value">{{ $stats['total_categories'] }}</div>
                    <div class="adm-stat-sub text-muted">{{ $stats['active_banners'] }} Active Home Banners</div>
                </div>
                <div class="adm-stat-icon adm-icon-amber"><i class="bi bi-tags"></i></div>
            </div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="adm-stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="adm-stat-label">Customers</div>
                    <div class="adm-stat-value">{{ $stats['total_customers'] }}</div>
                    <div class="adm-stat-sub text-primary">{{ $stats['active_cart_users'] }} Active Carts</div>
                </div>
                <div class="adm-stat-icon adm-icon-blue"><i class="bi bi-people"></i></div>
            </div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="adm-stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <div class="adm-stat-label">Inquiries &amp; Stock</div>
                    <div class="adm-stat-value">{{ $stats['total_inquiries'] }}</div>
                    <div class="adm-stat-sub {{ $stats['low_stock_count'] > 0 ? 'text-danger' : 'text-success' }}">
                        {{ $stats['low_stock_count'] }} Low Stock Items
                    </div>
                </div>
                <div class="adm-stat-icon adm-icon-rose"><i class="bi bi-chat-left-dots"></i></div>
            </div>
        </div>
    </div>
</div>

<!-- Middle Grid: Recent Products & Category Breakdown -->
<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="adm-card h-100">
            <div class="adm-card-header">
                <h6 class="fw-bold mb-0">Recently Added Products</h6>
                <a href="{{ route('admin.products.index') }}" class="btn btn-sm btn-outline-secondary">View All</a>
            </div>
            <div class="table-responsive">
                <table class="table adm-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Packing</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentProducts as $prod)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="{{ $prod->thumbnail_url }}" alt="{{ $prod->name }}" class="adm-thumb-sm">
                                        <div>
                                            <div class="fw-semibold">{{ $prod->name }}</div>
                                            <small class="text-muted">{{ $prod->category->name ?? 'Uncategorized' }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="adm-badge-pack">{{ $prod->formatted_packing }}</span></td>
                                <td>
                                    <span class="fw-bold text-success">₹{{ number_format($prod->sale_price, 0) }}</span>
                                    <small class="text-muted text-decoration-line-through ms-1">₹{{ number_format($prod->mrp_price, 0) }}</small>
                                </td>
                                <td>
                                    @if($prod->stock_qty <= 15)
                                        <span class="adm-pill adm-pill-danger">{{ $prod->stock_qty }} left</span>
                                    @else
                                        <span class="adm-pill adm-pill-success">{{ $prod->stock_qty }} in stock</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('admin.products.edit', $prod) }}" class="btn btn-sm btn-light border"><i class="bi bi-pencil"></i></a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted py-4">No products added yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="adm-card h-100">
            <div class="adm-card-header">
                <h6 class="fw-bold mb-0">Products By Category</h6>
                <a href="{{ route('admin.categories.create') }}" class="btn btn-sm adm-btn-soft">+ New</a>
            </div>
            <div class="p-3">
                @forelse($categorySummary as $cat)
                    @php
                        $pct = $stats['total_products'] > 0 ? round(($cat->products_count / $stats['total_products']) * 100) : 0;
                    @endphp
                    <div class="mb-3">
                        <div class="d-flex justify-content-between small mb-1">
                            <span class="fw-semibold">{{ $cat->name }}</span>
                            <span class="text-muted">{{ $cat->products_count }} items</span>
                        </div>
                        <div class="progress" style="height: 7px;">
                            <div class="progress-bar bg-success" style="width: {{ max(6, $pct) }}%"></div>
                        </div>
                    </div>
                @empty
                    <p class="text-muted small mb-0">No categories found.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- Bottom Grid: Recent Inquiries & Low Stock -->
<div class="row g-4">
    <div class="col-lg-7">
        <div class="adm-card">
            <div class="adm-card-header">
                <h6 class="fw-bold mb-0">Latest Contact Inquiries</h6>
                <a href="{{ route('admin.inquiries.index') }}" class="btn btn-sm btn-outline-secondary">All Inquiries</a>
            </div>
            <div class="table-responsive">
                <table class="table adm-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Customer</th>
                            <th>Subject / Message</th>
                            <th class="text-end">Reply</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentInquiries as $inq)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $inq->name }}</div>
                                    <small class="text-muted">{{ $inq->phone }}</small>
                                </td>
                                <td>
                                    <div class="fw-semibold small">{{ $inq->subject ?: 'General Inquiry' }}</div>
                                    <small class="text-muted">{{ \Illuminate\Support\Str::limit($inq->message, 60) }}</small>
                                </td>
                                <td class="text-end">
                                    <a href="https://wa.me/91{{ preg_replace('/[^0-9]/', '', $inq->phone) }}?text={{ urlencode('Hello ' . $inq->name . ', regarding your inquiry on ' . config('shop.name') . ':') }}"
                                       target="_blank"
                                       class="btn btn-sm btn-success">
                                        <i class="bi bi-whatsapp"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-muted py-4">No inquiries yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="adm-card">
            <div class="adm-card-header">
                <h6 class="fw-bold mb-0 text-danger"><i class="bi bi-exclamation-triangle me-1"></i> Low Stock Alerts</h6>
            </div>
            <div class="p-3">
                @forelse($lowStockProducts as $low)
                    <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                        <div>
                            <div class="fw-semibold small">{{ $low->name }}</div>
                            <small class="text-muted">{{ $low->formatted_packing }}</small>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="adm-pill adm-pill-danger">{{ $low->stock_qty }} left</span>
                            <a href="{{ route('admin.products.edit', $low) }}" class="btn btn-sm btn-light border">Restock</a>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-4 text-success small">
                        <i class="bi bi-check-circle fs-4 d-block mb-1"></i>
                        All products have healthy stock!
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

@endsection
