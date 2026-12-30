@extends('admin.layouts.app')

@section('title', 'Edit Product')
@section('page_title', 'Edit Product: ' . $product->name)

@section('content')
<form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="adm-card p-4 mb-4">
                <h6 class="fw-bold mb-3">Basic Product Information</h6>
                <div class="row g-3">
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Product Name *</label>
                        <input type="text" name="name" value="{{ old('name', $product->name) }}" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">SKU Code</label>
                        <input type="text" name="sku" value="{{ old('sku', $product->sku) }}" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Category *</label>
                        <select name="category_id" class="form-select" required>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">URL Slug</label>
                        <input type="text" name="slug" value="{{ old('slug', $product->slug) }}" class="form-control">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Short Description</label>
                        <input type="text" name="short_description" value="{{ old('short_description', $product->short_description) }}" class="form-control">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Full Description</label>
                        <textarea name="description" rows="4" class="form-control">{{ old('description', $product->description) }}</textarea>
                    </div>
                </div>
            </div>

            <div class="adm-card p-4 mb-4">
                <h6 class="fw-bold mb-3">Weight, Packing Unit &amp; Pricing</h6>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Weight / Volume Value *</label>
                        <input type="number" step="0.01" name="weight_value" value="{{ old('weight_value', $product->weight_value) }}" class="form-control js-weight-val" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Packing Unit *</label>
                        <select name="weight_unit" class="form-select js-weight-unit" required>
                            @foreach(['kg' => 'Kilogram (kg)', 'g' => 'Gram (g)', 'ltr' => 'Litre (ltr)', 'ml' => 'Millilitre (ml)', 'pcs' => 'Pieces (pcs)'] as $uk => $uv)
                                <option value="{{ $uk }}" {{ old('weight_unit', $product->weight_unit) === $uk ? 'selected' : '' }}>{{ $uv }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Display Packing Label *</label>
                        <input type="text" name="packing_label" value="{{ old('packing_label', $product->packing_label) }}" class="form-control js-packing-label">
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">MRP Price (₹) *</label>
                        <input type="number" step="0.01" name="mrp_price" value="{{ old('mrp_price', $product->mrp_price) }}" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Sale Price (₹) *</label>
                        <input type="number" step="0.01" name="sale_price" value="{{ old('sale_price', $product->sale_price) }}" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Stock Quantity *</label>
                        <input type="number" name="stock_qty" value="{{ old('stock_qty', $product->stock_qty) }}" class="form-control" required>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="adm-card p-4 mb-4">
                <h6 class="fw-bold mb-3">Main Thumbnail</h6>
                <div class="text-center mb-3">
                    <img id="editThumbPreview" src="{{ $product->thumbnail_url }}" class="img-fluid rounded-3 border" style="max-height: 190px;">
                </div>
                <input type="file" name="thumbnail" accept="image/*" class="form-control form-control-sm js-single-preview" data-preview="#editThumbPreview">
            </div>

            <div class="adm-card p-4 mb-4">
                <h6 class="fw-bold mb-2">Add More Slider Images</h6>
                <input type="file" name="gallery_images[]" accept="image/*" multiple class="form-control form-control-sm js-multi-preview" data-preview="#editGalleryPreview">
                <div id="editGalleryPreview" class="d-flex flex-wrap gap-2 mt-2"></div>
            </div>

            <div class="adm-card p-4">
                <div class="form-check form-switch mb-2">
                    <input class="form-check-input" type="checkbox" name="status" value="1" id="prodStatus" {{ $product->status ? 'checked' : '' }}>
                    <label class="form-check-label fw-semibold" for="prodStatus">Active</label>
                </div>
                <div class="form-check form-switch mb-4">
                    <input class="form-check-input" type="checkbox" name="is_featured" value="1" id="prodFeatured" {{ $product->is_featured ? 'checked' : '' }}>
                    <label class="form-check-label fw-semibold" for="prodFeatured">Featured on Home</label>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn adm-btn-primary py-2 fw-semibold">
                        <i class="bi bi-save me-1"></i> Update Product
                    </button>
                    <a href="{{ route('admin.products.index') }}" class="btn btn-light border">Back to Products</a>
                </div>
            </div>
        </div>
    </div>
</form>

<!-- Existing Slider Gallery Images (Separate forms to allow 1-click delete) -->
@if($product->images->isNotEmpty())
    <div class="adm-card p-4 mt-4">
        <h6 class="fw-bold mb-3">Existing Slider Images ({{ $product->images->count() }})</h6>
        <div class="row g-3">
            @foreach($product->images as $img)
                <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                    <div class="border rounded-3 p-2 text-center bg-light position-relative">
                        <img src="{{ $img->image_url }}" alt="{{ $img->alt_text }}" class="img-fluid rounded-2 mb-2" style="height: 110px; width: 100%; object-fit: cover;">
                        <form action="{{ route('admin.products.images.destroy', $img) }}" method="POST" onsubmit="return confirm('Delete this gallery image?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger w-100 py-0">
                                <i class="bi bi-trash"></i> Remove
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endif
@endsection
