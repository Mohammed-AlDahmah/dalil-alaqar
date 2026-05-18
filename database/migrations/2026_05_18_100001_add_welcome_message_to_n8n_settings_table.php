<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('n8n_settings', function (Blueprint $table) {
            $table->text('welcome_message')->nullable()->after('is_enabled');
        });
    }

    public function down(): void
    {
        Schema::table('n8n_settings', function (Blueprint $table) {
            $table->dropColumn('welcome_message');
        });
    }
};
