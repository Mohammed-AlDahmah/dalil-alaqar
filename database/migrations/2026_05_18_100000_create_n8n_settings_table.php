<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('n8n_settings', function (Blueprint $table) {
            $table->id();
            $table->string('whatsapp_webhook_url', 2048)->nullable();
            $table->string('in_app_webhook_url', 2048)->nullable();
            $table->text('api_key')->nullable()->comment('Encrypted using Laravel encrypt()');
            $table->boolean('is_enabled')->default(false);
            $table->timestamp('last_tested_at')->nullable();
            $table->enum('last_test_status', ['success', 'failed'])->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('n8n_settings');
    }
};
