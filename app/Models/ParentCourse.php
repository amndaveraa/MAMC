<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'programme_name',
    'course_code',
    'course_name',
    'accreditation_status',
    'credit_value',
    'total_slt',
    'unbundling_model',
])]
class ParentCourse extends Model
{
    protected function casts(): array
    {
        return [
            'credit_value' => 'decimal:2',
            'total_slt' => 'decimal:2',
        ];
    }

    public function applicationVersion(): BelongsTo
    {
        return $this->belongsTo(ApplicationVersion::class);
    }

    public function modules(): HasMany
    {
        return $this->hasMany(MicroCredentialModule::class);
    }

    public function courseOutcomes(): HasMany
    {
        return $this->hasMany(ParentCourseOutcome::class);
    }

    public function calculateModuleSlt(): float
    {
        return round(
            (float) $this->modules()->sum('slt_hours'),
            2
        );
    }

    public function calculateSltDifference(): float
    {
        return round(
            (float) $this->total_slt
            - $this->calculateModuleSlt(),
            2
        );
    }

    public function hasMatchingSlt(): bool
    {
        return $this->modules()->exists()
            && $this->calculateSltDifference() === 0.0;
    }
}
