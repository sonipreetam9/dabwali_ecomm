@extends('admin.layouts.app')

@section('title', 'Add Category')
@section('page_title', 'Create New Category')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="adm-card p-4">
            <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Category Name *</label>
                        <input type="text" name="name" value="{{ old('name') }}" class="form-control js-slug-source" placeholder="e.g. Chakki Fresh Atta" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Slug (Auto-generated)</label>
                        <input type="text" name="slug" value="{{ old('slug') }}" class="form-control js-slug-target" placeholder="chakki-fresh-atta">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Description</label>
                        <textarea name="description" rows="3" class="form-control" placeholder="Short description about this category...">{{ old('description') }}</textarea>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Category Image</label>
                        <input type="file" name="image" accept="image/*" class="form-control js-single-preview" data-preview="#catImgPreview">
                        <small class="text-muted">Recommended: 600x450px JPG/PNG/WEBP (max 2MB)</small>
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <img id="catImgPreview" src="https://placehold.co/300x220/EDF2EE/2E6F40?text=Preview" class="img-fluid rounded-3 border" style="max-height: 110px;">
                    </div>
                    <div class="col-12">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="status" value="1" id="catStatus" checked>
                            <label class="form-check-label fw-semibold" for="catStatus">Active (Visible on website)</label>
                        </div>
                    </div>
                    <div class="col-12 pt-3 border-top d-flex gap-2">
                        <button type="submit" class="btn adm-btn-primary px-4"><i class="bi bi-check-lg me-1"></i> Save Category</button>
                        <a href="{{ route('admin.categories.index') }}" class="btn btn-light border">Cancel</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
