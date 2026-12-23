<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CredentialDetail extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'application_version_id',
        'credential_type',
        'achievement_level',
    ];

    /**
     * Get the application version associated with this credential.
     */
    public function applicationVersion(): BelongsTo
    {
        return $this->belongsTo(
            ApplicationVersion::class,
            'application_version_id'
        );
    }
}
