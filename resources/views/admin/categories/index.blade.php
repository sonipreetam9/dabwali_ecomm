@extends('admin.layouts.app')

@section('title', 'Categories')
@section('page_title', 'Manage Categories')

@section('content')
<div class="adm-card">
    <div class="adm-card-header flex-wrap gap-2">
        <form action="{{ route('admin.categories.index') }}" method="GET" class="d-flex gap-2">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Search category...">
            <button type="submit" class="btn btn-sm btn-outline-secondary"><i class="bi bi-search"></i></button>
        </form>
        <a href="{{ route('admin.categories.create') }}" class="btn adm-btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Add Category
        </a>
    </div>

    <div class="table-responsive">
        <table class="table adm-table align-middle mb-0">
            <thead>
                <tr>
                    <th>Category</th>
                    <th>Slug</th>
                    <th>Products</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $category)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <img src="{{ $category->image_url }}" alt="{{ $category->name }}" class="adm-thumb-sm">
                                <div>
                                    <div class="fw-bold">{{ $category->name }}</div>
                                    <small class="text-muted">{{ \Illuminate\Support\Str::limit($category->description, 50) }}</small>
                                </div>
                            </div>
                        </td>
                        <td><code>{{ $category->slug }}</code></td>
                        <td><span class="badge bg-light text-dark border">{{ $category->products_count }} Products</span></td>
                        <td>
                            <form action="{{ route('admin.categories.toggle', $category) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn p-0 border-0 bg-transparent">
                                    @if($category->status)
                                        <span class="adm-pill adm-pill-success">Active</span>
                                    @else
                                        <span class="adm-pill adm-pill-muted">Inactive</span>
                                    @endif
                                </button>
                            </form>
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-sm btn-light border" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Delete this category and its products?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-5">No categories found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($categories->hasPages())
        <div class="p-3 border-top d-flex justify-content-end">
            {{ $categories->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
