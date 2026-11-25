<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('application_status_histories', function (Blueprint $table) {
            $table->id();

            // Related application version
            $table->foreignId('application_version_id')
                ->constrained('application_versions')
                ->restrictOnDelete();

            // User responsible for the status change
            $table->foreignId('changed_by')
                ->constrained('users')
                ->restrictOnDelete();

            // Status change information
            $table->string('previous_status', 30)
                ->nullable();

            $table->string('new_status', 30);

            $table->text('remarks')->nullable();

            $table->timestamp('changed_at')
                ->useCurrent();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('application_status_histories');
    }
};