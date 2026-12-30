@extends('admin.layouts.app')

@section('title', 'Add Banner')
@section('page_title', 'Add New Home Banner')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="adm-card p-4">
            <form action="{{ route('admin.banners.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Top Badge Text (Optional)</label>
                        <input type="text" name="badge_text" value="{{ old('badge_text') }}" class="form-control" placeholder="e.g. 100% Farm Fresh & Pure">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Background Theme *</label>
                        <select name="bg_theme" class="form-select" required>
                            <option value="green" {{ old('bg_theme') === 'green' ? 'selected' : '' }}>Forest Green</option>
                            <option value="amber" {{ old('bg_theme') === 'amber' ? 'selected' : '' }}>Mustard Amber</option>
                            <option value="earth" {{ old('bg_theme') === 'earth' ? 'selected' : '' }}>Warm Earth / Ghee</option>
                            <option value="dark" {{ old('bg_theme') === 'dark' ? 'selected' : '' }}>Deep Slate</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Sort Order *</label>
                        <input type="number" name="sort_order" value="{{ old('sort_order', $nextOrder) }}" min="1" class="form-control" required>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Main Banner Heading *</label>
                        <input type="text" name="title" value="{{ old('title') }}" class="form-control" placeholder="e.g. Shudh Chakki Atta, Bajra & A2 Desi Ghee" required>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Subtitle / Offer Description</label>
                        <textarea name="subtitle" rows="2" class="form-control" placeholder="Short 1-2 line description shown under heading...">{{ old('subtitle') }}</textarea>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Primary Button Text</label>
                        <input type="text" name="button_text" value="{{ old('button_text', 'Shop Now') }}" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Primary Button Link</label>
                        <input type="text" name="button_link" value="{{ old('button_link', '/products') }}" class="form-control" placeholder="/products or /category/pure-desi-ghee">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Secondary Button Text (Optional)</label>
                        <input type="text" name="secondary_button_text" value="{{ old('secondary_button_text') }}" class="form-control" placeholder="e.g. Bulk Inquiry">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Secondary Button Link (Optional)</label>
                        <input type="text" name="secondary_button_link" value="{{ old('secondary_button_link') }}" class="form-control" placeholder="/contact">
                    </div>

                    <div class="col-md-7">
                        <label class="form-label fw-semibold">Banner Image *</label>
                        <input type="file" name="image" accept="image/*" class="form-control js-single-preview" data-preview="#bannerImgPreview" required>
                        <small class="text-muted">Recommended size: 800x520px (JPG, PNG, WEBP up to 4MB)</small>
                    </div>
                    <div class="col-md-5 d-flex align-items-end">
                        <img id="bannerImgPreview" src="https://placehold.co/640x420/EDF2EE/2E6F40?text=Banner+Preview" class="img-fluid rounded-3 border" style="max-height: 150px;">
                    </div>

                    <div class="col-12">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="status" value="1" id="bannerStatus" checked>
                            <label class="form-check-label fw-semibold" for="bannerStatus">Active (Show on Home Page Slider)</label>
                        </div>
                    </div>

                    <div class="col-12 pt-3 border-top d-flex gap-2">
                        <button type="submit" class="btn adm-btn-primary px-4"><i class="bi bi-check-lg me-1"></i> Save Banner</button>
                        <a href="{{ route('admin.banners.index') }}" class="btn btn-light border">Cancel</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
