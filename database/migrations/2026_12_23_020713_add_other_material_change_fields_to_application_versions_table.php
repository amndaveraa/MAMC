<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('application_versions', function (Blueprint $table) {
            if (! Schema::hasColumn('application_versions', 'effective_date')) {
                $table->date('effective_date')->nullable()->after('version_number');
            }

            if (! Schema::hasColumn('application_versions', 'change_summary')) {
                $table->text('change_summary')->nullable()->after('effective_date');
            }

            if (! Schema::hasColumn('application_versions', 'is_material_change')) {
                $table->boolean('is_material_change')->default(false)->after('change_summary');
            }

            if (! Schema::hasColumn('application_versions', 'affected_components')) {
                $table->json('affected_components')->nullable()->after('is_material_change');
            }

            if (! Schema::hasColumn('application_versions', 'affected_components_other')) {
                $table->string('affected_components_other')->nullable()->after('affected_components');
            }

            if (! Schema::hasColumn('application_versions', 'follow_up_action')) {
                $table->string('follow_up_action')->nullable()->after('affected_components_other');
            }

            if (! Schema::hasColumn('application_versions', 'follow_up_action_other')) {
                $table->string('follow_up_action_other')->nullable()->after('follow_up_action');
            }
        });
    }

    public function down(): void
    {
        Schema::table('application_versions', function (Blueprint $table) {
            $columns = [
                'affected_components_other',
                'follow_up_action_other',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('application_versions', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};