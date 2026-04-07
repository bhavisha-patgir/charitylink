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
        Schema::create('distribution_histories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('ngo_id');
            $table->unsignedBigInteger('donation_id')->nullable();
            $table->string('item_name');
            $table->integer('quantity');
            $table->string('distributed_to');
            $table->timestamp('distribution_date')->useCurrent();
            $table->timestamps();

            $table->foreign('ngo_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('donation_id')->references('id')->on('donations')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('distribution_histories');
    }
};
