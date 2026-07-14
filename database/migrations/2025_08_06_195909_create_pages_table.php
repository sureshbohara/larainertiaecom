<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePagesTable extends Migration
{
    public function up(): void
    {
        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('display_on');
            $table->string('name');
            $table->string('slug')->unique()->index();
            $table->text('excerpt');
            $table->longText('description')->nullable();
            $table->string('image')->nullable();
            $table->integer('order_level')->default(0);
            $table->string('template')->nullable();
            $table->json('feature_list')->nullable();
            $table->json('faqs')->nullable();
            $table->string('meta_keywords')->nullable();
            $table->text('meta_description')->nullable();
            $table->boolean('status')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pages');
    }
}