<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable([
    'outcome_code',
    'description',
    'sort_order',
])]
class LearningOutcome extends Model
{
    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
        ];
    }

    public function applicationVersion(): BelongsTo
    {
        return $this->belongsTo(ApplicationVersion::class);
    }

    public function parentCourseOutcomes(): BelongsToMany
    {
        return $this->belongsToMany(
            ParentCourseOutcome::class,
            'parent_course_outcome_learning_outcome'
        )->withTimestamps();
    }

    public function modules(): BelongsToMany
    {
        return $this->belongsToMany(
            MicroCredentialModule::class,
            'learning_outcome_micro_credential_module'
        )->withTimestamps();
    }

    public function learningContents(): BelongsToMany
    {
        return $this->belongsToMany(
            LearningContent::class,
            'learning_content_learning_outcome'
        )->withTimestamps();
    }

    public function learningActivities(): BelongsToMany
    {
        return $this->belongsToMany(
            LearningActivity::class,
            'learning_activity_learning_outcome'
        )->withTimestamps();
    }

    public function assessments(): BelongsToMany
    {
        return $this->belongsToMany(
            Assessment::class,
            'assessment_learning_outcome'
        )->withTimestamps();
    }
}
