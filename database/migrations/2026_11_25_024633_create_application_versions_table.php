<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('application_versions', function (Blueprint $table) {
            $table->id();

            // Parent application
            $table->foreignId('application_id')
                ->constrained('applications')
                ->restrictOnDelete();

            // User responsible for this version
            $table->foreignId('created_by')
                ->constrained('users')
                ->restrictOnDelete();

            // Category recorded for this version
            $table->foreignId('micro_credential_type_id')
                ->constrained('micro_credential_types')
                ->restrictOnDelete();

            // Version identification
            $table->string('version_number', 30);

            $table->string('document_number', 100)
                ->nullable();

            // Proposal information
            $table->enum('proposal_status', [
                'new',
                'revision',
            ])->default('new');

            $table->string('title')->nullable();

            $table->string('faculty_or_ptj')->nullable();

            $table->text('justification')->nullable();

            $table->text('target_group')->nullable();

            $table->string('delivery_mode')->nullable();

            // Student Learning Time in hours
            $table->decimal('total_slt', 8, 2)
                ->nullable();

            // Version change records
            $table->text('changed_components')->nullable();

            $table->text('change_reason')->nullable();

            $table->text('change_implications')->nullable();

            $table->date('effective_date')->nullable();

            // Submission record
            $table->timestamp('submitted_at')->nullable();

            // Formal approval record
            $table->string('approval_authority')->nullable();

            $table->string('approval_reference')->nullable();

            $table->text('approval_decision')->nullable();

            $table->timestamp('approved_at')->nullable();

            $table->timestamps();

            // Prevent duplicate versions
            $table->unique([
                'application_id',
                'version_number',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('application_versions');
    }
};