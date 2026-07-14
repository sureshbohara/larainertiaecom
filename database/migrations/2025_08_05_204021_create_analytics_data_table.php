<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void{
        Schema::create('analytics_data', function (Blueprint $table) {
            $table->id();
            $table->string('page_url');
            $table->string('browser');
            $table->string('session_id');
            $table->string('ip_address')->default('127.0.0.1')->change();
            $table->timestamps();
        });
    }
  
    public function down(): void
    {
        Schema::dropIfExists('analytics_data');
    }
};
