<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReviewCriteriaResult extends Model
{
    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
        ];
    }

    public function academicTechnicalReview(): BelongsTo
    {
        return $this->belongsTo(
            AcademicTechnicalReview::class
        );
    }

    public function isSatisfactory(): bool
    {
        return $this->result === 'satisfactory';
    }

    public function requiresRevision(): bool
    {
        return $this->result === 'needs_revision';
    }

    public function isNotApplicable(): bool
    {
        return $this->result === 'not_applicable';
    }
}
