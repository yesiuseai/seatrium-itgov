<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ComplianceAudit extends Model
{
    protected $fillable = [
        'audit_code',
        'audit_type',
        'title',
        'standard_ref',
        'last_execution_date',
        'next_due_date',
        'interval_months',
        'findings_summary',
        'compliance_status',
        'auditor_id',
    ];

    protected function casts(): array
    {
        return [
            'last_execution_date' => 'date',
            'next_due_date' => 'date',
            'interval_months' => 'integer',
        ];
    }

    public function auditor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'auditor_id');
    }
}
