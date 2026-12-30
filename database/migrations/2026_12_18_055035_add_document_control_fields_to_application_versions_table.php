<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Intentionally empty: effective_date already exists, and the other
        // columns are added safely by the 2026_12_23 migration.
    }

    public function down(): void
    {
        Schema::table('application_versions', function (Blueprint $table) {
            $table->dropColumn([
                'effective_date',
                'change_summary',
                'is_material_change',
                'affected_components',
                'follow_up_action',
            ]);
        });
    }
};