@extends('admin.layouts.app')

@section('title', 'Home Banners')
@section('page_title', 'Home Page Slider Banners')

@section('content')
<div class="adm-card">
    <div class="adm-card-header flex-wrap gap-2">
        <div>
            <h6 class="fw-bold mb-0">Manage Hero Banners</h6>
            <small class="text-muted">Banners appear on the home page slider ordered by Sort Order.</small>
        </div>
        <a href="{{ route('admin.banners.create') }}" class="btn adm-btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Add New Banner
        </a>
    </div>

    <div class="table-responsive">
        <table class="table adm-table align-middle mb-0">
            <thead>
                <tr>
                    <th>Order</th>
                    <th>Banner Preview</th>
                    <th>Title &amp; CTA</th>
                    <th>Theme</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($banners as $banner)
                    <tr>
                        <td><span class="badge bg-light text-dark border fs-6">#{{ $banner->sort_order }}</span></td>
                        <td>
                            <img src="{{ $banner->image_url }}" alt="{{ $banner->title }}" class="rounded-3 border" style="width: 110px; height: 68px; object-fit: cover;">
                        </td>
                        <td style="max-width: 320px;">
                            @if($banner->badge_text)
                                <span class="badge bg-success-subtle text-success mb-1">{{ $banner->badge_text }}</span>
                            @endif
                            <div class="fw-bold">{{ $banner->title }}</div>
                            <small class="text-muted d-block">{{ \Illuminate\Support\Str::limit($banner->subtitle, 70) }}</small>
                            @if($banner->button_text)
                                <div class="small text-primary mt-1">
                                    <i class="bi bi-link-45deg"></i> {{ $banner->button_text }} &rarr; <code>{{ $banner->button_link }}</code>
                                </div>
                            @endif
                        </td>
                        <td>
                            <span class="adm-pill {{ $banner->bg_theme === 'amber' ? 'adm-pill-amber' : ($banner->bg_theme === 'dark' ? 'adm-pill-muted' : 'adm-pill-success') }}">
                                {{ ucfirst($banner->bg_theme) }}
                            </span>
                        </td>
                        <td>
                            <form action="{{ route('admin.banners.toggle', $banner) }}" method="POST">
                                @csrf @method('PATCH')
                                <button type="submit" class="btn p-0 border-0 bg-transparent">
                                    @if($banner->status)
                                        <span class="adm-pill adm-pill-success">Active</span>
                                    @else
                                        <span class="adm-pill adm-pill-muted">Hidden</span>
                                    @endif
                                </button>
                            </form>
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.banners.edit', $banner) }}" class="btn btn-sm btn-light border" title="Edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('admin.banners.destroy', $banner) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this banner?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-5">
                            No banners added yet. Click <strong>Add New Banner</strong> to create your first home slider slide.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($banners->hasPages())
        <div class="p-3 border-top d-flex justify-content-end">
            {{ $banners->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
