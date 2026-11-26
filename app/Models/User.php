<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Check whether the user is a Developer.
     */
    public function isDeveloper(): bool
    {
        return $this->role === 'developer';
    }

    /**
     * Check whether the user is a CODL Admin.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Get the applications owned by the Developer.
     */
    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }

    /**
     * Get the application versions created by the user.
     */
    public function applicationVersions(): HasMany
    {
        return $this->hasMany(
            ApplicationVersion::class,
            'created_by'
        );
    }

    /**
     * Get the application status changes performed by the user.
     */
    public function applicationStatusChanges(): HasMany
    {
        return $this->hasMany(
            ApplicationStatusHistory::class,
            'changed_by'
        );
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

        /**
     * Get academic and technical reviews
     * conducted by this user.
     */
    public function academicTechnicalReviews(): HasMany
    {
        return $this->hasMany(
            AcademicTechnicalReview::class,
            'reviewed_by'
        );
    }

        /**
     * Get document endorsements recorded by this user.
     */
    public function recordedDocumentEndorsements(): HasMany
    {
        return $this->hasMany(
            DocumentEndorsement::class,
            'recorded_by'
        );
    }
}