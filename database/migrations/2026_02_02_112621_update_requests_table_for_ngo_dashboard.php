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
        Schema::table('requests', function (Blueprint $table) {
            if (!Schema::hasColumn('requests', 'delivery_address')) {
                $table->text('delivery_address')->nullable()->after('quantity_needed');
            }
            if (!Schema::hasColumn('requests', 'city')) {
                $table->string('city')->nullable()->after('delivery_address');
            }
            if (!Schema::hasColumn('requests', 'priority')) {
                $table->enum('priority', ['low', 'medium', 'high'])->default('medium')->after('city');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('requests', function (Blueprint $table) {
            $table->dropColumn(['delivery_address', 'city', 'priority']);
        });
    }
};
