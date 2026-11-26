<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('learning_contents', function (Blueprint $table) {
            $table->id();

            $table->foreignId('application_version_id')
                ->constrained('application_versions')
                ->restrictOnDelete();

            $table->string('topic');

            $table->text('description')->nullable();

            $table->unsignedInteger('sort_order')
                ->default(1);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('learning_contents');
    }
};