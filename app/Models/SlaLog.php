<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SlaLog extends Model
{
    protected $fillable = [
        'evaluation_week',
        'evaluation_date',
        'uptime_percentage',
        'p1_response_minutes',
        'backup_success_percentage',
        'total_tickets',
        'resolved_tickets',
        'is_uptime_compliant',
        'is_response_compliant',
        'is_backup_compliant',
        'overall_status',
        'personnel_evaluation_notes',
        'evaluated_by_id',
    ];

    protected function casts(): array
    {
        return [
            'evaluation_date' => 'date',
            'uptime_percentage' => 'float',
            'p1_response_minutes' => 'integer',
            'backup_success_percentage' => 'float',
            'total_tickets' => 'integer',
            'resolved_tickets' => 'integer',
            'is_uptime_compliant' => 'boolean',
            'is_response_compliant' => 'boolean',
            'is_backup_compliant' => 'boolean',
        ];
    }

    public function evaluator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'evaluated_by_id');
    }
}
