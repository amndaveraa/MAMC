<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'user_id',
    'micro_credential_type_id',
    'application_number',
    'status',
])]
class Application extends Model
{
    // Developer who owns the application
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Micro-Credential category
    public function microCredentialType(): BelongsTo
    {
        return $this->belongsTo(
            MicroCredentialType::class
        );
    }

    // Application versions
    public function versions(): HasMany
    {
        return $this->hasMany(
            ApplicationVersion::class
        );
    }

    // Academic reviews
    public function academicReviews(): HasMany
    {
    return $this->hasMany(
        AcademicReview::class)->latest('id');
    }

    protected static function booted(): void
    {
        static::updated(function (self $application) {
            if ($application->wasChanged('status')) {
                \App\Support\StatusLog::record($application, $application->versions()->latest('id')->value('id'), $application->getPrevious()['status'] ?? null, true);
            }
        });
    }
}