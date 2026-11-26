<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Parent Course Learning Outcome mapping
        Schema::create('parent_course_outcome_learning_outcome', function (Blueprint $table) {
            $table->foreignId('parent_course_outcome_id')
                ->constrained(
                    table: 'parent_course_outcomes',
                    indexName: 'pcolo_clo_foreign'
                )
                ->restrictOnDelete();

            $table->foreignId('learning_outcome_id')
                ->constrained(
                    table: 'learning_outcomes',
                    indexName: 'pcolo_lo_foreign'
                )
                ->restrictOnDelete();

            $table->timestamps();

            $table->primary([
                'parent_course_outcome_id',
                'learning_outcome_id',
            ], 'pcolo_primary');
        });

        // Micro-Credential Module mapping
        Schema::create('learning_outcome_micro_credential_module', function (Blueprint $table) {
            $table->foreignId('learning_outcome_id')
                ->constrained(
                    table: 'learning_outcomes',
                    indexName: 'lomcm_lo_foreign'
                )
                ->restrictOnDelete();

            $table->foreignId('micro_credential_module_id')
                ->constrained(
                    table: 'micro_credential_modules',
                    indexName: 'lomcm_module_foreign'
                )
                ->restrictOnDelete();

            $table->timestamps();

            $table->primary([
                'learning_outcome_id',
                'micro_credential_module_id',
            ], 'lomcm_primary');
        });

        // Learning Content mapping
        Schema::create('learning_content_learning_outcome', function (Blueprint $table) {
            $table->foreignId('learning_content_id')
                ->constrained(
                    table: 'learning_contents',
                    indexName: 'lclo_content_foreign'
                )
                ->restrictOnDelete();

            $table->foreignId('learning_outcome_id')
                ->constrained(
                    table: 'learning_outcomes',
                    indexName: 'lclo_lo_foreign'
                )
                ->restrictOnDelete();

            $table->timestamps();

            $table->primary([
                'learning_content_id',
                'learning_outcome_id',
            ], 'lclo_primary');
        });

        // Learning Activity mapping
        Schema::create('learning_activity_learning_outcome', function (Blueprint $table) {
            $table->foreignId('learning_activity_id')
                ->constrained(
                    table: 'learning_activities',
                    indexName: 'lalo_activity_foreign'
                )
                ->restrictOnDelete();

            $table->foreignId('learning_outcome_id')
                ->constrained(
                    table: 'learning_outcomes',
                    indexName: 'lalo_lo_foreign'
                )
                ->restrictOnDelete();

            $table->timestamps();

            $table->primary([
                'learning_activity_id',
                'learning_outcome_id',
            ], 'lalo_primary');
        });

        // Assessment mapping
        Schema::create('assessment_learning_outcome', function (Blueprint $table) {
            $table->foreignId('assessment_id')
                ->constrained(
                    table: 'assessments',
                    indexName: 'alo_assessment_foreign'
                )
                ->restrictOnDelete();

            $table->foreignId('learning_outcome_id')
                ->constrained(
                    table: 'learning_outcomes',
                    indexName: 'alo_lo_foreign'
                )
                ->restrictOnDelete();

            $table->timestamps();

            $table->primary([
                'assessment_id',
                'learning_outcome_id',
            ], 'alo_primary');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assessment_learning_outcome');
        Schema::dropIfExists('learning_activity_learning_outcome');
        Schema::dropIfExists('learning_content_learning_outcome');
        Schema::dropIfExists('learning_outcome_micro_credential_module');
        Schema::dropIfExists('parent_course_outcome_learning_outcome');
    }
};
