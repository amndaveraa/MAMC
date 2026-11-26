<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('learning_outcomes', function (Blueprint $table) {
            $table->id();

            // Related application version
            $table->foreignId('application_version_id')
                ->constrained('application_versions')
                ->restrictOnDelete();

            // Learning outcome identification
            $table->string('outcome_code', 30);

            // Learning outcome statement
            $table->text('description');

            // Display sequence
            $table->unsignedInteger('sort_order')
                ->default(1);

            // Record timestamps
            $table->timestamps();

            // Prevent duplicate outcome codes
            $table->unique([
                'application_version_id',
                'outcome_code',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('learning_outcomes');
    }
};