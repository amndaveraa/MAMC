<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOne;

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

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'created_by'
        );
    }

    public function microCredentialType(): BelongsTo
    {
        return $this->belongsTo(
            MicroCredentialType::class
        );
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(
            ApplicationStatusHistory::class
        );
    }

    public function learningOutcomes(): HasMany
    {
        return $this->hasMany(
            LearningOutcome::class
        );
    }

    public function learningContents(): HasMany
    {
        return $this->hasMany(
            LearningContent::class
        );
    }

    public function learningActivities(): HasManyThrough
    {
        return $this->hasManyThrough(
            LearningActivity::class,
            LearningContent::class
        );
    }

    public function assessments(): HasMany
    {
        return $this->hasMany(
            Assessment::class
        );
    }

    public function credentialDetails(): HasMany
    {
        return $this->hasMany(
            CredentialDetail::class
        );
    }

    public function parentCourse(): HasOne
    {
        return $this->hasOne(
            ParentCourse::class
        );
    }

    public function academicTechnicalReviews(): HasMany
    {
        return $this->hasMany(
            AcademicTechnicalReview::class
        );
    }

    public function documentEndorsements(): HasMany
    {
        return $this->hasMany(
            DocumentEndorsement::class
        );
    }

    public function calculateLearningActivitySlt(): float
    {
        return round(
            (float) $this->learningActivities()
                ->sum('slt_hours'),
            2
        );
    }

    public function calculateAssessmentSlt(): float
    {
        return round(
            (float) $this->assessments()
                ->sum('slt_hours'),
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

    public function calculateTotalWeightage(): float
    {
        return round(
            (float) $this->assessments()
                ->sum('weightage'),
            2
        );
    }

    public function getDocumentVersionLabel(): string
    {
        $categoryCode = $this->microCredentialType?->code;

        if (blank($this->version_number)) {
            return 'Not assigned';
        }

        if (blank($categoryCode)) {
            return 'V' . $this->version_number;
        }

        return $categoryCode
            . ' V'
            . $this->version_number;
    }
}
