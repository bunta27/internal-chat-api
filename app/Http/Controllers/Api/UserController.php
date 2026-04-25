<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

class UserController extends Controller
{
    public function index()
    {
        return response()->json([
            [
                'id' => 1,
                'name' => '田中 太郎',
                'targetKey' => 'user:1',
            ],
            [
                'id' => 2,
                'name' => '佐藤 花子',
                'targetKey' => 'user:2',
            ],
            [
                'id' => 3,
                'name' => '鈴木 一郎',
                'targetKey' => 'user:3',
            ],
        ]);
    }
}