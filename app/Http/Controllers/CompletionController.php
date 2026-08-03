<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Services\WorkflowService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class CompletionController extends Controller
{
    public function __construct(private readonly WorkflowService $workflowService)
    {
    }

    public function index(): View
    {
        return view('completion.index', [
            'projects' => Project::with('customer', 'budget', 'completion')
                ->whereIn('status', ['in_progress', 'completed'])
                ->latest()
                ->get(),
        ]);
    }

    public function store(Request $request, Project $project): RedirectResponse
    {
        $data = $request->validate([
            'final_cost' => ['nullable', 'numeric', 'min:0'],
            'start_date' => ['nullable', 'date'],
            'completion_date' => ['required', 'date'],
            'project_summary' => ['nullable', 'string'],
            'vendor_summary' => ['nullable', 'string'],
        ]);

        $this->workflowService->completeProject($project, $data, $request->user(), $request);

        return back()->with('success', 'Project completion report generated successfully.');
    }

    public function pdf(Project $project): Response
    {
        $project->load([
            'customer',
            'budget',
            'completion',
            'materialConsumptions',
            'purchaseOrders.vendor',
            'attachments',
            'progressReports',
        ]);

        return Pdf::loadView('completion.pdf', compact('project'))
            ->download("completion-report-{$project->project_number}.pdf");
    }
}
