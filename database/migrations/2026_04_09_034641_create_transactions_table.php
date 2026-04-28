<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id('transaction_id');

            // BUYER RELATION
            $table->foreignId('buyer_id')
                ->constrained('users');

            $table->decimal('total_price', 10, 2)->default(0);

            $table->enum('status', ['pending', 'paid', 'failed'])
                ->default('pending');

            $table->timestamp('transaction_date')->useCurrent();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};