@extends('backend.layouts.app')

@section('title', 'Procurement')

@section('content')
<div class="page-shell">
    @include('shared.flash')
    @forelse ($projects as $project)
        <div class="card section-card">
            <div class="card-header"><h5 class="card-title mb-0">{{ $project->project_name }} · PO Setup</h5></div>
            <div class="card-body">
                <form method="POST" action="{{ route('procurement.store', $project) }}">
                    @csrf
                    <input type="hidden" name="status" value="pending">
                    <div class="row g-3">
                        <div class="col-md-3"><label class="form-label">PO Number</label><input class="form-control" name="po_number"></div>
                        <div class="col-md-3"><label class="form-label">Vendor</label><select class="form-select" name="vendor_id" required><option value="">Select</option>@foreach($vendors as $vendor)<option value="{{ $vendor->id }}">{{ $vendor->company_name }}</option>@endforeach</select></div>
                        <div class="col-md-2"><label class="form-label">Sub Total</label><input type="number" step="0.01" class="form-control" name="sub_total" required></div>
                        <div class="col-md-2"><label class="form-label">Tax</label><input type="number" step="0.01" class="form-control" name="tax_total" required></div>
                        <div class="col-md-2"><label class="form-label">Grand Total</label><input type="number" step="0.01" class="form-control" name="grand_total" required></div>
                        <div class="col-md-4"><label class="form-label">Item 1</label><input class="form-control" name="items[0][item_name]"></div>
                        <div class="col-md-2"><label class="form-label">Qty</label><input type="number" step="0.01" class="form-control" name="items[0][quantity]"></div>
                        <div class="col-md-2"><label class="form-label">Rate</label><input type="number" step="0.01" class="form-control" name="items[0][rate]"></div>
                        <div class="col-md-2"><label class="form-label">Tax</label><input type="number" step="0.01" class="form-control" name="items[0][tax]"></div>
                        <div class="col-md-2"><label class="form-label">Total</label><input type="number" step="0.01" class="form-control" name="items[0][total]"></div>
                    </div>
                    <div class="mt-4 d-flex justify-content-end"><button class="btn btn-primary">Create Purchase Order</button></div>
                </form>
            </div>
        </div>
    @empty
        <div class="card section-card"><div class="card-body"><div class="empty-state">No projects are waiting for procurement.</div></div></div>
    @endforelse
</div>
@endsection
