<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SopDocument extends Model
{
    protected $fillable = [
        'sop_code',
        'doc_number',
        'title',
        'cobit_domain',
        'cobit_processes',
        'external_standards',
        'objective',
        'operational_steps',
        'version',
        'effective_date',
        'created_by_id',
        'reviewed_by_id',
        'reviewed_at',
        'approved_by_id',
        'approved_at',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'operational_steps' => 'array',
            'effective_date' => 'date',
            'reviewed_at' => 'datetime',
            'approved_at' => 'datetime',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_id');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by_id');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by_id');
    }

    public function revisions(): HasMany
    {
        return $this->hasMany(SopRevision::class, 'sop_document_id')->orderBy('revision_date', 'desc');
    }
}
