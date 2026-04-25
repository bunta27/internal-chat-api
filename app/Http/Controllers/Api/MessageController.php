<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\User;
use App\Models\MessageAttachment;
use Illuminate\Support\Str;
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
    ->with('attachment')
    ->where('target_key', $targetKey)
    ->orderBy('id')
    ->get()
    ->map(function (Message $message) use ($currentUserId, $targetKey) {
            $isSentByCurrentUser = $message->sender_id === $currentUserId;

            return [
                'id' => $message->id,
                'senderId' => $message->sender_id,
                'sender' => $message->sender,
                'text' => $message->text,
                'time' => optional($message->sent_at)->format('H:i')
                    ?? $message->created_at->format('H:i'),
                'type' => $isSentByCurrentUser ? 'sent' : 'received',
                'attachment' => $message->attachment
                    ? [
                        'id' => $message->attachment->id,
                        'name' => $message->attachment->original_name,
                        'url' => asset('storage/' . $message->attachment->file_path),
                        'mimeType' => $message->attachment->mime_type,
                        'size' => $message->attachment->file_size,
                    ]
                    : null,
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
            'text' => ['nullable', 'string'],
            'attachment' => [
                'nullable',
                'file',
                'mimes:jpg,jpeg,png,webp,svg,pdf,xlsx,xls,xlsm,doc,docx,zip',
                'max:10240',
            ],
        ]);

        if (
            (!$request->filled('text') || trim((string) $request->input('text')) === '') &&
            !$request->hasFile('attachment')
        ) {
            return response()->json([
                'message' => '本文または添付ファイルが必要です。',
            ], 422);
        }

        $user = User::query()->findOrFail($validated['senderId']);

        $message = Message::create([
            'target_key' => $validated['targetKey'],
            'sender_id' => $user->id,
            'sender' => $user->name,
            'text' => trim((string) $request->input('text', '')),
            'sent_at' => now(),
        ]);

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $storedName = Str::uuid() . '.' . $file->getClientOriginalExtension();
            $filePath = $file->storeAs('chat-attachments', $storedName, 'public');

            MessageAttachment::create([
                'message_id' => $message->id,
                'original_name' => $file->getClientOriginalName(),
                'stored_name' => $storedName,
                'file_path' => $filePath,
                'mime_type' => $file->getMimeType() ?? 'application/octet-stream',
                'file_size' => $file->getSize(),
            ]);
        }

        $message->load('attachment');

        return response()->json([
            'id' => $message->id,
            'senderId' => $message->sender_id,
            'sender' => $message->sender,
            'text' => $message->text,
            'time' => $message->sent_at?->format('H:i') ?? now()->format('H:i'),
            'type' => 'sent',
            'attachment' => $message->attachment
                ? [
                    'id' => $message->attachment->id,
                    'name' => $message->attachment->original_name,
                    'url' => asset('storage/' . $message->attachment->file_path),
                    'mimeType' => $message->attachment->mime_type,
                    'size' => $message->attachment->file_size,
                ]
                : null,
        ]);
    }
}