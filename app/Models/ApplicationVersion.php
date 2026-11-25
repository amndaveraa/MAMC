<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'title',
    'faculty_or_ptj',
    'justification',
    'target_group',
    'delivery_mode',
    'changed_components',
    'change_reason',
    'change_implications',
])]
class ApplicationVersion extends Model
{
    protected function casts(): array
    {
        return [
            'total_slt' => 'decimal:2',
            'effective_date' => 'date',
            'submitted_at' => 'datetime',
            'approved_at' => 'datetime',
        ];
    }

    // Parent application
    public function application(): BelongsTo
    {
        return $this->belongsTo(
            Application::class
        );
    }

    // User who created this version
    public function creator(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'created_by'
        );
    }

    // Category recorded for this version
    public function microCredentialType(): BelongsTo
    {
        return $this->belongsTo(
            MicroCredentialType::class
        );
    }

    // Status history
    public function statusHistories(): HasMany
    {
        return $this->hasMany(
            ApplicationStatusHistory::class
        );
    }
}