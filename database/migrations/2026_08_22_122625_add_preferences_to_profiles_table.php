<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            $table->integer('min_age')->default(18)->after('age');
            $table->integer('max_age')->default(40)->after('min_age');
            $table->integer('max_distance')->default(50)->after('max_age'); // dalam Kilometer
            $table->string('preferred_gender')->nullable()->after('max_distance'); // male/female/null(semua)
        });
    }

    public function down(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            $table->dropColumn(['min_age', 'max_age', 'max_distance', 'preferred_gender']);
        });
    }
};