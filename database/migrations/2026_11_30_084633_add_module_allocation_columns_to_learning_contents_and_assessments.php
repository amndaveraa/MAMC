<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('learning_contents', function (Blueprint $table) {
            $table->foreignId('micro_credential_module_id')
                ->nullable()
                ->after('application_version_id')
                ->constrained(
                    table: 'micro_credential_modules',
                    indexName: 'lc_module_foreign'
                )
                ->restrictOnDelete();
        });

        Schema::table('assessments', function (Blueprint $table) {
            $table->foreignId('micro_credential_module_id')
                ->nullable()
                ->after('application_version_id')
                ->constrained(
                    table: 'micro_credential_modules',
                    indexName: 'assessment_module_foreign'
                )
                ->restrictOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('assessments', function (Blueprint $table) {
            $table->dropForeign('assessment_module_foreign');
            $table->dropColumn('micro_credential_module_id');
        });

        Schema::table('learning_contents', function (Blueprint $table) {
            $table->dropForeign('lc_module_foreign');
            $table->dropColumn('micro_credential_module_id');
        });
    }
};
