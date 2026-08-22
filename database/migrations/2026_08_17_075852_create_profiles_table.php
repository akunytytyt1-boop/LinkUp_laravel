<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            
            // Basic Info
            $table->string('display_name');
            $table->date('birth_date')->nullable(); // Digunakan untuk kalkulasi umur otomatis
            $table->enum('gender', ['male', 'female'])->nullable();
            $table->enum('search_preference', ['male', 'female', 'both'])->default('both');
            
            // Bio & Location
            $table->text('bio')->nullable();
            $table->string('location_name')->nullable(); // Misal: "Bandung"
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            
            // Optional Verification (Level 13)
            $table->boolean('is_verified')->default(false);
            
            // Profile Ice Breaker (Level 18)
            $table->string('daily_question')->nullable();
            $table->text('daily_answer')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};