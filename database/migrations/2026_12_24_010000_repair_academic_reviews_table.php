<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('academic_reviews', 'application_id')) {
            return;
        }

        // Never discard saved reviews.
        if (Schema::hasTable('academic_reviews') && DB::table('academic_reviews')->exists()) {
            throw new RuntimeException('academic_reviews has an old structure but contains data. Back it up before changing it.');
        }

        Schema::dropIfExists('academic_reviews');

        Schema::create('academic_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_id')
                ->constrained('applications')
                ->cascadeOnDelete();
            $table->foreignId('reviewer_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('reviewer_name_position');
            $table->enum('decision', ['support', 'revise', 'not_support']);
            $table->date('review_date');
            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }
};
