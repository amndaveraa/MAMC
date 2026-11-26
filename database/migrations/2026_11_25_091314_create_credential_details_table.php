
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('credential_details', function (Blueprint $table) {
            $table->id();

            // Related application version
            $table->foreignId('application_version_id')
                ->constrained('application_versions')
                ->restrictOnDelete();

            // Credential awarded
            $table->enum('credential_type', [
                'digital_badge',
                'certificate',
                'digital_credential',
            ]);

            // Achievement level
            $table->enum('achievement_level', [
                'learning_module',
                'entire_micro_credential',
            ]);

            $table->timestamps();

            // Prevent duplicate credential types
            $table->unique([
                'application_version_id',
                'credential_type',
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('credential_details');
    }
};
