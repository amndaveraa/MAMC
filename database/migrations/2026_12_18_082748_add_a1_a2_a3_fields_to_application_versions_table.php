<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('application_versions', function (Blueprint $table) {
            // A1 - Missing Basic Offering Information
            $table->string('coordinator_name')->nullable()->after('faculty_or_ptj');
            $table->string('discipline')->nullable()->after('coordinator_name');
            $table->string('delivery_language')->nullable()->after('delivery_mode');
            $table->string('proposed_offering_period')->nullable()->after('delivery_language');

            // A2 - Split Basis & Justification
            $table->json('need_evidence')->nullable()->after('justification');
            $table->text('added_value')->nullable()->after('need_evidence');

            // A3 - Category Determination Justification
            $table->text('category_justification')->nullable()->after('added_value');
        });
    }

    public function down(): void
    {
        Schema::table('application_versions', function (Blueprint $table) {
            $table->dropColumn([
                'coordinator_name',
                'discipline',
                'delivery_language',
                'proposed_offering_period',
                'need_evidence',
                'added_value',
                'category_justification',
            ]);
        });
    }
};