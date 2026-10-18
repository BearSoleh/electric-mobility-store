<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->string('name', 160);
            $table->string('slug', 180)->unique();
            $table->string('brand', 100)->nullable();
            $table->string('sku', 64)->nullable()->unique();
            $table->string('short_description', 300)->nullable();
            $table->text('description');
            $table->decimal('price', 12, 2);
            $table->decimal('compare_at_price', 12, 2)->nullable();
            $table->unsignedInteger('stock_quantity');
            $table->string('sale_status', 20)->default('standard');
            $table->boolean('is_featured')->default(false)->index();
            $table->boolean('is_active')->default(false)->index();
            $table->boolean('is_demo')->default(true);
            $table->string('demo_key', 64)->nullable()->unique();
            $table->string('main_image_path')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
