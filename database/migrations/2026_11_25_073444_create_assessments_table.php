<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assessments', function (Blueprint $table) {
            $table->id();

            // Related application version
            $table->foreignId('application_version_id')
                ->constrained('application_versions')
                ->restrictOnDelete();

            // Assessment information
            $table->string('assessment_name');

            $table->string('assessment_type', 100);

            $table->text('description')->nullable();

            // Assessment weighting percentage
            $table->decimal('weightage', 5, 2)
                ->unsigned()
                ->nullable();

            // Passing standard or achievement criteria
            $table->text('passing_criteria')->nullable();

            // Assessment Student Learning Time
            $table->decimal('slt_hours', 8, 2)
                ->unsigned();

            // Display sequence
            $table->unsignedInteger('sort_order')
                ->default(1);

            // Record timestamps
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assessments');
    }
};