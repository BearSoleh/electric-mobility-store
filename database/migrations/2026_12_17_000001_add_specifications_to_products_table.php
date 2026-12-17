<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->unsignedInteger('motor_w')->nullable();
            $table->decimal('max_range_km', 7, 2)->nullable();
            $table->decimal('battery_v', 7, 2)->nullable();
            $table->decimal('battery_ah', 7, 2)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['motor_w', 'max_range_km', 'battery_v', 'battery_ah']);
        });
    }
};
