
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('umc_module_details', function (Blueprint $table) {
            $table->id();

            $table->foreignId('application_version_id')
                ->constrained('application_versions')
                ->cascadeOnDelete();

            $table->string('parent_course_code')->nullable();
            $table->string('parent_course_name')->nullable();
            $table->string('module_code')->nullable();
            $table->string('module_name')->nullable();
            $table->decimal('total_slt', 8, 2)->nullable();
            $table->text('remarks')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('umc_module_details');
    }
};
