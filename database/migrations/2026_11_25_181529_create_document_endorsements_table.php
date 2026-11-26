<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('document_endorsements', function (Blueprint $table) {
            $table->id();

            $table->foreignId('application_version_id')
                ->constrained('application_versions')
                ->restrictOnDelete();

            $table->foreignId('recorded_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->enum('endorsement_type', [
                'developer_declaration',
                'review_endorsement',
                'approval_endorsement',
            ]);

            $table->string('signatory_name');

            $table->string('signatory_designation')
                ->nullable();

            $table->enum('signature_method', [
                'authenticated_confirmation',
                'signed_document',
            ]);

            $table->text('endorsement_statement');

            $table->string('signature_path')
                ->nullable();

            $table->timestamp('endorsed_at');

            $table->timestamps();

            $table->index([
                'application_version_id',
                'endorsement_type',
            ], 'de_version_type_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists(
            'document_endorsements'
        );
    }
};
