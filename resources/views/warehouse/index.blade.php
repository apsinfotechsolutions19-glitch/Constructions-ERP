@extends('backend.layouts.app')

@section('title', 'Warehouse')

@section('content')
<div class="page-shell">
    @include('shared.flash')
    @forelse ($purchaseOrders as $purchaseOrder)
        <div class="card section-card">
            <div class="card-header"><h5 class="card-title mb-0">{{ $purchaseOrder->po_number }} · {{ $purchaseOrder->project?->project_name }}</h5></div>
            <div class="card-body">
                <form method="POST" action="{{ route('warehouse.store', $purchaseOrder) }}" enctype="multipart/form-data" class="row g-3">
                    @csrf
                    <div class="col-md-3"><label class="form-label">GRN Number</label><input class="form-control" name="grn_number"></div>
                    <div class="col-md-3"><label class="form-label">Received Date</label><input type="date" class="form-control" name="received_date" required></div>
                    <div class="col-md-3"><label class="form-label">Material</label><input class="form-control" name="material_name" required></div>
                    <div class="col-md-3"><label class="form-label">Documents</label><input type="file" class="form-control" name="documents[]" multiple></div>
                    <div class="col-md-4"><label class="form-label">Received Qty</label><input type="number" step="0.01" class="form-control" name="received_quantity" required></div>
                    <div class="col-md-4"><label class="form-label">Accepted Qty</label><input type="number" step="0.01" class="form-control" name="accepted_quantity" required></div>
                    <div class="col-md-4"><label class="form-label">Rejected Qty</label><input type="number" step="0.01" class="form-control" name="rejected_quantity" required></div>
                    <div class="col-12"><label class="form-label">Remarks</label><textarea class="form-control" name="remarks" rows="2"></textarea></div>
                    <div class="col-12 d-flex justify-content-end"><button class="btn btn-primary">Record GRN</button></div>
                </form>
            </div>
        </div>
    @empty
        <div class="card section-card"><div class="card-body"><div class="empty-state">No purchase orders pending warehouse receipt.</div></div></div>
    @endforelse
</div>
@endsection
