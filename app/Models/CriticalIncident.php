<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CriticalIncident extends Model
{
    protected $fillable = [
        'incident_code',
        'title',
        'incident_category',
        'bssn_severity',
        'affected_zone',
        'chronology',
        'immediate_action',
        'detected_at',
        'escalation_deadline',
        'escalated_at',
        'escalation_status',
        'incident_status',
        'reported_by_id',
        'escalated_by_id',
    ];

    protected function casts(): array
    {
        return [
            'detected_at' => 'datetime',
            'escalation_deadline' => 'datetime',
            'escalated_at' => 'datetime',
        ];
    }

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reported_by_id');
    }

    public function escalator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'escalated_by_id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(IncidentMessage::class, 'incident_id')->orderBy('created_at');
    }
}
