<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('likes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('from_user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('to_user_id')->constrained('users')->cascadeOnDelete();
            
            // enum untuk tipe interaksi: 'like', 'pass', atau 'superlike'
            $table->enum('type', ['like', 'pass', 'superlike'])->default('like');
            
            $table->timestamps();

            // Mencegah pengguna melakukan aksi berkali-kali ke orang yang sama
            $table->unique(['from_user_id', 'to_user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('likes');
    }
};