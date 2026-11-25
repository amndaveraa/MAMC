<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('applications', function (Blueprint $table) {
            $table->id();

            // Application ownership
            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            // Micro-Credential category
            $table->foreignId('micro_credential_type_id')
                ->constrained('micro_credential_types')
                ->restrictOnDelete();

            // Unique application reference
            $table->string('application_number', 50)
                ->unique();

            // Application workflow status
            $table->enum('status', [
                'draft',
                'pending_review',
                'under_review',
                'revision_required',
                'pending_approval',
                'approved',
                'rejected',
            ])->default('draft');

            // Record timestamps
            $table->timestamps();

            // Improve dashboard and filtering queries
            $table->index(['user_id', 'status']);

            $table->index([
                'micro_credential_type_id',
                'status',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};