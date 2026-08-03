<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Project;
use App\Services\WorkflowService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteEngineerController extends Controller
{
    public function __construct(private readonly WorkflowService $workflowService)
    {
    }

    public function index(Request $request): View
    {
        return view('site-engineer.index', [
            'customers' => Customer::orderBy('company_name')->get(),
            'projects' => Project::with('customer')
                ->where('site_engineer_id', $request->user()->id)
                ->latest()
                ->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'project_number' => ['nullable', 'string', 'max:50', 'unique:projects,project_number'],
            'project_name' => ['required', 'string', 'max:255'],
            'customer_id' => ['required', 'exists:customers,id'],
            'site_location' => ['required', 'string', 'max:255'],
            'site_address' => ['nullable', 'string', 'max:500'],
            'estimated_cost' => ['required', 'numeric', 'min:0'],
            'priority' => ['required', 'in:low,medium,high,critical'],
            'description' => ['nullable', 'string'],
            'material_requirements' => ['nullable', 'string'],
            'remarks' => ['nullable', 'string'],
            'attachments.*' => ['nullable', 'file', 'max:5120', 'mimes:pdf,jpg,jpeg,png,doc,docx,xlsx'],
            'materials' => ['array'],
            'materials.*.material' => ['nullable', 'string', 'max:255'],
            'materials.*.quantity' => ['nullable', 'numeric', 'min:0'],
            'materials.*.unit' => ['nullable', 'string', 'max:40'],
            'materials.*.required_date' => ['nullable', 'date'],
            'materials.*.remarks' => ['nullable', 'string'],
            'draft' => ['nullable', 'boolean'],
        ]);

        $project = $this->workflowService->submitProjectRequest($data + [
            'draft' => $request->boolean('draft'),
        ], $request->user(), $request);

        return redirect()->route('projects.show', $project)->with('success', 'Project request saved successfully.');
    }
}
