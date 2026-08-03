<?php

namespace App\Http\Controllers;

use App\Http\Requests\WorkflowActionRequest;
use App\Models\Project;
use App\Services\WorkflowService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectApprovalController extends Controller
{
    public function __construct(private readonly WorkflowService $workflowService)
    {
    }

    public function index(Request $request): View
    {
        $stageMap = [
            'project_manager' => 'pending_project_manager_approval',
            'finance_manager' => 'pending_finance_approval',
            'procurement_officer' => 'pending_procurement',
            'warehouse_manager' => 'pending_warehouse',
        ];

        $stage = $request->user()->role?->slug;
        $status = $stageMap[$stage] ?? 'pending_project_manager_approval';

        return view('approvals.index', [
            'projects' => Project::with('customer', 'siteEngineer')
                ->where('status', $status)
                ->latest()
                ->get(),
            'currentStage' => $stage,
        ]);
    }

    public function update(WorkflowActionRequest $request, Project $project): RedirectResponse
    {
        $this->workflowService->processApproval($project, $request->validated(), $request->user(), $request);

        return back()->with('success', 'Workflow action processed successfully.');
    }
}
