@extends('admin.layouts.app')

@section('title', 'Add Product')
@section('page_title', 'Add New Product')

@section('content')
<form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="row g-4">
        <!-- Left Main Info -->
        <div class="col-lg-8">
            <div class="adm-card p-4 mb-4">
                <h6 class="fw-bold mb-3">Basic Product Information</h6>
                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Product Name *</label>
                        <input type="text" name="name" value="{{ old('name') }}" class="form-control js-slug-source" placeholder="e.g. MP Sharbati Chakki Fresh Atta" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">SKU Code</label>
                        <input type="text" name="sku" value="{{ old('sku') }}" class="form-control" placeholder="ATT-5KG-01">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Category *</label>
                        <select name="category_id" class="form-select" required>
                            <option value="">-- Select Category --</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">URL Slug (Optional)</label>
                        <input type="text" name="slug" value="{{ old('slug') }}" class="form-control js-slug-target" placeholder="auto-generated-from-name">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Short Description</label>
                        <input type="text" name="short_description" value="{{ old('short_description') }}" class="form-control" placeholder="1-line highlight shown near price">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Full Description</label>
                        <textarea name="description" rows="4" class="form-control" placeholder="Purity, sourcing, chakki/bilona process, usage details...">{{ old('description') }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Weight / Packing & Pricing -->
            <div class="adm-card p-4 mb-4">
                <h6 class="fw-bold mb-3">Weight, Packing Unit &amp; Pricing</h6>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Weight / Volume Value *</label>
                        <input type="number" step="0.01" name="weight_value" value="{{ old('weight_value', '1') }}" class="form-control js-weight-val" placeholder="e.g. 5, 2, 500, 1" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Packing Unit *</label>
                        <select name="weight_unit" class="form-select js-weight-unit" required>
                            <option value="kg" {{ old('weight_unit') === 'kg' ? 'selected' : '' }}>Kilogram (kg)</option>
                            <option value="g" {{ old('weight_unit') === 'g' ? 'selected' : '' }}>Gram (g)</option>
                            <option value="ltr" {{ old('weight_unit') === 'ltr' ? 'selected' : '' }}>Litre (ltr)</option>
                            <option value="ml" {{ old('weight_unit') === 'ml' ? 'selected' : '' }}>Millilitre (ml)</option>
                            <option value="pcs" {{ old('weight_unit') === 'pcs' ? 'selected' : '' }}>Pieces (pcs)</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Display Packing Label *</label>
                        <input type="text" name="packing_label" value="{{ old('packing_label', '1 kg') }}" class="form-control js-packing-label" placeholder="e.g. 5 kg, 500 g, 1 ltr">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">MRP Price (₹) *</label>
                        <input type="number" step="0.01" name="mrp_price" value="{{ old('mrp_price') }}" class="form-control" placeholder="350" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Sale Price (₹) *</label>
                        <input type="number" step="0.01" name="sale_price" value="{{ old('sale_price') }}" class="form-control" placeholder="295" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Stock Quantity *</label>
                        <input type="number" name="stock_qty" value="{{ old('stock_qty', 50) }}" class="form-control" required>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Sidebar: Images & Publish -->
        <div class="col-lg-4">
            <div class="adm-card p-4 mb-4">
                <h6 class="fw-bold mb-3">Main Thumbnail Image</h6>
                <div class="text-center mb-3">
                    <img id="prodThumbPreview" src="https://placehold.co/400x400/EDF2EE/2E6F40?text=Main+Photo" class="img-fluid rounded-3 border" style="max-height: 200px;">
                </div>
                <input type="file" name="thumbnail" accept="image/*" class="form-control form-control-sm js-single-preview" data-preview="#prodThumbPreview">
            </div>

            <div class="adm-card p-4 mb-4">
                <h6 class="fw-bold mb-2">Multiple Slider Images</h6>
                <p class="small text-muted mb-2">Select multiple photos for the product details page slider.</p>
                <input type="file" name="gallery_images[]" accept="image/*" multiple class="form-control form-control-sm js-multi-preview" data-preview="#galleryPreviewWrap">
                <div id="galleryPreviewWrap" class="d-flex flex-wrap gap-2 mt-3"></div>
            </div>

            <div class="adm-card p-4">
                <h6 class="fw-bold mb-3">Visibility &amp; Save</h6>
                <div class="form-check form-switch mb-2">
                    <input class="form-check-input" type="checkbox" name="status" value="1" id="prodStatus" checked>
                    <label class="form-check-label fw-semibold" for="prodStatus">Active (Show on Store)</label>
                </div>
                <div class="form-check form-switch mb-4">
                    <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="prodFeatured">
                    <label class="form-check-label fw-semibold" for="prodFeatured">Featured (Show on Home Page)</label>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn adm-btn-primary py-2 fw-semibold">
                        <i class="bi bi-check-circle me-1"></i> Publish Product
                    </button>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-light border">Cancel</a>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection
