<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Memanggil seeder khusus yang sudah kita buat untuk LinkUp
        $this->call([
            InterestSeeder::class,
            DummyUserSeeder::class,
        ]);
    }
}