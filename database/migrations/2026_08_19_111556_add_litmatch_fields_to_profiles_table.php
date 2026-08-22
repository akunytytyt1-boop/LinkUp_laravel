<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            // Cek dulu apakah kolom 'age' belum ada, baru buat
            if (!Schema::hasColumn('profiles', 'age')) {
                $table->integer('age')->nullable()->after('bio');
            }
            
            // Cek dulu apakah kolom 'location' belum ada, baru buat
            if (!Schema::hasColumn('profiles', 'location')) {
                $table->string('location')->nullable()->after('age');
            }
        });
    }

    public function down(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            if (Schema::hasColumn('profiles', 'age')) {
                $table->dropColumn('age');
            }
            if (Schema::hasColumn('profiles', 'location')) {
                $table->dropColumn('location');
            }
        });
    }
};