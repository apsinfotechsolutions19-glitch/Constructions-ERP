<?php

namespace App\Http\Controllers;

use App\Models\PurchaseOrder;
use App\Services\WorkflowService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WarehouseController extends Controller
{
    public function __construct(private readonly WorkflowService $workflowService)
    {
    }

    public function index(): View
    {
        return view('warehouse.index', [
            'purchaseOrders' => PurchaseOrder::with('project.customer', 'vendor', 'items')
                ->where('status', '!=', 'delivered')
                ->latest()
                ->get(),
        ]);
    }

    public function store(Request $request, PurchaseOrder $purchaseOrder): RedirectResponse
    {
        $data = $request->validate([
            'grn_number' => ['nullable', 'string', 'max:50', 'unique:goods_received_notes,grn_number'],
            'received_date' => ['required', 'date'],
            'material_name' => ['required', 'string', 'max:255'],
            'received_quantity' => ['required', 'numeric', 'min:0'],
            'accepted_quantity' => ['required', 'numeric', 'min:0'],
            'rejected_quantity' => ['required', 'numeric', 'min:0'],
            'remarks' => ['nullable', 'string'],
            'documents.*' => ['nullable', 'file', 'max:5120', 'mimes:pdf,jpg,jpeg,png,doc,docx'],
        ]);

        $this->workflowService->recordGrn($purchaseOrder->project, $purchaseOrder, $data, $request->user(), $request);
        $purchaseOrder->update(['status' => 'delivered']);

        return back()->with('success', 'GRN recorded successfully.');
    }
}
