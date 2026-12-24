<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BudgetPlan extends Model
{
    protected $fillable = [
        'budget_code',
        'fiscal_year',
        'asset_id',
        'program_name',
        'budget_type',
        'priority_rank',
        'justification',
        'requested_amount',
        'approved_amount',
        'status',
        'submitted_by_id',
        'approved_by_id',
    ];

    protected function casts(): array
    {
        return [
            'fiscal_year' => 'integer',
            'priority_rank' => 'integer',
            'requested_amount' => 'float',
            'approved_amount' => 'float',
        ];
    }

    public function asset(): BelongsTo
    {
        return $this->belongsTo(ItOtAsset::class, 'asset_id');
    }

    public function submitter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'submitted_by_id');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by_id');
    }
}
