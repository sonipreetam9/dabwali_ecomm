@extends('admin.layouts.app')

@section('title', 'Customers')
@section('page_title', 'Registered Customers')

@section('content')
<div class="adm-card">
    <div class="adm-card-header flex-wrap gap-2">
        <form action="{{ route('admin.users.index') }}" method="GET" class="d-flex gap-2">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" style="width: 240px;" placeholder="Search name, phone, city...">
            <button type="submit" class="btn btn-sm btn-outline-secondary"><i class="bi bi-search"></i></button>
        </form>
        <span class="small text-muted">Total: <strong>{{ $users->total() }}</strong> customers</span>
    </div>

    <div class="table-responsive">
        <table class="table adm-table align-middle mb-0">
            <thead>
                <tr>
                    <th>Customer</th>
                    <th>Phone</th>
                    <th>Address / City</th>
                    <th>Cart Items</th>
                    <th>Joined</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td>
                            <div class="fw-bold">{{ $user->name }}</div>
                            <small class="text-muted">{{ $user->email }}</small>
                        </td>
                        <td>{{ $user->phone }}</td>
                        <td>
                            <div class="small">{{ $user->address ?: '—' }}</div>
                            <small class="text-muted">{{ $user->city }} {{ $user->pincode ? '- ' . $user->pincode : '' }}</small>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border">{{ $user->cart_items_count }} items</span>
                        </td>
                        <td class="small text-muted">{{ $user->created_at?->format('d M Y') }}</td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <a href="https://wa.me/91{{ preg_replace('/[^0-9]/', '', $user->phone) }}" target="_blank" class="btn btn-sm btn-success" title="Message on WhatsApp">
                                    <i class="bi bi-whatsapp"></i>
                                </a>
                                <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Delete this customer account?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-5">No customers registered yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($users->hasPages())
        <div class="p-3 border-top d-flex justify-content-end">
            {{ $users->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
