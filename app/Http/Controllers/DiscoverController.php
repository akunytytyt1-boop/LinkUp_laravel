<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\MatchModel;

class DiscoverController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $profile = $user->profile;

        // Default Filter (Jika user belum pernah menyetel filter)
        $minAge = $profile->min_age ?? 18;
        $maxAge = $profile->max_age ?? 40;
        $prefGender = $profile->preferred_gender;

        // 1. Ambil ID user yang sudah di-swipe (biar ga muncul 2x)
        $swipedUserIds = \App\Models\Like::where('from_user_id', $user->id)->pluck('to_user_id')->toArray();
        $swipedUserIds[] = $user->id; // Jangan tampilkan diri sendiri

        // 2. Query Pencarian dengan Filter UMUR dan GENDER
        $query = User::with(['profile', 'interests'])
            ->whereNotIn('id', $swipedUserIds)
            ->whereHas('profile', function($q) use ($minAge, $maxAge, $prefGender) {
                // Filter Umur
                $q->whereBetween('age', [$minAge, $maxAge]);
                
                // Filter Gender (Jika diset)
                if ($prefGender) {
                    $q->where('gender', $prefGender);
                }
            });

        // (Opsional Lanjutan: Jika nanti ada latitude/longitude sungguhan, filter max_distance bisa diletakkan di sini menggunakan Haversine Formula)

        // 3. Format data untuk UI Alpine.js
        $profiles = $query->inRandomOrder()->take(15)->get()->map(function($u) {
            return [
                'user_id' => $u->id,
                'display_name' => $u->profile->display_name ?? $u->username,
                'age' => $u->profile->age,
                'location_name' => $u->profile->location ?? 'Indonesia',
                'photo_url' => $u->profile->primaryPhoto ? asset('storage/' . $u->profile->primaryPhoto->file_path) : 'https://ui-avatars.com/api/?name='.urlencode($u->username),
                'bio' => $u->profile->bio ?? 'Let\'s connect!',
                'compatibility_score' => rand(75, 99),
                'is_verified' => $u->profile->is_verified ?? false,
                'interests' => $u->interests->take(3)->map(function($i) {
                    return ['name' => $i->name, 'icon' => '✨'];
                })
            ];
        });

        // Kirim data filter saat ini ke View
        $preferences = [
            'min_age' => $minAge,
            'max_age' => $maxAge,
            'preferred_gender' => $prefGender,
            'max_distance' => $profile->max_distance ?? 50
        ];

        return view('discover', compact('profiles', 'preferences'));
    }

    // Fungsi untuk menyimpan pengaturan filter dari pop-up Modal
    public function updatePreferences(Request $request)
    {
        $request->validate([
            'min_age' => 'required|integer|min:17',
            'max_age' => 'required|integer|max:80',
            'max_distance' => 'required|integer',
            'preferred_gender' => 'nullable|string'
        ]);

        // Beri tahu VS Code secara eksplisit bahwa ini adalah model User milik kita
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // Sekarang Intelephense tidak akan protes lagi
        $user->profile()->update([
            'min_age' => $request->min_age,
            'max_age' => $request->max_age,
            'max_distance' => $request->max_distance,
            'preferred_gender' => $request->preferred_gender,
        ]);

        return response()->json(['success' => true]);
    }
}