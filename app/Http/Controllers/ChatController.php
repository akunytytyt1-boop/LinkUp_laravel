<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use App\Events\MessageSent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    // Menampilkan daftar obrolan
    public function index()
    {
        $user = Auth::user();
        
        $conversations = Conversation::with(['userOne.profile.primaryPhoto', 'userTwo.profile.primaryPhoto'])
            ->where('user_one_id', $user->id)
            ->orWhere('user_two_id', $user->id)
            ->get()
            ->map(function ($conv) use ($user) {
                $receiver = $conv->getReceiver($user->id);
                $profile = $receiver->profile;
                $photoUrl = ($profile && $profile->primaryPhoto) 
                    ? asset('storage/' . $profile->primaryPhoto->file_path) 
                    : 'https://ui-avatars.com/api/?name='.urlencode($profile->display_name ?? $receiver->username).'&background=e0e7ff&color=4338ca';

                return [
                    'id' => $conv->id,
                    'receiver_name' => $profile->display_name ?? $receiver->username,
                    'receiver_photo' => $photoUrl,
                ];
            });

        return view('messages', compact('conversations'));
    }

    // Mengambil riwayat pesan 1-on-1 via AJAX
    public function show(Conversation $conversation)
    {
        $user = Auth::user();
        
        // Strict Authorization: Pastikan pengguna adalah bagian dari percakapan ini
        if ($conversation->user_one_id !== $user->id && $conversation->user_two_id !== $user->id) {
            abort(403, 'Unauthorized access.');
        }

        $messages = $conversation->messages()->orderBy('created_at', 'asc')->get();

        return response()->json([
            'messages' => $messages
        ]);
    }

    // Mengirim pesan baru via AJAX & WebSocket
    public function store(Request $request, Conversation $conversation)
    {
        // Pastikan user adalah bagian dari percakapan
        if ($conversation->user_one_id !== Auth::id() && $conversation->user_two_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'body' => 'nullable|string',
            'attachment' => 'nullable|file|max:5120', // Maks 5MB
        ]);

        $attachmentPath = null;
        $attachmentType = null;

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $attachmentPath = $file->store('chat_attachments', 'public');
            
            // Cek apakah file adalah gambar
            $mimeType = $file->getMimeType();
            if (str_starts_with($mimeType, 'image/')) {
                $attachmentType = 'image';
            } else {
                $attachmentType = 'file';
            }
        }

        // Cegah pengiriman jika teks kosong dan file juga kosong
        if (!$request->body && !$attachmentPath) {
            return response()->json(['error' => 'Message cannot be empty'], 422);
        }

        $message = $conversation->messages()->create([
            'sender_id' => Auth::id(),
            'body' => $request->body,
            'attachment_path' => $attachmentPath,
            'attachment_type' => $attachmentType,
        ]);

        // Broadcast event ke Websocket (Reverb)
        broadcast(new \App\Events\MessageSent($message))->toOthers();

        return response()->json($message);
    }
    public function markAsRead(Request $request, Conversation $conversation)
    {
        // Pastikan user berhak mengakses obrolan
        if ($conversation->user_one_id !== Auth::id() && $conversation->user_two_id !== Auth::id()) {
            abort(403);
        }

        // Tandai SEMUA pesan di mana kamu adalah PENERIMANYA menjadi 'sudah dibaca' (is_read = 1)
        $updated = $conversation->messages()
            ->where('sender_id', '!=', Auth::id())
            ->where('is_read', false)
            ->update(['is_read' => true]);

        // (Opsional) Jika ada pesan yang ter-update, kamu bisa mem-broadcast sinyal balik ke pengirim.
        // Tapi untuk tahap ini, kita akan mengandalkan pembaruan saat pengirim membuka chat.

        return response()->json(['success' => true, 'updated' => $updated]);
    }
}