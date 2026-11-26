<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('micro_credential_modules', function (Blueprint $table) {
            $table->id();

            $table->foreignId('parent_course_id')
                ->constrained('parent_courses')
                ->restrictOnDelete();

            $table->string('module_code', 50);
            $table->string('module_name');
            $table->text('description')->nullable();

            $table->enum('module_type', [
                'integrated',
                'learning',
                'assessment',
            ]);

            $table->decimal('slt_hours', 8, 2)
                ->unsigned();

            $table->unsignedInteger('sort_order')
                ->default(1);

            $table->timestamps();

            $table->unique([
                'parent_course_id',
                'module_code',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('micro_credential_modules');
    }
};
