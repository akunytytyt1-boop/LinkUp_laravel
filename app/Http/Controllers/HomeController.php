<?php

namespace App\Http\Controllers;

use App\Models\MatchModel;
use App\Models\User;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        // 1. Menghitung total Match
        $matchesCount = MatchModel::where('user_one_id', $user->id)
                                  ->orWhere('user_two_id', $user->id)
                                  ->count();
        
        // 2. Menghitung total Postingan di Feed
        $postsCount = Post::where('user_id', $user->id)->count();

        // 3. Rekomendasi Profil (User yang belum pernah kita Like/Pass)
        $suggestedUsers = User::where('id', '!=', $user->id)
            ->whereNotIn('id', function($query) use ($user) {
                $query->select('to_user_id')
                      ->from('likes')
                      ->where('from_user_id', $user->id);
            })
            ->with('profile.primaryPhoto')
            ->inRandomOrder()
            ->take(3)
            ->get();

        return view('home', compact('matchesCount', 'postsCount', 'suggestedUsers'));
    }
}