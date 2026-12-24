<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiskAssessment extends Model
{
    protected $fillable = [
        'risk_code',
        'asset_id',
        'zone',
        'threat_description',
        'likelihood',
        'impact',
        'risk_score',
        'risk_level',
        'mitigation_plan',
        'standard_reference',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'likelihood' => 'integer',
            'impact' => 'integer',
            'risk_score' => 'integer',
        ];
    }

    public function asset(): BelongsTo
    {
        return $this->belongsTo(ItOtAsset::class, 'asset_id');
    }

    public static function levelForScore(int $score): string
    {
        if ($score <= 4) {
            return 'Low';
        }
        if ($score <= 9) {
            return 'Medium';
        }
        if ($score <= 16) {
            return 'High';
        }

        return 'Critical';
    }
}
