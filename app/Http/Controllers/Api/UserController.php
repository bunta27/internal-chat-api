<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::query()
            ->orderBy('id')
            ->get()
            ->map(function (User $user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'targetKey' => $user->target_key,
                ];
            })
            ->values();

        return response()->json($users);
    }

    public function updateProfile(Request $request, int $id)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $user = User::query()->findOrFail($id);

        $user->update([
            'name' => $validated['name'],
        ]);

        return response()->json([
            'id' => $user->id,
            'name' => $user->name,
            'loginId' => $user->login_id,
            'departmentId' => $user->department_id,
            'targetKey' => $user->target_key,
        ]);
    }
}