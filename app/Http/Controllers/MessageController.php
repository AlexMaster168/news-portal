<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index()
    {
        $userId = auth()->id();

        $chats = User::where('id', '!=', $userId)
            ->whereHas('sentMessages', function ($q) use ($userId) {
                $q->where('receiver_id', $userId);
            })
            ->orWhereHas('receivedMessages', function ($q) use ($userId) {
                $q->where('sender_id', $userId);
            })
            ->with(['sentMessages' => function ($q) use ($userId) {
                $q->where('receiver_id', $userId)->latest()->limit(1);
            }, 'receivedMessages' => function ($q) use ($userId) {
                $q->where('sender_id', $userId)->latest()->limit(1);
            }])
            ->get()
            ->map(function ($user) use ($userId) {
                $lastMessage = Message::where(function ($q) use ($userId, $user) {
                    $q->where('sender_id', $userId)->where('receiver_id', $user->id);
                })->orWhere(function ($q) use ($userId, $user) {
                    $q->where('sender_id', $user->id)->where('receiver_id', $userId);
                })->latest()->first();

                $unreadCount = Message::where('sender_id', $user->id)
                    ->where('receiver_id', $userId)
                    ->where('is_read', false)
                    ->count();

                return [
                    'user' => $user,
                    'last_message' => $lastMessage,
                    'unread_count' => $unreadCount,
                ];
            })
            ->sortByDesc(function ($chat) {
                return $chat['last_message']?->created_at;
            })
            ->values();

        return view('messages.index', compact('chats'));
    }

    public function chat(User $user)
    {
        if ($user->id === auth()->id()) {
            abort(403);
        }

        $userId = auth()->id();

        Message::where('sender_id', $user->id)
            ->where('receiver_id', $userId)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        $messages = Message::where(function ($q) use ($userId, $user) {
            $q->where('sender_id', $userId)->where('receiver_id', $user->id);
        })->orWhere(function ($q) use ($userId, $user) {
            $q->where('sender_id', $user->id)->where('receiver_id', $userId);
        })->orderBy('created_at')->get();

        return view('messages.chat', compact('messages', 'user'));
    }

    public function send(Request $request, User $user)
    {
        if ($user->id === auth()->id()) {
            abort(403);
        }

        $request->validate([
            'body' => 'required|string|max:5000',
        ]);

        Message::create([
            'sender_id' => auth()->id(),
            'receiver_id' => $user->id,
            'body' => $request->body,
        ]);

        return redirect()->route('messages.chat', $user);
    }

    public function check(Request $request, User $user)
    {
        $userId = auth()->id();

        Message::where('sender_id', $user->id)
            ->where('receiver_id', $userId)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        $messages = Message::where(function ($q) use ($userId, $user) {
            $q->where('sender_id', $userId)->where('receiver_id', $user->id);
        })->orWhere(function ($q) use ($userId, $user) {
            $q->where('sender_id', $user->id)->where('receiver_id', $userId);
        })->where('created_at', '>', $request->input('last_id', 0))
            ->orderBy('created_at')
            ->get();

        return response()->json($messages);
    }
}