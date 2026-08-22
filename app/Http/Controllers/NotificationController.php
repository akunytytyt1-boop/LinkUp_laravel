<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /**
     * Tampilkan halaman daftar notifikasi.
     */
    public function index()
    {
        // Ambil user yang sedang login
        $user = Auth::user();
        
        // Ambil semua notifikasi miliknya (terbaru di atas)
        $notifications = $user->notifications;

        // Tandai semua notifikasi yang belum dibaca menjadi "Sudah Dibaca"
        // (Ini akan menghilangkan titik merah di ikon lonceng)
        $user->unreadNotifications->markAsRead();

        return view('notifications', compact('notifications'));
    }
}