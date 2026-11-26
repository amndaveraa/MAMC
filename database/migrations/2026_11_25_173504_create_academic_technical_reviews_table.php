<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('academic_technical_reviews', function (Blueprint $table) {
            $table->id();

            $table->foreignId('application_version_id')
                ->constrained('application_versions')
                ->restrictOnDelete();

            $table->foreignId('reviewed_by')
                ->constrained('users')
                ->restrictOnDelete();

            $table->unsignedInteger('review_round');

            $table->enum('decision', [
                'recommended',
                'revision_required',
                'not_recommended',
            ]);

            $table->text('remarks')->nullable();

            $table->text('required_corrections')
                ->nullable();

            $table->timestamp('reviewed_at')
                ->useCurrent();

            $table->timestamp('released_at')
                ->nullable();

            $table->timestamps();

            $table->unique([
                'application_version_id',
                'review_round',
            ], 'atr_version_round_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists(
            'academic_technical_reviews'
        );
    }
};
