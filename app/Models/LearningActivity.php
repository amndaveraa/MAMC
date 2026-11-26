<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable([
    'activity_name',
    'activity_type',
    'description',
    'delivery_mode',
    'slt_hours',
    'sort_order',
])]
class LearningActivity extends Model
{
    protected function casts(): array
    {
        return [
            'slt_hours' => 'decimal:2',
            'sort_order' => 'integer',
        ];
    }

    public function learningContent(): BelongsTo
    {
        return $this->belongsTo(LearningContent::class);
    }

    public function learningOutcomes(): BelongsToMany
    {
        return $this->belongsToMany(
            LearningOutcome::class,
            'learning_activity_learning_outcome'
        )->withTimestamps();
    }
}
