<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'code',
    'name',
    'description',
    'colour',
    'is_active',
])]
class MicroCredentialType extends Model
{
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    // Applications under this category
    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }

    // Application versions under this category
    public function applicationVersions(): HasMany
    {
        return $this->hasMany(ApplicationVersion::class);
    }
}