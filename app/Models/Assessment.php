<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable([
    'assessment_name',
    'assessment_type',
    'description',
    'weightage',
    'passing_criteria',
    'slt_hours',
    'sort_order',
])]
class Assessment extends Model
{
    protected function casts(): array
    {
        return [
            'weightage' => 'decimal:2',
            'slt_hours' => 'decimal:2',
            'sort_order' => 'integer',
        ];
    }

    public function applicationVersion(): BelongsTo
    {
        return $this->belongsTo(ApplicationVersion::class);
    }

    public function microCredentialModule(): BelongsTo
    {
        return $this->belongsTo(MicroCredentialModule::class);
    }

    public function learningOutcomes(): BelongsToMany
    {
        return $this->belongsToMany(
            LearningOutcome::class,
            'assessment_learning_outcome'
        )->withTimestamps();
    }
}
