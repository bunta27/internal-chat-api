<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->delete();

        User::insert([
            [
                'id' => 1,
                'name' => '田中 太郎',
                'email' => 'tanaka@example.com',
                'password' => Hash::make('password'),
                'login_id' => 'tanaka',
                'department_id' => 1,
                'target_key' => 'user:1',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'name' => '佐藤 花子',
                'email' => 'sato@example.com',
                'password' => Hash::make('password'),
                'login_id' => 'sato',
                'department_id' => 1,
                'target_key' => 'user:2',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 3,
                'name' => '鈴木 一郎',
                'email' => 'suzuki@example.com',
                'password' => Hash::make('password'),
                'login_id' => 'suzuki',
                'department_id' => 2,
                'target_key' => 'user:3',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 4,
                'name' => '中村 ぶんた',
                'email' => 'bunta@example.com',
                'password' => Hash::make('password'),
                'login_id' => 'bunta',
                'department_id' => 2,
                'target_key' => 'user:4',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}