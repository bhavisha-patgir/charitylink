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
        Schema::create('ngo_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('donation_id')->constrained('donations')->onDelete('cascade');
            $table->foreignId('ngo_id')->constrained('users')->onDelete('cascade');
            $table->enum('request_status', ['requested', 'approved', 'rejected', 'fulfilled', 'cancelled'])->default('requested');
            $table->enum('priority', ['normal', 'urgent', 'emergency'])->default('normal');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ngo_requests');
    }
};
