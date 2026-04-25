<?php

namespace Database\Seeders;

use App\Models\ChatGroup;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ChatGroupSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('chat_group_user')->truncate();
        ChatGroup::truncate();

        $group = ChatGroup::create([
            'id' => 1,
            'name' => '田中 太郎 / 佐藤 花子',
            'target_key' => 'group:1|2',
        ]);

        $users = User::query()
            ->whereIn('id', [1, 2])
            ->get();

        $group->users()->sync($users->pluck('id')->all());
    }
}