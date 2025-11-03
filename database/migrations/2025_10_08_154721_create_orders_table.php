<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('buyer_id')->constrained('users');
            $table->foreignId('product_id')->constrained();
            $table->decimal('quantity', 10, 2);
            $table->decimal('original_price_per_unit', 10, 2);
            $table->decimal('negotiated_price_per_unit', 10, 2)->nullable();
            $table->decimal('total_amount', 10, 2);
            $table->enum('status', ['pending', 'negotiating', 'confirmed', 'paid', 'shipped', 'delivered', 'cancelled'])->default('pending');
            $table->timestamps();
            
            $table->index(['status']);
            $table->index(['created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};