<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RfcRequest extends Model
{
    protected $fillable = [
        'rfc_number',
        'title',
        'system_zone',
        'description',
        'yard_operational_impact',
        'risk_level',
        'submission_date',
        'planned_execution_date',
        'lead_time_days',
        'is_h3_compliant',
        'rollback_plan',
        'rollback_duration_minutes',
        'is_rollback_valid',
        'maintenance_window',
        'status',
        'review_notes',
        'requested_by_id',
        'approved_by_id',
        'approved_at',
    ];

    protected function casts(): array
    {
        return [
            'submission_date' => 'date',
            'planned_execution_date' => 'date',
            'lead_time_days' => 'integer',
            'is_h3_compliant' => 'boolean',
            'rollback_duration_minutes' => 'integer',
            'is_rollback_valid' => 'boolean',
            'approved_at' => 'datetime',
        ];
    }

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by_id');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by_id');
    }
}
