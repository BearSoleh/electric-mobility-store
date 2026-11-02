<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table): void {
            $table->id();
            $table->string('order_number', 40)->unique();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->char('checkout_key', 36)->unique();
            $table->char('request_fingerprint', 64);
            $table->char('cart_nonce', 36);
            $table->unsignedBigInteger('cart_version');
            $table->string('customer_name', 100);
            $table->string('customer_email', 254);
            $table->string('phone', 25);
            $table->string('shipping_address_line_1', 200);
            $table->string('shipping_address_line_2', 200)->nullable();
            $table->string('city', 100);
            $table->string('state', 100);
            $table->string('postcode', 5);
            $table->string('country', 100)->default('Malaysia');
            $table->char('currency', 3)->default('MYR');
            foreach (['subtotal', 'shipping_fee', 'total'] as $field) {
                $table->decimal($field, 14, 2);
            }
            $table->string('order_status', 20)->default('pending_payment')->index();
            $table->string('payment_status', 20)->default('unpaid');
            $table->string('payment_method', 20)->default('manual_demo');
            $table->boolean('is_demo')->default(true);
            $table->text('notes')->nullable();
            foreach (['stock_deducted_at', 'stock_restored_at', 'confirmed_at', 'processing_at', 'completed_at', 'cancelled_at'] as $field) {
                $table->timestamp($field)->nullable();
            }
            $table->foreignId('status_updated_by')->nullable()->constrained('users')->restrictOnDelete();
            $table->timestamps();
            $table->index(['user_id', 'created_at']);
            $table->index(['order_status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
