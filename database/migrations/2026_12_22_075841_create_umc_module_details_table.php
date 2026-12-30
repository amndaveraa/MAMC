<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('umc_module_details', 'parent_program')) {
            return;
        }

        // Replace the earlier table, which had the wrong columns.
        Schema::dropIfExists('umc_module_details');

        Schema::create('umc_module_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_version_id')
                ->constrained('application_versions')
                ->cascadeOnDelete();
            $table->unique('application_version_id');

            $table->string('parent_program');
            $table->string('parent_course_code_name');
            $table->string('program_accreditation_status');
            $table->decimal('parent_course_credit', 5, 2);
            $table->decimal('parent_course_slt', 8, 2);
            $table->enum('unbundling_model', [
                'credit_based',
                'topic_based',
                'separate_learning_assessment',
            ]);
            $table->unsignedInteger('module_count');
            $table->boolean('slt_alignment_confirmed')->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('umc_module_details');
    }
};