<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('parent_course_outcomes', function (Blueprint $table) {
            $table->id();

            $table->foreignId('parent_course_id')
                ->constrained('parent_courses')
                ->restrictOnDelete();

            $table->string('outcome_code', 30);
            $table->text('description');

            $table->unsignedInteger('sort_order')
                ->default(1);

            $table->timestamps();

            $table->unique([
                'parent_course_id',
                'outcome_code',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('parent_course_outcomes');
    }
};
