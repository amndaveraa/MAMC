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
class ParentCourseOutcome extends Model
{
    protected function casts(): array
    {
        return [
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
            'parent_course_outcome_learning_outcome'
        )->withTimestamps();
    }
}
