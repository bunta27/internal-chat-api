<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Message;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index(Request $request)
    {
        $targetKey = $request->query('targetKey', '');
        $currentUserName = $request->query('currentUserName', '');

        if ($targetKey === '') {
            return response()->json([]);
        }

        $messages = Message::query()
            ->where('target_key', $targetKey)
            ->orderBy('id')
            ->get()
            ->map(function (Message $message) use ($currentUserName) {
                return [
                    'id' => $message->id,
                    'sender' => $message->sender,
                    'text' => $message->text,
                    'time' => optional($message->sent_at)->format('H:i')
                        ?? $message->created_at->format('H:i'),
                    'type' => $message->sender === $currentUserName ? 'sent' : 'received',
                ];
            })
            ->values();

        return response()->json($messages);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'targetKey' => ['required', 'string'],
            'sender' => ['required', 'string'],
            'text' => ['required', 'string'],
        ]);

        $message = Message::create([
            'target_key' => $validated['targetKey'],
            'sender' => $validated['sender'],
            'text' => $validated['text'],
            'sent_at' => now(),
        ]);

        return response()->json([
            'id' => $message->id,
            'sender' => $message->sender,
            'text' => $message->text,
            'time' => $message->sent_at?->format('H:i') ?? now()->format('H:i'),
            'type' => 'sent',
        ]);
    }
}