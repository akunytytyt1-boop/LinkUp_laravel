<?php

namespace App\Http\Controllers;

use App\Models\Like;
use App\Models\MatchModel;
use App\Models\Conversation;
use App\Models\User;
use App\Notifications\NewMatchNotification; // <-- Tambahkan ini
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ActionController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'to_user_id' => 'required|exists:users,id',
            'type' => 'required|in:like,pass,superlike'
        ]);

        /** @var \App\Models\User $currentUser */
        $currentUser = Auth::user();
        $targetUser = User::find($request->to_user_id); // Ambil model target
        $actionType = $request->type;

        $like = Like::updateOrCreate(
            ['from_user_id' => $currentUser->id, 'to_user_id' => $targetUser->id],
            ['type' => $actionType]
        );

        $isMatch = false;

        if (in_array($actionType, ['like', 'superlike'])) {
            $mutualLike = Like::where('from_user_id', $targetUser->id)
                              ->where('to_user_id', $currentUser->id)
                              ->whereIn('type', ['like', 'superlike'])
                              ->first();

            if ($mutualLike) {
                $isMatch = true;
                
                $userOne = min($currentUser->id, $targetUser->id);
                $userTwo = max($currentUser->id, $targetUser->id);

                MatchModel::firstOrCreate([
                    'user_one_id' => $userOne,
                    'user_two_id' => $userTwo,
                ]);

                Conversation::firstOrCreate([
                    'user_one_id' => $userOne,
                    'user_two_id' => $userTwo,
                ]);

                // 🔴 TEMBAKKAN NOTIFIKASI KE KEDUA PIHAK 🔴
                $currentName = $currentUser->profile->display_name ?? $currentUser->username;
                $targetName = $targetUser->profile->display_name ?? $targetUser->username;
                
                $currentUser->notify(new NewMatchNotification($targetName));
                $targetUser->notify(new NewMatchNotification($currentName));
            }
        }

        return response()->json([
            'success' => true,
            'is_match' => $isMatch,
            'message' => $isMatch ? 'You got a new match!' : 'Action recorded.'
        ]);
    }
}