<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->enum('role', ['farmer', 'buyer', 'admin'])->default('buyer');
            $table->enum('kyc_status', ['pending', 'verified', 'rejected'])->default('pending');
            $table->string('phone')->nullable();
            $table->text('address')->nullable();
            $table->enum('language_preference', ['si', 'ta', 'en'])->default('en');
            $table->rememberToken();
            $table->timestamps();
            
            // Indexes
            $table->index(['role']);
            $table->index(['kyc_status']);
            $table->index(['created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};