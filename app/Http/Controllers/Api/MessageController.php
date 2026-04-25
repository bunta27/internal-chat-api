<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class MessageController extends Controller
{
    public function index(Request $request)
    {
        $targetKey = $request->query('targetKey', '');

        if ($targetKey === '') {
            return response()->json([]);
        }

        $cacheKey = $this->getCacheKey($targetKey);
        $messages = Cache::get($cacheKey);

        if ($messages === null) {
            $messages = $this->getInitialMessages($targetKey);
            Cache::put($cacheKey, $messages, now()->addDay());
        }

        return response()->json($messages);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'targetKey' => ['required', 'string'],
            'sender' => ['required', 'string'],
            'text' => ['required', 'string'],
        ]);

        $targetKey = $validated['targetKey'];
        $cacheKey = $this->getCacheKey($targetKey);

        $messages = Cache::get($cacheKey);

        if ($messages === null) {
            $messages = $this->getInitialMessages($targetKey);
        }

        $newMessage = [
            'id' => time(),
            'sender' => $validated['sender'],
            'text' => $validated['text'],
            'time' => now()->format('H:i'),
            'type' => 'sent',
        ];

        $messages[] = $newMessage;

        Cache::put($cacheKey, $messages, now()->addDay());

        return response()->json($newMessage);
    }

    private function getCacheKey(string $targetKey): string
    {
        return 'messages:' . md5($targetKey);
    }

    private function getInitialMessages(string $targetKey): array
    {
        if ($targetKey === 'user:1') {
            return [
                [
                    'id' => 1,
                    'sender' => '田中 太郎',
                    'text' => 'お疲れさまです。明日の件、確認お願いします。',
                    'time' => '09:10',
                    'type' => 'received',
                ],
                [
                    'id' => 2,
                    'sender' => '中村 ぶんた',
                    'text' => '確認します。ありがとうございます。',
                    'time' => '09:12',
                    'type' => 'sent',
                ],
            ];
        }

        if ($targetKey === 'user:2') {
            return [
                [
                    'id' => 3,
                    'sender' => '佐藤 花子',
                    'text' => '本日の報告書、あとで送ります。',
                    'time' => '10:05',
                    'type' => 'received',
                ],
            ];
        }

        if ($targetKey === 'user:3') {
            return [
                [
                    'id' => 4,
                    'sender' => '鈴木 一郎',
                    'text' => '現場到着しました。',
                    'time' => '08:45',
                    'type' => 'received',
                ],
            ];
        }

        if ($targetKey === 'department:1') {
            return [
                [
                    'id' => 5,
                    'sender' => '高橋 主任',
                    'text' => '本日の提出物は17時までです。',
                    'time' => '09:00',
                    'type' => 'received',
                ],
            ];
        }

        if ($targetKey === 'department:2') {
            return [
                [
                    'id' => 6,
                    'sender' => '業務部共有',
                    'text' => '明日の配置確認をお願いします。',
                    'time' => '11:20',
                    'type' => 'received',
                ],
            ];
        }

        if (str_starts_with($targetKey, 'group:')) {
            return [
                [
                    'id' => 7,
                    'sender' => 'system',
                    'text' => 'グループチャットです。',
                    'time' => '12:00',
                    'type' => 'received',
                ],
            ];
        }

        return [];
    }
}