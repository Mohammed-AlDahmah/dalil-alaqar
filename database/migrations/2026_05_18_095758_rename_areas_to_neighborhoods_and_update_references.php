<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Rename areas → neighborhoods and area_id → neighborhood_id in all referencing tables.
     */
    public function up(): void
    {
        // 1. Drop foreign keys that reference areas table
        Schema::table('properties', function (Blueprint $table) {
            $table->dropForeign(['area_id']);
        });

        // 2. Rename the areas table to neighborhoods
        Schema::rename('areas', 'neighborhoods');

        // 3. Rename area_id column in properties table
        Schema::table('properties', function (Blueprint $table) {
            $table->renameColumn('area_id', 'neighborhood_id');
        });

        // 4. Re-add foreign key constraints
        Schema::table('properties', function (Blueprint $table) {
            $table->foreign('neighborhood_id')->references('id')->on('neighborhoods')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // 1. Drop new foreign keys
        Schema::table('properties', function (Blueprint $table) {
            $table->dropForeign(['neighborhood_id']);
        });

        // 2. Rename columns back
        Schema::table('properties', function (Blueprint $table) {
            $table->renameColumn('neighborhood_id', 'area_id');
        });

        // 3. Rename table back
        Schema::rename('neighborhoods', 'areas');

        // 4. Re-add original foreign keys
        Schema::table('properties', function (Blueprint $table) {
            $table->foreign('area_id')->references('id')->on('areas')->nullOnDelete();
        });
    }
};
