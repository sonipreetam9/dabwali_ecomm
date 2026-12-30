@extends('admin.layouts.app')

@section('title', 'Edit Category')
@section('page_title', 'Edit Category: ' . $category->name)

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="adm-card p-4">
            <form action="{{ route('admin.categories.update', $category) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Category Name *</label>
                        <input type="text" name="name" value="{{ old('name', $category->name) }}" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Slug</label>
                        <input type="text" name="slug" value="{{ old('slug', $category->slug) }}" class="form-control">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Description</label>
                        <textarea name="description" rows="3" class="form-control">{{ old('description', $category->description) }}</textarea>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Replace Image (Optional)</label>
                        <input type="file" name="image" accept="image/*" class="form-control js-single-preview" data-preview="#catEditPreview">
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <img id="catEditPreview" src="{{ $category->image_url }}" class="img-fluid rounded-3 border" style="max-height: 110px;">
                    </div>
                    <div class="col-12">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="status" value="1" id="catStatus" {{ $category->status ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="catStatus">Active (Visible on website)</label>
                        </div>
                    </div>
                    <div class="col-12 pt-3 border-top d-flex gap-2">
                        <button type="submit" class="btn adm-btn-primary px-4"><i class="bi bi-check-lg me-1"></i> Update Category</button>
                        <a href="{{ route('admin.categories.index') }}" class="btn btn-light border">Back</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
