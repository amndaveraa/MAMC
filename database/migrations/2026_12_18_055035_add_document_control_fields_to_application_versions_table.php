<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('application_versions', function (Blueprint $table) {
            $table->date('effective_date')->nullable()->after('version_number');
            $table->text('change_summary')->nullable()->after('effective_date');
            $table->boolean('is_material_change')->default(false)->after('change_summary');
            $table->json('affected_components')->nullable()->after('is_material_change');
            $table->string('follow_up_action')->nullable()->after('affected_components');
        });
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