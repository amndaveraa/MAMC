<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('parent_courses', function (Blueprint $table) {
            $table->id();

            $table->foreignId('application_version_id')
                ->unique()
                ->constrained('application_versions')
                ->restrictOnDelete();

            $table->string('programme_name');
            $table->string('course_code', 50);
            $table->string('course_name');
            $table->string('accreditation_status', 100);

            $table->decimal('credit_value', 5, 2)
                ->unsigned();

            $table->decimal('total_slt', 8, 2)
                ->unsigned();

            $table->enum('unbundling_model', [
                'credit_based',
                'topic_based',
                'separate_assessment',
            ]);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('parent_courses');
    }
};
