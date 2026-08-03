<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DailyProgressReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'report_date',
        'task',
        'completed_percent',
        'remarks',
        'weather',
        'labour_count',
        'equipment_used',
        'daily_expenses',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'report_date' => 'date',
            'daily_expenses' => 'decimal:2',
        ];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function photos(): HasMany
    {
        return $this->hasMany(ProgressPhoto::class);
    }
}
