@extends('admin.layouts.app')

@section('title', 'Products')
@section('page_title', 'Products & Packing Inventory')

@section('content')
<div class="adm-card">
    <div class="adm-card-header flex-wrap gap-2">
        <form action="{{ route('admin.products.index') }}" method="GET" class="d-flex flex-wrap gap-2">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" style="width: 210px;" placeholder="Name, SKU, 5 kg...">
            <select name="category_id" class="form-select form-select-sm" style="width: 170px;">
                <option value="">All Categories</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
            <select name="unit" class="form-select form-select-sm" style="width: 120px;">
                <option value="">All Units</option>
                @foreach(['kg' => 'KG', 'g' => 'Gram (g)', 'ltr' => 'Litre (ltr)', 'ml' => 'ML', 'pcs' => 'PCS'] as $uk => $uv)
                    <option value="{{ $uk }}" {{ request('unit') === $uk ? 'selected' : '' }}>{{ $uv }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-sm btn-outline-secondary"><i class="bi bi-funnel"></i> Filter</button>
            @if(request()->anyFilled(['q', 'category_id', 'unit']))
                <a href="{{ route('admin.products.index') }}" class="btn btn-sm btn-link text-danger text-decoration-none">Reset</a>
            @endif
        </form>

        <a href="{{ route('admin.products.create') }}" class="btn adm-btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Add Product
        </a>
    </div>

    <div class="table-responsive">
        <table class="table adm-table align-middle mb-0">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Packing / Unit</th>
                    <th>MRP / Sale</th>
                    <th>Stock</th>
                    <th>Gallery</th>
                    <th>Featured / Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <img src="{{ $product->thumbnail_url }}" alt="{{ $product->name }}" class="adm-thumb-sm">
                                <div>
                                    <div class="fw-bold">{{ $product->name }}</div>
                                    <small class="text-muted">{{ $product->category->name ?? '—' }} &bull; SKU: {{ $product->sku ?: 'N/A' }}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="adm-badge-pack">{{ $product->formatted_packing }}</span>
                            <div class="small text-muted mt-1">Unit: {{ strtoupper($product->weight_unit) }}</div>
                        </td>
                        <td>
                            <div class="fw-bold text-success">₹{{ number_format($product->sale_price, 2) }}</div>
                            <small class="text-muted text-decoration-line-through">₹{{ number_format($product->mrp_price, 2) }}</small>
                        </td>
                        <td>
                            @if($product->stock_qty <= 15)
                                <span class="adm-pill adm-pill-danger">{{ $product->stock_qty }}</span>
                            @else
                                <span class="adm-pill adm-pill-success">{{ $product->stock_qty }}</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border">
                                <i class="bi bi-images me-1"></i>{{ $product->images->count() }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex flex-column gap-1">
                                <form action="{{ route('admin.products.toggle-status', $product) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="btn p-0 border-0 bg-transparent">
                                        @if($product->status)
                                            <span class="adm-pill adm-pill-success">Active</span>
                                        @else
                                            <span class="adm-pill adm-pill-muted">Hidden</span>
                                        @endif
                                    </button>
                                </form>
                                <form action="{{ route('admin.products.toggle-featured', $product) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="btn p-0 border-0 bg-transparent">
                                        @if($product->is_featured)
                                            <span class="adm-pill adm-pill-amber"><i class="bi bi-star-fill me-1"></i>Featured</span>
                                        @else
                                            <span class="small text-muted">Mark Featured</span>
                                        @endif
                                    </button>
                                </form>
                            </div>
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('products.details', $product->slug) }}" target="_blank" class="btn btn-sm btn-light border" title="View on Store">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-light border" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Delete this product permanently?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-5">No products found. Click "Add Product" to create one.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($products->hasPages())
        <div class="p-3 border-top d-flex justify-content-end">
            {{ $products->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
