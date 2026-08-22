<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Profile;
use App\Models\Interest;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DummyUserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['name' => 'Sarah', 'email' => 'sarah@test.com', 'gender' => 'female', 'bio' => 'Love music, movies and late-night conversations. Coffee addict ☕', 'loc' => 'Bandung'],
            ['name' => 'Raka', 'email' => 'raka@test.com', 'gender' => 'male', 'bio' => 'Tech enthusiast, gym rat, and weekend traveler. Let\'s explore the city.', 'loc' => 'Jakarta'],
            ['name' => 'Nadia', 'email' => 'nadia@test.com', 'gender' => 'female', 'bio' => 'Cat mom! 🐱 Looking for someone to share good food and vibes with.', 'loc' => 'Bali'],
            ['name' => 'Bima', 'email' => 'bima@test.com', 'gender' => 'male', 'bio' => 'Photography is my life. Let me take a portrait of you.', 'loc' => 'Yogyakarta'],
            ['name' => 'Elena', 'email' => 'elena@test.com', 'gender' => 'female', 'bio' => 'Art, literature, and indie pop. Swipe right if you like museums.', 'loc' => 'Bandung'],
        ];

        $interests = Interest::all();

        foreach ($users as $index => $u) {
            $user = User::create([
                'username' => strtolower($u['name']) . '123',
                'email' => $u['email'],
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]);

            $profile = Profile::create([
                'user_id' => $user->id,
                'display_name' => $u['name'],
                'birth_date' => Carbon::now()->subYears(rand(20, 25)), // Umur 20-25
                'gender' => $u['gender'],
                'bio' => $u['bio'],
                'location_name' => $u['loc'],
                'is_verified' => rand(0, 1) == 1,
            ]);

            // Attach 3 random interests
            if ($interests->count() >= 3) {
                $user->interests()->attach($interests->random(3)->pluck('id'));
            }
        }
    }
}