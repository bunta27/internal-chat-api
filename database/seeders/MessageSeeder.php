<?php

namespace Database\Seeders;

use App\Models\Message;
use Illuminate\Database\Seeder;

class MessageSeeder extends Seeder
{
    public function run(): void
    {
        Message::truncate();

        Message::insert([
            [
                'target_key' => 'user:1',
                'sender' => '田中 太郎',
                'text' => 'お疲れさまです。明日の件、確認お願いします。',
                'sent_at' => now()->setTime(9, 10),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'target_key' => 'user:1',
                'sender' => '中村 ぶんた',
                'text' => '確認します。ありがとうございます。',
                'sent_at' => now()->setTime(9, 12),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'target_key' => 'user:2',
                'sender' => '佐藤 花子',
                'text' => '本日の報告書、あとで送ります。',
                'sent_at' => now()->setTime(10, 5),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'target_key' => 'user:3',
                'sender' => '鈴木 一郎',
                'text' => '現場到着しました。',
                'sent_at' => now()->setTime(8, 45),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'target_key' => 'department:1',
                'sender' => '高橋 主任',
                'text' => '本日の提出物は17時までです。',
                'sent_at' => now()->setTime(9, 0),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'target_key' => 'department:2',
                'sender' => '業務部共有',
                'text' => '明日の配置確認をお願いします。',
                'sent_at' => now()->setTime(11, 20),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'target_key' => 'group:田中 太郎|佐藤 花子',
                'sender' => 'system',
                'text' => 'グループチャットです。',
                'sent_at' => now()->setTime(12, 0),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}