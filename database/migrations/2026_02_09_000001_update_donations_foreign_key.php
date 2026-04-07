<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            // Drop old foreign key if it exists (might be named by convention)
            try {
                $table->dropForeign(['donor_id']);
            } catch (\Exception $e) {
                // Ignore if not found
            }
            
            // Re-constrain to donors table
            $table->foreign('donor_id')->references('id')->on('donors')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            try {
                $table->dropForeign(['donor_id']);
            } catch (\Exception $e) {}
            
            $table->foreign('donor_id')->references('id')->on('users')->onDelete('cascade');
        });
    }
};
