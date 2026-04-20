<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index()
    {
        return response()->json([
            [
                'id' => 1,
                'sender' => '田中 太郎',
                'text' => 'テストメッセージです。',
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
        ]);
    }

    public function store(Request $request)
    {
        return response()->json([
            'id' => time(),
            'sender' => $request->input('sender'),
            'text' => $request->input('text'),
            'time' => now()->format('H:i'),
            'type' => 'sent',
        ]);
    }
}