<?php

namespace Database\Seeders;

use App\Models\Interest;
use Illuminate\Database\Seeder;

class InterestSeeder extends Seeder
{
    public function run(): void
    {
        $interests = [
            ['name' => 'Music', 'icon' => '🎵'],
            ['name' => 'Movies', 'icon' => '🎬'],
            ['name' => 'Gaming', 'icon' => '🎮'],
            ['name' => 'Travel', 'icon' => '✈️'],
            ['name' => 'Photography', 'icon' => '📸'],
            ['name' => 'Reading', 'icon' => '📚'],
            ['name' => 'Fitness', 'icon' => '💪'],
            ['name' => 'Food & Drink', 'icon' => '🍔'],
            ['name' => 'Art', 'icon' => '🎨'],
            ['name' => 'Technology', 'icon' => '💻'],
            ['name' => 'Sports', 'icon' => '⚽'],
            ['name' => 'Fashion', 'icon' => '👗'],
            ['name' => 'Pets', 'icon' => '🐾'],
            ['name' => 'Nature', 'icon' => '🌿'],
            ['name' => 'Cooking', 'icon' => '🍳'],
        ];

        foreach ($interests as $interest) {
            Interest::firstOrCreate(['name' => $interest['name']], $interest);
        }
    }
}