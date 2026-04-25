<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index(Request $request)
    {
        $targetKey = $request->query('targetKey', '');
        $currentUserId = (int) $request->query('currentUserId', 0);

        if ($targetKey === '') {
            return response()->json([]);
        }

        $messages = Message::query()
            ->where('target_key', $targetKey)
            ->orderBy('id')
            ->get()
            ->map(function (Message $message) use ($currentUserId) {
                return [
                    'id' => $message->id,
                    'senderId' => $message->sender_id,
                    'sender' => $message->sender,
                    'text' => $message->text,
                    'time' => optional($message->sent_at)->format('H:i')
                        ?? $message->created_at->format('H:i'),
                    'type' => $message->sender_id === $currentUserId ? 'sent' : 'received',
                ];
            })
            ->values();

        return response()->json($messages);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'targetKey' => ['required', 'string'],
            'senderId' => ['required', 'integer', 'exists:users,id'],
            'text' => ['required', 'string'],
        ]);

        $user = User::query()->findOrFail($validated['senderId']);

        $message = Message::create([
            'target_key' => $validated['targetKey'],
            'sender_id' => $user->id,
            'sender' => $user->name,
            'text' => $validated['text'],
            'sent_at' => now(),
        ]);

        return response()->json([
            'id' => $message->id,
            'senderId' => $message->sender_id,
            'sender' => $message->sender,
            'text' => $message->text,
            'time' => $message->sent_at?->format('H:i') ?? now()->format('H:i'),
            'type' => 'sent',
        ]);
    }
}