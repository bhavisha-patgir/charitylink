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
        // Add indexes for frequently queried columns in reports
        Schema::table('donations', function (Blueprint $table) {
            $table->index('resource_type');
            $table->index('donation_status');
            $table->index('city');
        });

        Schema::table('ngo_requests', function (Blueprint $table) {
            $table->index('request_status');
        });

        Schema::table('tasks', function (Blueprint $table) {
            $table->index('task_status');
        });
        
        Schema::table('users', function (Blueprint $table) {
            $table->index('role');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('donations', function (Blueprint $table) {
            $table->dropIndex(['resource_type']);
            $table->dropIndex(['donation_status']);
            $table->dropIndex(['city']);
        });

        Schema::table('ngo_requests', function (Blueprint $table) {
            $table->dropIndex(['request_status']);
        });

        Schema::table('tasks', function (Blueprint $table) {
            $table->dropIndex(['task_status']);
        });
        
        Schema::table('users', function (Blueprint $table) {
             $table->dropIndex(['role']);
        });
    }
};
