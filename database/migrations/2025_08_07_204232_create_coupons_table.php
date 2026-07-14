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
        Schema::create('coupons', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('coupon_code')->unique()->index();
            $table->integer('usage_limit')->nullable()->comment('Maximum total uses of the coupon');
            $table->integer('max_uses_per_user')->nullable()->comment('Maximum uses per user');
            $table->enum('discount_type', ['percentage', 'fixed'])->comment('Type of discount: percentage or fixed amount');
            $table->decimal('discount_price', 10, 2)->comment('Discount value (percentage or fixed amount)');
            $table->decimal('min_order_amount', 10, 2)->nullable()->comment('Minimum order amount to apply coupon');
            $table->date('start_date')->nullable()->comment('Coupon validity start date');
            $table->date('exp_date')->comment('Coupon expiration date');
            $table->boolean('status')->default(1)->comment('1: active, 0: inactive');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('coupons');
    }
};