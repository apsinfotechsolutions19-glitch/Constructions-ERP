<?php

namespace App\Services;

use App\Models\Budget;
use App\Models\DailyProgressReport;
use App\Models\Expense;
use App\Models\GoodsReceivedNote;
use App\Models\Inventory;
use App\Models\MaterialConsumption;
use App\Models\Milestone;
use App\Models\Project;
use App\Models\ProjectApproval;
use App\Models\ProjectCompletion;
use App\Models\ProjectMaterial;
use App\Models\ProjectRequest;
use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\User;
use App\Notifications\WorkflowStageNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;

class WorkflowService
{
    public function __construct(
        private readonly AuditLogService $auditLogService,
        private readonly AttachmentService $attachmentService,
    ) {
    }

    public function submitProjectRequest(array $payload, User $user, Request $request): Project
    {
        return DB::transaction(function () use ($payload, $user, $request) {
            $project = Project::create([
                'project_number' => $payload['project_number'] ?? ('PRJ-' . now()->format('YmdHis')),
                'project_name' => $payload['project_name'],
                'customer_id' => $payload['customer_id'],
                'site_engineer_id' => $user->id,
                'site_address' => $payload['site_address'] ?? $payload['site_location'],
                'location' => $payload['site_location'],
                'estimated_cost' => $payload['estimated_cost'],
                'start_date' => $payload['start_date'] ?? null,
                'expected_end_date' => $payload['expected_end_date'] ?? null,
                'priority' => $payload['priority'],
                'description' => $payload['description'] ?? null,
                'status' => $payload['draft'] ? Project::STATUS_DRAFT : 'pending_project_manager_approval',
                'current_stage' => $payload['draft'] ? 'site_engineer' : 'project_manager',
                'created_by' => $user->id,
            ]);

            $projectRequest = ProjectRequest::create([
                'project_id' => $project->id,
                'site_engineer_id' => $user->id,
                'site_location' => $payload['site_location'],
                'estimated_cost' => $payload['estimated_cost'],
                'material_requirements' => $payload['material_requirements'] ?? null,
                'remarks' => $payload['remarks'] ?? null,
                'status' => $payload['draft'] ? 'draft' : 'submitted',
                'submitted_at' => $payload['draft'] ? null : now(),
            ]);

            foreach ($payload['materials'] ?? [] as $material) {
                if (blank($material['material'] ?? null)) {
                    continue;
                }

                ProjectMaterial::create([
                    'project_request_id' => $projectRequest->id,
                    'material' => $material['material'],
                    'quantity' => $material['quantity'] ?? 0,
                    'unit' => $material['unit'] ?? 'Nos',
                    'required_date' => $material['required_date'] ?? null,
                    'remarks' => $material['remarks'] ?? null,
                ]);
            }

            if (! empty($payload['attachments'])) {
                $this->attachmentService->storeMany($payload['attachments'], $project, $projectRequest, 'project_documents', $user->id);
            }

            $this->auditLogService->record(
                $project,
                $user,
                $payload['draft'] ? 'project.draft_saved' : 'project.request_submitted',
                'site_engineer',
                $payload['remarks'] ?? null,
                $request->ip(),
                ['status' => $project->status]
            );

            if (! $payload['draft']) {
                $this->notifyStage('project_manager', $project, "Project {$project->project_name} is awaiting your approval.");
            }

            return $project->load('request.materials', 'customer');
        });
    }

    public function processApproval(Project $project, array $payload, User $user, Request $request): Project
    {
        return DB::transaction(function () use ($project, $payload, $user, $request) {
            ProjectApproval::create([
                'project_id' => $project->id,
                'stage' => $payload['stage'],
                'status' => $payload['action'],
                'action_by' => $user->id,
                'remarks' => $payload['remarks'] ?? null,
                'ip_address' => $request->ip(),
                'acted_at' => now(),
            ]);

            $status = $project->status;
            $currentStage = $project->current_stage;

            if ($payload['action'] === 'approved') {
                $map = Project::workflowMap()[$payload['stage']] ?? [];
                $status = $map['approved_status'] ?? $project->status;
                $currentStage = $map['next_stage'] ?? $project->current_stage;
            } elseif ($payload['action'] === 'rejected') {
                $status = Project::STATUS_REJECTED;
            } elseif ($payload['action'] === 'revision') {
                $status = 'revision_requested';
                $currentStage = 'site_engineer';
            }

            $project->update([
                'status' => $status,
                'current_stage' => $currentStage,
                'approved_at' => $payload['action'] === 'approved' && $currentStage === null ? now() : $project->approved_at,
            ]);

            $this->auditLogService->record(
                $project,
                $user,
                'project.workflow_action',
                $payload['stage'],
                $payload['remarks'] ?? null,
                $request->ip(),
                ['action' => $payload['action'], 'status' => $status]
            );

            if ($payload['action'] === 'approved' && $currentStage) {
                $this->notifyStage($currentStage, $project, "Project {$project->project_name} moved to {$currentStage} stage.");
            }

            return $project->refresh();
        });
    }

    public function allocateBudget(Project $project, array $payload, User $user, Request $request): Budget
    {
        $budget = Budget::updateOrCreate(
            ['project_id' => $project->id],
            [
                'budget' => $payload['budget'],
                'advance_amount' => $payload['advance_amount'],
                'expense_head' => $payload['expense_head'],
                'remarks' => $payload['remarks'] ?? null,
                'approved_by' => $user->id,
            ]
        );

        $this->processApproval($project, [
            'stage' => 'finance_manager',
            'action' => 'approved',
            'remarks' => $payload['remarks'] ?? 'Budget approved.',
        ], $user, $request);

        return $budget;
    }

    public function createPurchaseOrder(Project $project, array $payload, User $user): PurchaseOrder
    {
        return DB::transaction(function () use ($project, $payload, $user) {
            $purchaseOrder = PurchaseOrder::create([
                'po_number' => $payload['po_number'] ?? ('PO-' . now()->format('YmdHis')),
                'project_id' => $project->id,
                'vendor_id' => $payload['vendor_id'],
                'status' => $payload['status'] ?? 'pending',
                'sub_total' => $payload['sub_total'],
                'tax_total' => $payload['tax_total'],
                'grand_total' => $payload['grand_total'],
                'order_date' => $payload['order_date'] ?? now()->toDateString(),
                'sent_at' => ! empty($payload['send_po']) ? now() : null,
                'created_by' => $user->id,
            ]);

            foreach ($payload['items'] ?? [] as $item) {
                if (blank($item['item_name'] ?? null)) {
                    continue;
                }

                PurchaseOrderItem::create([
                    'purchase_order_id' => $purchaseOrder->id,
                    'item_name' => $item['item_name'],
                    'quantity' => $item['quantity'] ?? 0,
                    'rate' => $item['rate'] ?? 0,
                    'tax' => $item['tax'] ?? 0,
                    'total' => $item['total'] ?? 0,
                ]);
            }

            $project->update([
                'status' => 'pending_warehouse',
                'current_stage' => 'warehouse_manager',
            ]);

            $this->auditLogService->record(
                $project,
                $user,
                'procurement.po_created',
                'procurement_officer',
                'Purchase order created.',
                null,
                ['po_number' => $purchaseOrder->po_number]
            );

            $this->notifyStage('warehouse_manager', $project, "PO {$purchaseOrder->po_number} is ready for warehouse receipt.");

            return $purchaseOrder->load('items', 'vendor');
        });
    }

    public function recordGrn(Project $project, PurchaseOrder $purchaseOrder, array $payload, User $user, Request $request): GoodsReceivedNote
    {
        return DB::transaction(function () use ($project, $purchaseOrder, $payload, $user, $request) {
            $grn = GoodsReceivedNote::create([
                'grn_number' => $payload['grn_number'] ?? ('GRN-' . now()->format('YmdHis')),
                'purchase_order_id' => $purchaseOrder->id,
                'project_id' => $project->id,
                'received_date' => $payload['received_date'],
                'received_quantity' => $payload['received_quantity'],
                'accepted_quantity' => $payload['accepted_quantity'],
                'rejected_quantity' => $payload['rejected_quantity'],
                'remarks' => $payload['remarks'] ?? null,
                'received_by' => $user->id,
            ]);

            Inventory::updateOrCreate(
                ['project_id' => $project->id, 'material_name' => $payload['material_name']],
                [
                    'stock_in' => $payload['accepted_quantity'],
                    'stock_out' => 0,
                    'balance' => $payload['accepted_quantity'],
                ]
            );

            if (! empty($payload['documents'])) {
                $this->attachmentService->storeMany($payload['documents'], $project, $grn, 'grn_files', $user->id);
            }

            $project->update([
                'status' => 'ready_for_site_execution',
                'current_stage' => 'site_manager',
            ]);

            $this->auditLogService->record(
                $project,
                $user,
                'warehouse.grn_recorded',
                'warehouse_manager',
                $payload['remarks'] ?? null,
                $request->ip(),
                ['grn_number' => $grn->grn_number]
            );

            $this->notifyStage('site_manager', $project, "Project {$project->project_name} is ready for site execution.");

            return $grn;
        });
    }

    public function storeProgress(Project $project, array $payload, User $user): DailyProgressReport
    {
        return DB::transaction(function () use ($project, $payload, $user) {
            $report = DailyProgressReport::create([
                'project_id' => $project->id,
                'report_date' => $payload['report_date'],
                'task' => $payload['task'],
                'completed_percent' => $payload['completed_percent'],
                'remarks' => $payload['remarks'] ?? null,
                'weather' => $payload['weather'] ?? null,
                'labour_count' => $payload['labour_count'] ?? 0,
                'equipment_used' => $payload['equipment_used'] ?? null,
                'daily_expenses' => $payload['daily_expenses'] ?? 0,
                'created_by' => $user->id,
            ]);

            if (($payload['daily_expenses'] ?? 0) > 0) {
                Expense::create([
                    'project_id' => $project->id,
                    'daily_progress_report_id' => $report->id,
                    'expense_head' => $payload['expense_head'] ?? 'Site Expense',
                    'amount' => $payload['daily_expenses'],
                    'expense_date' => $payload['report_date'],
                    'remarks' => $payload['remarks'] ?? null,
                ]);
            }

            foreach ($payload['milestones'] ?? [] as $milestone) {
                if (blank($milestone['title'] ?? null)) {
                    continue;
                }

                Milestone::updateOrCreate(
                    ['project_id' => $project->id, 'title' => $milestone['title']],
                    [
                        'progress_percent' => $milestone['progress_percent'] ?? 0,
                        'target_date' => $milestone['target_date'] ?? null,
                        'completed_date' => ($milestone['progress_percent'] ?? 0) >= 100 ? $payload['report_date'] : null,
                        'status' => ($milestone['progress_percent'] ?? 0) >= 100 ? 'completed' : 'in_progress',
                        'remarks' => $milestone['remarks'] ?? null,
                    ]
                );
            }

            foreach ($payload['consumptions'] ?? [] as $consumption) {
                if (blank($consumption['material_name'] ?? null)) {
                    continue;
                }

                MaterialConsumption::create([
                    'project_id' => $project->id,
                    'material_name' => $consumption['material_name'],
                    'quantity' => $consumption['quantity'] ?? 0,
                    'unit' => $consumption['unit'] ?? null,
                    'consumption_date' => $payload['report_date'],
                    'remarks' => $consumption['remarks'] ?? null,
                ]);
            }

            if (! empty($payload['photos'])) {
                $this->attachmentService->storeMany($payload['photos'], $project, $report, 'site_photos', $user->id);
            }

            if (! empty($payload['videos'])) {
                $this->attachmentService->storeMany($payload['videos'], $project, $report, 'site_videos', $user->id);
            }

            $project->update([
                'status' => Project::STATUS_IN_PROGRESS,
                'current_stage' => 'site_manager',
            ]);

            return $report->load('photos');
        });
    }

    public function completeProject(Project $project, array $payload, User $user, Request $request): ProjectCompletion
    {
        return DB::transaction(function () use ($project, $payload, $user, $request) {
            $startDate = $project->start_date ?? Carbon::parse($payload['start_date'] ?? now());
            $completionDate = Carbon::parse($payload['completion_date']);
            $budgetUsed = (float) $project->expenses()->sum('amount');
            $finalCost = $payload['final_cost'] ?? $budgetUsed;
            $budgetValue = (float) optional($project->budget)->budget;

            $completion = ProjectCompletion::updateOrCreate(
                ['project_id' => $project->id],
                [
                    'final_cost' => $finalCost,
                    'budget_used' => $budgetUsed,
                    'cost_variance' => $finalCost - $budgetValue,
                    'start_date' => $startDate,
                    'completion_date' => $completionDate,
                    'total_duration' => $startDate->diffInDays($completionDate),
                    'project_summary' => $payload['project_summary'] ?? null,
                    'vendor_summary' => $payload['vendor_summary'] ?? null,
                ]
            );

            $project->update([
                'status' => Project::STATUS_COMPLETED,
                'current_stage' => 'project_completion',
                'completed_at' => now(),
            ]);

            $this->auditLogService->record(
                $project,
                $user,
                'project.completed',
                'project_completion',
                $payload['project_summary'] ?? null,
                $request->ip()
            );

            return $completion;
        });
    }

    private function notifyStage(string $roleSlug, Project $project, string $message): void
    {
        $users = User::query()
            ->whereHas('role', fn ($query) => $query->where('slug', $roleSlug))
            ->get();

        if ($users->isNotEmpty()) {
            Notification::send($users, new WorkflowStageNotification($project, $message));
        }
    }
}
