<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('forecasts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->float('demand_index', 8, 2);
            $table->json('weather_data');
            $table->date('prediction_date');
            $table->timestamps();
            
            $table->index(['prediction_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('forecasts');
    }
};