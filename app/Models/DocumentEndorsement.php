<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DocumentEndorsement extends Model
{
    protected function casts(): array
    {
        return [
            'endorsed_at' => 'datetime',
        ];
    }

    public function applicationVersion(): BelongsTo
    {
        return $this->belongsTo(
            ApplicationVersion::class
        );
    }

    public function recordedBy(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'recorded_by'
        );
    }

    public function isDeveloperDeclaration(): bool
    {
        return $this->endorsement_type
            === 'developer_declaration';
    }

    public function isReviewEndorsement(): bool
    {
        return $this->endorsement_type
            === 'review_endorsement';
    }

    public function isApprovalEndorsement(): bool
    {
        return $this->endorsement_type
            === 'approval_endorsement';
    }

    public function usesAuthenticatedConfirmation(): bool
    {
        return $this->signature_method
            === 'authenticated_confirmation';
    }

    public function usesSignedDocument(): bool
    {
        return $this->signature_method
            === 'signed_document';
    }

    public function hasSignatureDocument(): bool
    {
        return filled($this->signature_path);
    }
}
