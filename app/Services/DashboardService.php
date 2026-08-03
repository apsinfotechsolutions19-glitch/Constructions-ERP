<?php

namespace App\Services;

use App\Models\Project;
use App\Repositories\Contracts\ProjectRepositoryInterface;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardService
{
    public function __construct(private readonly ProjectRepositoryInterface $projects)
    {
    }

    public function data(): array
    {
        return [
            'summary' => $this->projects->dashboardSummary(),
            'statusBreakdown' => $this->projects->statusBreakdown(),
            'monthlyProjects' => Project::query()
                ->selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month_key, count(*) as total')
                ->groupByRaw('DATE_FORMAT(created_at, "%Y-%m")')
                ->orderByDesc('month_key')
                ->limit(12)
                ->get()
                ->sortBy('month_key')
                ->values()
                ->each(function (Project $project): void {
                    $project->month = Carbon::createFromFormat('Y-m', $project->month_key)->format('M Y');
                }),
            'costAnalysis' => [
                'budget' => (float) DB::table('budgets')->sum('budget'),
                'spent' => (float) DB::table('expenses')->sum('amount'),
            ],
            'recentApprovals' => DB::table('project_approvals')
                ->join('projects', 'projects.id', '=', 'project_approvals.project_id')
                ->select('projects.project_name', 'project_approvals.stage', 'project_approvals.status', 'project_approvals.acted_at')
                ->latest('project_approvals.acted_at')
                ->limit(8)
                ->get(),
        ];
    }
}
