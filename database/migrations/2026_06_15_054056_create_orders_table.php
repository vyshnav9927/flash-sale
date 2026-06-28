<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /*
     * Order Status (status)
     *  0 = pending
     *  1 = confirmed
     *  2 = processing
     *  3 = shipped
     *  4 = delivered
     *  5 = cancelled
     *  6 = refunded
     *
     * Payment Status (payment_status)
     *  0 = unpaid
     *  1 = paid
     *  2 = partially_refunded
     *  3 = refunded
     */

    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique()->comment('e.g. ORD-2024-000001');

            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();

            // ─── Status ───────────────────────────────────────────────────────
            $table->tinyInteger('status')->unsigned()->default(0)
                ->comment('0=pending, 1=confirmed, 2=processing, 3=shipped, 4=delivered, 5=cancelled, 6=refunded');

            $table->tinyInteger('payment_status')->unsigned()->default(0)
                ->comment('0=unpaid, 1=paid, 2=partially_refunded, 3=refunded');

            $table->string('payment_method')->nullable()->comment('e.g. stripe, paypal, cod');

            // ─── Amounts ──────────────────────────────────────────────────────
            $table->decimal('subtotal', 10, 2);
            $table->decimal('discount', 10, 2)->default(0);
            $table->decimal('shipping_charge', 10, 2)->default(0);
            $table->decimal('tax', 10, 2)->default(0);
            $table->decimal('total', 10, 2);

            // ─── Shipping address ─────────────────────────────────────────────
            $table->string('shipping_name');
            $table->string('shipping_email');
            $table->string('shipping_phone')->nullable();
            $table->string('shipping_address');
            $table->string('shipping_city');
            $table->string('shipping_state')->nullable();
            $table->string('shipping_postal_code');
            $table->string('shipping_country');

            // ─── Extra ────────────────────────────────────────────────────────
            $table->string('coupon_code')->nullable();
            $table->text('notes')->nullable();
            $table->timestamp('shipped_at')->nullable();
            $table->timestamp('delivered_at')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();

            // Snapshot of product at time of order
            $table->string('product_name');
            $table->string('product_sku')->nullable();
            $table->decimal('unit_price', 10, 2);
            $table->unsignedInteger('quantity');
            $table->decimal('subtotal', 10, 2)->comment('unit_price x quantity');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
    }
};