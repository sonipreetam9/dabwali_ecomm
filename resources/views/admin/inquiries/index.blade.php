@extends('admin.layouts.app')

@section('title', 'Contact Inquiries')
@section('page_title', 'Contact Form Inquiries')

@section('content')
<div class="adm-card">
    <div class="adm-card-header flex-wrap gap-2">
        <form action="{{ route('admin.inquiries.index') }}" method="GET" class="d-flex gap-2">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" style="width: 240px;" placeholder="Search name, phone, subject...">
            <button type="submit" class="btn btn-sm btn-outline-secondary"><i class="bi bi-search"></i></button>
        </form>
        <span class="small text-muted">Total: <strong>{{ $inquiries->total() }}</strong> messages</span>
    </div>

    <div class="table-responsive">
        <table class="table adm-table align-middle mb-0">
            <thead>
                <tr>
                    <th>Sender</th>
                    <th>Subject &amp; Message</th>
                    <th>Date</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($inquiries as $inq)
                    <tr>
                        <td style="min-width: 190px;">
                            <div class="fw-bold">{{ $inq->name }}</div>
                            <div class="small text-muted">{{ $inq->phone }}</div>
                            <div class="small text-muted">{{ $inq->email }}</div>
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $inq->subject ?: 'General Inquiry' }}</div>
                            <div class="small text-muted mt-1">{{ $inq->message }}</div>
                        </td>
                        <td class="small text-muted text-nowrap">{{ $inq->created_at?->format('d M Y, h:i A') }}</td>
                        <td class="text-end text-nowrap">
                            <a href="https://wa.me/91{{ preg_replace('/[^0-9]/', '', $inq->phone) }}?text={{ urlencode('Hello ' . $inq->name . ', thank you for contacting ' . config('shop.name') . '.') }}"
                               target="_blank"
                               class="btn btn-sm btn-success"
                               title="Reply on WhatsApp">
                                <i class="bi bi-whatsapp"></i>
                            </a>
                            <form action="{{ route('admin.inquiries.destroy', $inq) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this inquiry?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted py-5">No contact inquiries found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($inquiries->hasPages())
        <div class="p-3 border-top d-flex justify-content-end">
            {{ $inquiries->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection
