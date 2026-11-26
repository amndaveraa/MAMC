<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('learning_activities', function (Blueprint $table) {
            $table->id();

            $table->foreignId('learning_content_id')
                ->constrained('learning_contents')
                ->restrictOnDelete();

            $table->string('activity_name');

            $table->string('activity_type', 100);

            $table->text('description')->nullable();

            $table->string('delivery_mode', 50);

            $table->decimal('slt_hours', 8, 2)
                ->unsigned();

            $table->unsignedInteger('sort_order')
                ->default(1);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('learning_activities');
    }
};