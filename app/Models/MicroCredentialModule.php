<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

#[Fillable([
    'module_code',
    'module_name',
    'description',
    'module_type',
    'slt_hours',
    'sort_order',
])]
class MicroCredentialModule extends Model
{
    protected function casts(): array
    {
        return [
            'slt_hours' => 'decimal:2',
            'sort_order' => 'integer',
        ];
    }

    public function parentCourse(): BelongsTo
    {
        return $this->belongsTo(ParentCourse::class);
    }

    public function learningOutcomes(): BelongsToMany
    {
        return $this->belongsToMany(
            LearningOutcome::class,
            'learning_outcome_micro_credential_module'
        )->withTimestamps();
    }

    public function learningContents(): HasMany
    {
        return $this->hasMany(LearningContent::class);
    }

    public function assessments(): HasMany
    {
        return $this->hasMany(Assessment::class);
    }

    public function learningActivities(): HasManyThrough
    {
        return $this->hasManyThrough(
            LearningActivity::class,
            LearningContent::class,
            'micro_credential_module_id',
            'learning_content_id',
            'id',
            'id'
        );
    }

    public function calculateLearningActivitySlt(): float
    {
        return round(
            (float) $this->learningActivities()
                ->sum('learning_activities.slt_hours'),
            2
        );
    }

    public function calculateAssessmentSlt(): float
    {
        return round(
            (float) $this->assessments()
                ->sum('assessments.slt_hours'),
            2
        );
    }

    public function calculateTotalSlt(): float
    {
        return round(
            $this->calculateLearningActivitySlt()
            + $this->calculateAssessmentSlt(),
            2
        );
    }

    public function calculateSltDifference(): float
    {
        return round(
            (float) $this->slt_hours
            - $this->calculateTotalSlt(),
            2
        );
    }

    public function hasMatchingSlt(): bool
    {
        return $this->exists
            && (
                $this->learningActivities()->exists()
                || $this->assessments()->exists()
            )
            && $this->calculateSltDifference() === 0.0;
    }
}
