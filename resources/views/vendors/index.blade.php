@extends('backend.layouts.app')

@section('title', 'Vendors')

@section('content')
<div class="page-shell">
    @include('shared.flash')
    <div class="page-hero">
        <span class="hero-kicker"><i class="ti tabler-truck-delivery"></i> Vendor Module</span>
        <h1 class="hero-title">Procurement vendor base with purchase order visibility.</h1>
        <div class="hero-actions"><a href="{{ route('vendors.create') }}" class="btn btn-primary">Add Vendor</a></div>
    </div>
    <div class="card section-card">
        <div class="card-body">
            <div class="table-panel table-responsive">
                <table class="table align-middle">
                    <thead><tr><th>Vendor</th><th>Contact</th><th>PO Count</th><th>Status</th><th class="text-end">Action</th></tr></thead>
                    <tbody>
                        @forelse ($vendors as $vendor)
                            <tr>
                                <td><span class="table-row-title">{{ $vendor->company_name }}</span><span class="table-row-subtitle">{{ $vendor->vendor_code }}</span></td>
                                <td><span class="table-row-title">{{ $vendor->contact_person }}</span><span class="table-row-subtitle">{{ $vendor->phone }}</span></td>
                                <td><span class="pill">{{ $vendor->purchase_orders_count }} PO(s)</span></td>
                                <td>{{ ucfirst($vendor->status) }}</td>
                                <td class="text-end"><a href="{{ route('vendors.show', $vendor) }}" class="btn btn-sm btn-outline-primary">View</a> <a href="{{ route('vendors.edit', $vendor) }}" class="btn btn-sm btn-outline-secondary">Edit</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="5"><div class="empty-state">No vendors available.</div></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $vendors->links() }}</div>
        </div>
    </div>
</div>
@endsection
