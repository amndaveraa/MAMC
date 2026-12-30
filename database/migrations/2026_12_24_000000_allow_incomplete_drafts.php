<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // MySQL keeps earlier changes when a migration fails, so check first.
        if (! Schema::hasColumn('application_versions', 'need_evidence_other')) {
            Schema::table('application_versions', function (Blueprint $table) {
                $table->string('need_evidence_other')->nullable()->after('need_evidence');
            });
        }

        // Rebuild the UMC table if it still has the old, wrong columns.
        if (! Schema::hasColumn('umc_module_details', 'parent_program')) {
            if (Schema::hasTable('umc_module_details') && DB::table('umc_module_details')->exists()) {
                throw new RuntimeException('umc_module_details has an old structure but contains data. Back it up first.');
            }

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

        // Drafts may be saved before the UMC module details are complete.
        Schema::table('umc_module_details', function (Blueprint $table) {
            $table->string('parent_program')->nullable()->change();
            $table->string('parent_course_code_name')->nullable()->change();
            $table->string('program_accreditation_status')->nullable()->change();
            $table->decimal('parent_course_credit', 5, 2)->nullable()->change();
            $table->decimal('parent_course_slt', 8, 2)->nullable()->change();
            $table->enum('unbundling_model', ['credit_based', 'topic_based', 'separate_learning_assessment'])->nullable()->change();
            $table->unsignedInteger('module_count')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('application_versions', function (Blueprint $table) {
            $table->dropColumn('need_evidence_other');
        });
    }
};