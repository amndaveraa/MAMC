<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('review_criteria_results', function (Blueprint $table) {
            $table->id();

            $table->foreignId('academic_technical_review_id')
                ->constrained(
                    table: 'academic_technical_reviews',
                    indexName: 'rcr_review_foreign'
                )
                ->restrictOnDelete();

            $table->string('criterion_code', 100);

            $table->string('criterion_name');

            $table->enum('result', [
                'satisfactory',
                'needs_revision',
                'not_applicable',
            ]);

            $table->text('remarks')->nullable();

            $table->unsignedInteger('sort_order')
                ->default(1);

            $table->timestamps();

            $table->unique([
                'academic_technical_review_id',
                'criterion_code',
            ], 'rcr_review_criterion_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists(
            'review_criteria_results'
        );
    }
};
