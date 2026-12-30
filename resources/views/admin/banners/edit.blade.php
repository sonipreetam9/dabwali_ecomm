@extends('admin.layouts.app')

@section('title', 'Edit Banner')
@section('page_title', 'Edit Home Banner')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="adm-card p-4">
            <form action="{{ route('admin.banners.update', $banner) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Top Badge Text</label>
                        <input type="text" name="badge_text" value="{{ old('badge_text', $banner->badge_text) }}" class="form-control">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Background Theme *</label>
                        <select name="bg_theme" class="form-select" required>
                            @foreach(['green' => 'Forest Green', 'amber' => 'Mustard Amber', 'earth' => 'Warm Earth / Ghee', 'dark' => 'Deep Slate'] as $tk => $tv)
                                <option value="{{ $tk }}" {{ old('bg_theme', $banner->bg_theme) === $tk ? 'selected' : '' }}>{{ $tv }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Sort Order *</label>
                        <input type="number" name="sort_order" value="{{ old('sort_order', $banner->sort_order) }}" min="1" class="form-control" required>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Main Banner Heading *</label>
                        <input type="text" name="title" value="{{ old('title', $banner->title) }}" class="form-control" required>
                    </div>

                    <div class="col-12">
                        <label class="form-label fw-semibold">Subtitle / Offer Description</label>
                        <textarea name="subtitle" rows="2" class="form-control">{{ old('subtitle', $banner->subtitle) }}</textarea>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Primary Button Text</label>
                        <input type="text" name="button_text" value="{{ old('button_text', $banner->button_text) }}" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Primary Button Link</label>
                        <input type="text" name="button_link" value="{{ old('button_link', $banner->button_link) }}" class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Secondary Button Text</label>
                        <input type="text" name="secondary_button_text" value="{{ old('secondary_button_text', $banner->secondary_button_text) }}" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Secondary Button Link</label>
                        <input type="text" name="secondary_button_link" value="{{ old('secondary_button_link', $banner->secondary_button_link) }}" class="form-control">
                    </div>

                    <div class="col-md-7">
                        <label class="form-label fw-semibold">Replace Banner Image (Optional)</label>
                        <input type="file" name="image" accept="image/*" class="form-control js-single-preview" data-preview="#bannerEditPreview">
                    </div>
                    <div class="col-md-5 d-flex align-items-end">
                        <img id="bannerEditPreview" src="{{ $banner->image_url }}" class="img-fluid rounded-3 border" style="max-height: 150px;">
                    </div>

                    <div class="col-12">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="status" value="1" id="bannerStatus" {{ $banner->status ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="bannerStatus">Active (Show on Home Page Slider)</label>
                        </div>
                    </div>

                    <div class="col-12 pt-3 border-top d-flex gap-2">
                        <button type="submit" class="btn adm-btn-primary px-4"><i class="bi bi-save me-1"></i> Update Banner</button>
                        <a href="{{ route('admin.banners.index') }}" class="btn btn-light border">Back</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
