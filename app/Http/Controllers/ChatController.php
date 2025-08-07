<?php

namespace App\Http\Controllers;

use App\Models\Chat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    // Ambil semua chat user yang sedang login
    public function fetchChats()
    {
        $userId = Auth::id();

        $chats = Chat::where('user_id', $userId)
            ->orderBy('created_at', 'asc')
            ->get()
            ->map(function ($chat) {
                return [
                    'message' => $chat->message,
                    'sender' => $chat->sender,
                    'time' => $chat->created_at->format('H:i')
                ];
            });

        return response()->json($chats);
    }

    // Kirim pesan dari user ke admin
    public function sendMessage(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:1000'
        ]);

        Chat::create([
            'user_id' => Auth::id(),
            'message' => $request->message,
            'sender' => 'user'
        ]);

        return response()->json(['status' => 'success']);
    }
}
