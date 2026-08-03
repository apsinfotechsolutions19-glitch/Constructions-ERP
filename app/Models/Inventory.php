<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Inventory extends Model
{
    use HasFactory;

    protected $table = 'inventory';

    protected $fillable = [
        'project_id',
        'material_name',
        'stock_in',
        'stock_out',
        'balance',
    ];

    protected function casts(): array
    {
        return [
            'stock_in' => 'decimal:2',
            'stock_out' => 'decimal:2',
            'balance' => 'decimal:2',
        ];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }
}
