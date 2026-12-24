<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ItOtAsset extends Model
{
    protected $fillable = [
        'asset_code',
        'asset_name',
        'zone',
        'category',
        'location',
        'criticality',
        'purchase_year',
        'eol_date',
        'lifecycle_status',
        'estimated_replacement_cost',
    ];

    protected function casts(): array
    {
        return [
            'eol_date' => 'date',
            'purchase_year' => 'integer',
            'estimated_replacement_cost' => 'float',
        ];
    }

    public function budgetPlans(): HasMany
    {
        return $this->hasMany(BudgetPlan::class, 'asset_id');
    }

    public function risks(): HasMany
    {
        return $this->hasMany(RiskAssessment::class, 'asset_id');
    }
}
