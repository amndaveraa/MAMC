<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AcademicTechnicalReview extends Model
{
    protected function casts(): array
    {
        return [
            'review_round' => 'integer',
            'reviewed_at' => 'datetime',
            'released_at' => 'datetime',
        ];
    }

    public function applicationVersion(): BelongsTo
    {
        return $this->belongsTo(
            ApplicationVersion::class
        );
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'reviewed_by'
        );
    }

    public function criteriaResults(): HasMany
    {
        return $this->hasMany(
            ReviewCriteriaResult::class
        );
    }

    public function isRecommended(): bool
    {
        return $this->decision === 'recommended';
    }

    public function requiresRevision(): bool
    {
        return $this->decision === 'revision_required';
    }

    public function isNotRecommended(): bool
    {
        return $this->decision === 'not_recommended';
    }

    public function isReleased(): bool
    {
        return $this->released_at !== null
            && $this->released_at->lte(now());
    }
}
