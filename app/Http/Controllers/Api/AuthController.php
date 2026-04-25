<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $validated = $request->validate([
            'loginId' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $user = User::query()
            ->where('login_id', $validated['loginId'])
            ->first();

        if (!$user || !Hash::check($validated['password'], $user->password)) {
            return response()->json([
                'message' => 'ログインIDまたはパスワードが正しくありません。',
            ], 422);
        }

        return response()->json([
            'id' => $user->id,
            'name' => $user->name,
            'loginId' => $user->login_id,
            'departmentId' => $user->department_id,
            'targetKey' => $user->target_key,
        ]);
    }
}