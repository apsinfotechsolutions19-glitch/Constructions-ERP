<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Services\WorkflowService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteManagerController extends Controller
{
    public function __construct(private readonly WorkflowService $workflowService)
    {
    }

    public function index(): View
    {
        return view('site-manager.index', [
            'projects' => Project::with('customer', 'progressReports')
                ->whereIn('status', ['ready_for_site_execution', Project::STATUS_IN_PROGRESS])
                ->latest()
                ->get(),
        ]);
    }

    public function store(Request $request, Project $project): RedirectResponse
    {
        $data = $request->validate([
            'report_date' => ['required', 'date'],
            'task' => ['required', 'string', 'max:255'],
            'completed_percent' => ['required', 'integer', 'min:0', 'max:100'],
            'remarks' => ['nullable', 'string'],
            'weather' => ['nullable', 'string', 'max:255'],
            'labour_count' => ['nullable', 'integer', 'min:0'],
            'equipment_used' => ['nullable', 'string', 'max:255'],
            'daily_expenses' => ['nullable', 'numeric', 'min:0'],
            'expense_head' => ['nullable', 'string', 'max:255'],
            'photos.*' => ['nullable', 'file', 'max:5120', 'mimes:jpg,jpeg,png,webp'],
            'videos.*' => ['nullable', 'file', 'max:15360', 'mimes:mp4,mov,avi'],
            'milestones' => ['array'],
            'milestones.*.title' => ['nullable', 'string', 'max:255'],
            'milestones.*.progress_percent' => ['nullable', 'integer', 'min:0', 'max:100'],
            'milestones.*.target_date' => ['nullable', 'date'],
            'milestones.*.remarks' => ['nullable', 'string'],
            'consumptions' => ['array'],
            'consumptions.*.material_name' => ['nullable', 'string', 'max:255'],
            'consumptions.*.quantity' => ['nullable', 'numeric', 'min:0'],
            'consumptions.*.unit' => ['nullable', 'string', 'max:40'],
            'consumptions.*.remarks' => ['nullable', 'string'],
        ]);

        $this->workflowService->storeProgress($project, $data, $request->user());

        return back()->with('success', 'Daily progress report submitted successfully.');
    }
}
