<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Project extends Model
{
    use HasFactory;

    public const STATUS_DRAFT = 'draft';
    public const STATUS_PENDING_APPROVAL = 'pending_approval';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';
    public const STATUS_IN_PROGRESS = 'in_progress';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_CLOSED = 'closed';

    protected $fillable = [
        'project_number',
        'project_name',
        'customer_id',
        'site_engineer_id',
        'site_manager_id',
        'site_address',
        'location',
        'estimated_cost',
        'start_date',
        'expected_end_date',
        'priority',
        'description',
        'status',
        'current_stage',
        'approved_at',
        'completed_at',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'expected_end_date' => 'date',
            'approved_at' => 'datetime',
            'completed_at' => 'datetime',
            'estimated_cost' => 'decimal:2',
        ];
    }

    public static function workflowMap(): array
    {
        return [
            'site_engineer' => ['approved_status' => 'pending_project_manager_approval', 'next_stage' => 'project_manager'],
            'project_manager' => ['approved_status' => 'pending_finance_approval', 'next_stage' => 'finance_manager'],
            'finance_manager' => ['approved_status' => 'pending_procurement', 'next_stage' => 'procurement_officer'],
            'procurement_officer' => ['approved_status' => 'pending_warehouse', 'next_stage' => 'warehouse_manager'],
            'warehouse_manager' => ['approved_status' => 'ready_for_site_execution', 'next_stage' => 'site_manager'],
            'site_manager' => ['approved_status' => self::STATUS_IN_PROGRESS, 'next_stage' => 'project_completion'],
            'project_completion' => ['approved_status' => self::STATUS_COMPLETED, 'next_stage' => null],
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function siteEngineer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'site_engineer_id');
    }

    public function siteManager(): BelongsTo
    {
        return $this->belongsTo(User::class, 'site_manager_id');
    }

    public function request(): HasOne
    {
        return $this->hasOne(ProjectRequest::class);
    }

    public function approvals(): HasMany
    {
        return $this->hasMany(ProjectApproval::class);
    }

    public function budget(): HasOne
    {
        return $this->hasOne(Budget::class);
    }

    public function purchaseOrders(): HasMany
    {
        return $this->hasMany(PurchaseOrder::class);
    }

    public function grns(): HasMany
    {
        return $this->hasMany(GoodsReceivedNote::class);
    }

    public function inventoryItems(): HasMany
    {
        return $this->hasMany(Inventory::class);
    }

    public function progressReports(): HasMany
    {
        return $this->hasMany(DailyProgressReport::class);
    }

    public function expenses(): HasMany
    {
        return $this->hasMany(Expense::class);
    }

    public function milestones(): HasMany
    {
        return $this->hasMany(Milestone::class);
    }

    public function materialConsumptions(): HasMany
    {
        return $this->hasMany(MaterialConsumption::class);
    }

    public function completion(): HasOne
    {
        return $this->hasOne(ProjectCompletion::class);
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(Attachment::class);
    }

    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class);
    }
}
