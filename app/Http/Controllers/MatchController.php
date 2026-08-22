<?php

namespace App\Http\Controllers;

use App\Models\MatchModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MatchController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        // Ambil semua data match yang melibatkan user yang sedang login
        $matches = MatchModel::with(['userOne.profile.primaryPhoto', 'userTwo.profile.primaryPhoto'])
            ->where('user_one_id', $userId)
            ->orWhere('user_two_id', $userId)
            ->latest()
            ->get()
            ->map(function ($match) use ($userId) {
                // Cari tahu siapa profil lawan bicara (partner) dari match ini
                $partner = $match->user_one_id === $userId ? $match->userTwo : $match->userOne;
                
                return (object) [
                    'partner' => $partner,
                    'matched_at' => $match->created_at,
                ];
            });

        return view('matches', compact('matches'));
    }
}