<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\MessageRead;
use Illuminate\Http\Request;

class MessageReadController extends Controller
{
    public function index(Request $request)
    {
        $userId = (int) $request->query('userId', 0);

        if ($userId <= 0) {
            return response()->json([]);
        }

        $messages = Message::query()
            ->whereNotNull('target_key')
            ->get(['id', 'target_key', 'sender_id']);

        $readMessageIds = MessageRead::query()
            ->where('user_id', $userId)
            ->pluck('message_id')
            ->all();

        $readLookup = array_flip($readMessageIds);

        $counts = [];

        foreach ($messages as $message) {
            if ($message->sender_id === $userId) {
                continue;
            }

            if (isset($readLookup[$message->id])) {
                continue;
            }

            $counts[$message->target_key] = ($counts[$message->target_key] ?? 0) + 1;
        }

        return response()->json($counts);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'userId' => ['required', 'integer', 'exists:users,id'],
            'targetKey' => ['required', 'string'],
        ]);

        $messages = Message::query()
            ->where('target_key', $validated['targetKey'])
            ->where('sender_id', '!=', $validated['userId'])
            ->get(['id']);

        foreach ($messages as $message) {
            MessageRead::query()->updateOrCreate(
                [
                    'message_id' => $message->id,
                    'user_id' => $validated['userId'],
                ],
                [
                    'read_at' => now(),
                ]
            );
        }

        return response()->json([
            'message' => '既読にしました。',
        ]);
    }
}