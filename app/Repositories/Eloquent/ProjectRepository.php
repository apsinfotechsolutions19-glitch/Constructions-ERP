<?php

namespace App\Repositories\Eloquent;

use App\Models\Project;
use App\Repositories\Contracts\ProjectRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ProjectRepository implements ProjectRepositoryInterface
{
    public function paginate(array $filters = []): LengthAwarePaginator
    {
        return Project::query()
            ->with(['customer', 'siteEngineer', 'siteManager', 'budget'])
            ->when($filters['search'] ?? null, function ($query, $search) {
                $query->where(function ($nested) use ($search) {
                    $nested->where('project_number', 'like', "%{$search}%")
                        ->orWhere('project_name', 'like', "%{$search}%")
                        ->orWhere('location', 'like', "%{$search}%");
                });
            })
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->when($filters['stage'] ?? null, fn ($query, $stage) => $query->where('current_stage', $stage))
            ->latest()
            ->paginate(12)
            ->withQueryString();
    }

    public function findFull(Project $project): Project
    {
        return $project->load([
            'customer',
            'siteEngineer',
            'siteManager',
            'request.materials',
            'approvals.actor',
            'budget',
            'purchaseOrders.vendor',
            'purchaseOrders.items',
            'grns',
            'inventoryItems',
            'progressReports.photos',
            'expenses',
            'milestones',
            'materialConsumptions',
            'completion',
            'attachments',
            'auditLogs.user',
        ]);
    }

    public function create(array $data): Project
    {
        return Project::create($data);
    }

    public function update(Project $project, array $data): Project
    {
        $project->update($data);

        return $project->refresh();
    }

    public function delete(Project $project): void
    {
        $project->delete();
    }

    public function dashboardSummary(): array
    {
        return [
            'total_customers' => DB::table('customers')->count(),
            'total_projects' => DB::table('projects')->count(),
            'pending_approvals' => DB::table('projects')->whereIn('status', [
                'pending_project_manager_approval',
                'pending_finance_approval',
                'pending_procurement',
                'pending_warehouse',
            ])->count(),
            'completed_projects' => DB::table('projects')->where('status', Project::STATUS_COMPLETED)->count(),
            'allocated_budget' => (float) DB::table('budgets')->sum('budget'),
            'actual_expenses' => (float) DB::table('expenses')->sum('amount'),
        ];
    }

    public function statusBreakdown(): Collection
    {
        return Project::query()
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');
    }
}
