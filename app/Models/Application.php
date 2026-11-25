<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'micro_credential_type_id',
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
}