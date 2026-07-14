<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Create brands table
        Schema::create('brands', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('slug')->nullable()->unique()->index();
            $table->text('excerpt')->nullable();
            $table->string('image')->nullable();
            $table->string('font_icon')->nullable();
            $table->unsignedInteger('order_level')->default(0)->index();
            $table->string('display_on')->nullable();
            $table->text('meta_keywords')->nullable();
            $table->text('meta_description')->nullable();
            $table->boolean('status')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('admins')->onDelete('set null');
            $table->foreignId('updated_by')->nullable()->constrained('admins')->onDelete('set null');
            $table->timestamps();
        });

        // Create categories table
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parent_id')->nullable()->constrained('categories')->onDelete('cascade');
            $table->string('name');
            $table->string('slug')->nullable()->unique()->index();
            $table->text('excerpt')->nullable();
            $table->string('image')->nullable();
            $table->string('font_icon')->nullable();
            $table->unsignedInteger('order_level')->default(0)->index();
            $table->string('display_on')->nullable();
            $table->text('meta_keywords')->nullable();
            $table->text('meta_description')->nullable();
            $table->boolean('status')->default(true);
            $table->enum('category_type', ['product', 'service','blogs','default'])->default('default');
            $table->foreignId('created_by')->nullable()->constrained('admins')->onDelete('set null');
            $table->foreignId('updated_by')->nullable()->constrained('admins')->onDelete('set null');
            $table->timestamps();
        });

        // Create products table
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('excerpt');
            $table->text('description')->nullable();
            $table->foreignId('category_id')->nullable()->constrained('categories')->onDelete('set null');
            $table->foreignId('brand_id')->nullable()->constrained('brands')->onDelete('set null');
            $table->foreignId('tax_id')->nullable()->constrained('taxes')->onDelete('set null');

            $table->string('slug')->nullable()->index();
            $table->string('sku')->nullable()->index();

            $table->string('image')->nullable();
            $table->json('gallery')->nullable();
            $table->json('faqs')->nullable();
            $table->json('specifications')->nullable();
            $table->string('video_link')->nullable();

            $table->decimal('previous_price', 10, 2)->nullable();
            $table->decimal('sales_price', 10, 2)->nullable();

            $table->unsignedInteger('stock')->default(0);
            $table->unsignedInteger('view_count')->default(0)->index();
            $table->enum('type', ['Travel Size','Eau De Parfum','Eau De Toilette','Deodorant','Pure Perfume'])->default('Travel Size');
            $table->enum('gender', ['Women', 'Men','Unisex'])->default('Women');
            $table->enum('is_section', ['Best Selling','New Arrivals','Default'])->default('Default');
            $table->boolean('status')->default(true);

            $table->text('meta_keywords')->nullable();
            $table->text('meta_description')->nullable();

            $table->foreignId('created_by')->nullable()->constrained('admins')->onDelete('set null');
            $table->foreignId('updated_by')->nullable()->constrained('admins')->onDelete('set null');
            $table->timestamps();
        });

        Schema::create('product_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null'); 
            $table->string('reviewer_name')->nullable();
            $table->tinyInteger('rating');
            $table->text('review_text');
            $table->boolean('status')->default(false);
            $table->timestamps();
        });

        // Free Gift Promotion Rules
        Schema::create('promotion_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade'); 
            $table->foreignId('free_product_id')->constrained('products')->onDelete('cascade'); 
            $table->unsignedInteger('buy_qty');
            $table->unsignedInteger('free_qty')->default(1);
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('product_variants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->string('sku')->nullable();
            $table->decimal('price', 10, 2);
            $table->unsignedInteger('stock')->default(0);
            $table->boolean('is_default')->default(false);
            $table->timestamps();
        });



    }
    public function down(): void
    {
        Schema::dropIfExists('product_variants');
        Schema::dropIfExists('promotion_rules');
        Schema::dropIfExists('products');
        Schema::dropIfExists('product_reviews');
        Schema::dropIfExists('categories');
        Schema::dropIfExists('brands');
    }
};