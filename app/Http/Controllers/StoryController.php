<?php

namespace App\Http\Controllers;

use App\Models\Story;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StoryController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:5120',
        ]);

        $path = $request->file('image')->store('stories', 'public');

        Story::create([
            'user_id' => Auth::id(),
            'media_path' => $path,
            'expires_at' => now()->addHours(24), // Otomatis hangus 24 jam
        ]);

        return back()->with('success', 'Story uploaded successfully!');
    }
}