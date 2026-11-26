<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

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
}
