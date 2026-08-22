<?php

use Illuminate\Support\Facades\Broadcast;
use App\Models\Conversation;

// Hanya user yang terdaftar sebagai user_one_id atau user_two_id di conversation ini yang boleh terkoneksi
Broadcast::channel('chat.{conversationId}', function ($user, $conversationId) {
    $conversation = Conversation::find($conversationId);
    
    if (!$conversation) {
        return false;
    }

    // 🔴 INI YANG KITA UBAH: Return ARRAY agar menjadi Presence Channel 🔴
    if ($user->id === $conversation->user_one_id || $user->id === $conversation->user_two_id) {
        return [
            'id' => $user->id, 
            'name' => $user->username
        ];
    }

    return false;
});