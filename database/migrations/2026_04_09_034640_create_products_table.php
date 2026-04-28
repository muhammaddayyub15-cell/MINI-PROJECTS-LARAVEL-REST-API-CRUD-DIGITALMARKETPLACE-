<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id('product_id');

            // RELASI USERS (FIXED)
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // RELASI CATEGORY
            $table->foreignId('category_id')
                ->constrained('product_category');

            $table->string('title', 150);
            $table->text('description')->nullable();

            $table->integer('stocks')->default(0);
            $table->decimal('price', 10, 2);
            $table->string('file_url')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};