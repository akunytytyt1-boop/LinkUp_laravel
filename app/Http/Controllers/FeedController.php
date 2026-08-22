<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\PostImage;
use App\Models\PostLike;
use App\Models\Comment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FeedController extends Controller
{
    // Menampilkan semua post di Feed
    // Menampilkan semua post & stories di Feed
    public function index()
    {
        $posts = Post::with(['user.profile.primaryPhoto', 'images', 'likes', 'comments.user.profile'])
                     ->latest()
                     ->get();

        // Mengambil user yang memiliki story aktif (belum expire)
        $stories = \App\Models\User::whereHas('stories', function($q) {
            $q->where('expires_at', '>', now());
        })->with(['stories' => function($q) {
            $q->where('expires_at', '>', now())->latest();
        }, 'profile.primaryPhoto'])->get();

        return view('feed', compact('posts', 'stories'));
    }

    // Menyimpan post baru beserta gambar (opsional)
    public function store(Request $request)
    {
        $request->validate([
            'content' => 'required_without:image|string|max:1000',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120', // Maks 5MB
        ]);

        $post = Post::create([
            'user_id' => Auth::id(),
            'content' => $request->content,
        ]);

        // Handle upload gambar jika ada
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('posts', 'public');
            PostImage::create([
                'post_id' => $post->id,
                'image_path' => $path,
            ]);
        }

        return redirect()->route('feed')->with('success', 'Post created successfully!');
    }

    // Toggle Like (Like / Unlike) via AJAX
    public function toggleLike(Post $post)
    {
        $userId = Auth::id();
        $like = PostLike::where('post_id', $post->id)->where('user_id', $userId)->first();

        if ($like) {
            $like->delete();
            $isLiked = false;
        } else {
            PostLike::create(['post_id' => $post->id, 'user_id' => $userId]);
            $isLiked = true;
        }

        return response()->json([
            'isLiked' => $isLiked,
            'likesCount' => $post->likes()->count()
        ]);
    }

    // Menyimpan komentar baru
    public function storeComment(Request $request, Post $post)
    {
        $request->validate(['body' => 'required|string|max:500']);

        $post->comments()->create([
            'user_id' => Auth::id(),
            'body' => $request->body,
        ]);

        return back()->with('success', 'Comment added!');
    }
}