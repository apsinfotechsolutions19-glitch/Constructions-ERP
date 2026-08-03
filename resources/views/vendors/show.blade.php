@extends('backend.layouts.app')

@section('title', 'Vendor Details')

@section('content')
<div class="page-shell">
    <div class="page-hero">
        <span class="hero-kicker"><i class="ti tabler-building-factory-2"></i> {{ $vendor->vendor_code }}</span>
        <h1 class="hero-title">{{ $vendor->company_name }}</h1>
        <p class="hero-text mb-0">{{ $vendor->contact_person }} · {{ $vendor->phone }}</p>
    </div>
    <div class="card section-card">
        <div class="card-header"><h5 class="card-title mb-0">Purchase Orders</h5></div>
        <div class="card-body">
            <div class="table-panel table-responsive">
                <table class="table align-middle">
                    <thead><tr><th>PO</th><th>Project</th><th>Status</th><th>Total</th></tr></thead>
                    <tbody>
                        @forelse ($vendor->purchaseOrders as $po)
                            <tr>
                                <td>{{ $po->po_number }}</td>
                                <td>{{ $po->project?->project_name }}</td>
                                <td>{{ ucfirst($po->status) }}</td>
                                <td>{{ number_format($po->grand_total, 2) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4"><div class="empty-state">No purchase orders linked yet.</div></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
