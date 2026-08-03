<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProjectCompletion extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'final_cost',
        'budget_used',
        'cost_variance',
        'start_date',
        'completion_date',
        'total_duration',
        'project_summary',
        'vendor_summary',
    ];

    protected function casts(): array
    {
        return [
            'final_cost' => 'decimal:2',
            'budget_used' => 'decimal:2',
            'cost_variance' => 'decimal:2',
            'start_date' => 'date',
            'completion_date' => 'date',
        ];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }
}
