<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DiscoverController;
use App\Http\Controllers\ActionController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\FeedController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MatchController; // <-- Controller Match
use App\Http\Controllers\StoryController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () { return view('welcome'); })->name('landing');

Route::middleware(['auth', 'verified'])->group(function () {
    
    // Jembatan untuk sistem bawaan Breeze
    Route::get('/dashboard', function () { 
        return redirect()->route('discover'); 
    })->name('dashboard');

    // Main App Routes
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::get('/discover', [DiscoverController::class, 'index'])->name('discover');
    Route::post('/discover/preferences', [\App\Http\Controllers\DiscoverController::class, 'updatePreferences'])->name('discover.preferences');
    
    // 🔴 INI YANG DIPERBAIKI: Mengarah ke MatchController 🔴
    Route::get('/matches', [MatchController::class, 'index'])->name('matches');
    
    Route::get('/notifications', [\App\Http\Controllers\NotificationController::class, 'index'])->name('notifications');
    
    // Chat & Messages
    Route::get('/messages', [ChatController::class, 'index'])->name('messages');
    Route::get('/messages/{conversation}', [ChatController::class, 'show']);
    Route::post('/messages/{conversation}', [ChatController::class, 'store']);
    Route::post('/messages/{conversation}/read', [\App\Http\Controllers\ChatController::class, 'markAsRead']);
    
    // Feed & Social
    Route::get('/feed', [FeedController::class, 'index'])->name('feed');
    Route::post('/feed', [FeedController::class, 'store'])->name('feed.store');
    Route::post('/feed/{post}/like', [FeedController::class, 'toggleLike'])->name('feed.like');
    Route::post('/feed/{post}/comment', [FeedController::class, 'storeComment'])->name('feed.comment');
    
    // Stories
    Route::post('/stories', [StoryController::class, 'store'])->name('stories.store');
    
    // Profile Management
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Action Logic (Like, Pass)
    Route::post('/action', [ActionController::class, 'store'])->name('action.store');

    // Profile Management
    Route::get('/u/{username}', [ProfileController::class, 'show'])->name('profile.show'); // <-- Tambahkan baris ini
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
});

require __DIR__.'/auth.php';