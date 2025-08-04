<?php

namespace App\Http\Controllers;

use App\Events\ChatMessageSent;
use Illuminate\Http\Request;
use App\Models\Chat;

class ChatController extends Controller
{
    public function index()
    {
        return view('chat.index');
    }

    public function fetchMessages()
    {
        return Chat::with('user')->orderBy('created_at', 'asc')->get();
    }

    public function sendMessage(Request $request)
    {
        $message = Chat::create([
            'user_id' => auth()->id(),
            'message' => $request->message,
            'sender' => 'user'
        ]);

        broadcast(new ChatMessageSent($message))->toOthers();

        return response()->json(['status' => 'Message Sent']);
    }
}
