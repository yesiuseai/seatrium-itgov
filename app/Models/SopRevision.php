<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SopRevision extends Model
{
    protected $fillable = [
        'sop_document_id',
        'version_number',
        'change_summary',
        'revised_by_id',
        'revision_date',
    ];

    protected function casts(): array
    {
        return [
            'revision_date' => 'date',
        ];
    }

    public function document(): BelongsTo
    {
        return $this->belongsTo(SopDocument::class, 'sop_document_id');
    }

    public function reviser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'revised_by_id');
    }
}
