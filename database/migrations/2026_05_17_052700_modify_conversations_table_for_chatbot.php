<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Modify type enum to add 'whatsapp' and 'in_app_chat' values
        DB::statement("ALTER TABLE conversations MODIFY COLUMN type ENUM('guest_office', 'office_admin', 'whatsapp', 'in_app_chat') DEFAULT 'guest_office'");

        Schema::table('conversations', function (Blueprint $table) {
            // Add session_id column after guest_email
            $table->string('session_id', 64)->nullable()->after('guest_email');

            // Add composite index for phone + office + type + status lookups
            $table->index(['guest_phone', 'office_id', 'type', 'status'], 'idx_guest_phone_office_type');

            // Add index for session_id lookups
            $table->index('session_id', 'idx_session_id');
        });
    }

    public function down(): void
    {
        Schema::table('conversations', function (Blueprint $table) {
            $table->dropIndex('idx_session_id');
            $table->dropIndex('idx_guest_phone_office_type');
            $table->dropColumn('session_id');
        });

        // Revert type enum to original values
        DB::statement("ALTER TABLE conversations MODIFY COLUMN type ENUM('guest_office', 'office_admin') DEFAULT 'guest_office'");
    }
};
