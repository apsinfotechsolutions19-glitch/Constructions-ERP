<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Vendor;
use App\Services\WorkflowService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProcurementController extends Controller
{
    public function __construct(private readonly WorkflowService $workflowService)
    {
    }

    public function index(): View
    {
        return view('procurement.index', [
            'projects' => Project::with('customer', 'budget')
                ->where('status', 'pending_procurement')
                ->latest()
                ->get(),
            'vendors' => Vendor::orderBy('company_name')->get(),
        ]);
    }

    public function store(Request $request, Project $project): RedirectResponse
    {
        $data = $request->validate([
            'po_number' => ['nullable', 'string', 'max:50', 'unique:purchase_orders,po_number'],
            'vendor_id' => ['required', 'exists:vendors,id'],
            'order_date' => ['nullable', 'date'],
            'status' => ['required', 'in:pending,ordered,delivered'],
            'sub_total' => ['required', 'numeric', 'min:0'],
            'tax_total' => ['required', 'numeric', 'min:0'],
            'grand_total' => ['required', 'numeric', 'min:0'],
            'send_po' => ['nullable', 'boolean'],
            'items' => ['array'],
            'items.*.item_name' => ['nullable', 'string', 'max:255'],
            'items.*.quantity' => ['nullable', 'numeric', 'min:0'],
            'items.*.rate' => ['nullable', 'numeric', 'min:0'],
            'items.*.tax' => ['nullable', 'numeric', 'min:0'],
            'items.*.total' => ['nullable', 'numeric', 'min:0'],
        ]);

        $this->workflowService->createPurchaseOrder($project, $data, $request->user());

        return back()->with('success', 'Purchase order created successfully.');
    }
}
