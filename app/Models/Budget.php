<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Budget extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'budget',
        'advance_amount',
        'expense_head',
        'remarks',
        'approved_by',
    ];

    protected function casts(): array
    {
        return [
            'budget' => 'decimal:2',
            'advance_amount' => 'decimal:2',
        ];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }
}
