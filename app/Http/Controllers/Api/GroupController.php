<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ChatGroup;
use App\Models\User;
use Illuminate\Http\Request;

class GroupController extends Controller
{
    public function index()
    {
        $groups = ChatGroup::query()
            ->with('users:id,name')
            ->orderBy('id')
            ->get()
            ->map(function (ChatGroup $group) {
                return [
                    'id' => $group->id,
                    'name' => $group->name,
                    'targetKey' => $group->target_key,
                    'members' => $group->users->pluck('name')->values()->all(),
                ];
            })
            ->values();

        return response()->json($groups);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string'],
            'memberIds' => ['required', 'array', 'min:2'],
            'memberIds.*' => ['integer', 'exists:users,id'],
        ]);

        $memberIds = collect($validated['memberIds'])
            ->unique()
            ->sort()
            ->values();

        $targetKey = 'group:' . $memberIds->implode('|');

        $existingGroup = ChatGroup::query()
            ->where('target_key', $targetKey)
            ->first();

        if ($existingGroup) {
            return response()->json([
                'message' => '同じメンバーのグループは既に存在します。',
            ], 422);
        }

        $group = ChatGroup::create([
            'name' => $validated['name'],
            'target_key' => $targetKey,
        ]);

        $group->users()->sync($memberIds->all());
        $group->load('users:id,name');

        return response()->json([
            'id' => $group->id,
            'name' => $group->name,
            'targetKey' => $group->target_key,
            'members' => $group->users->pluck('name')->values()->all(),
        ]);
    }

    public function destroy(int $id)
    {
        $group = ChatGroup::query()->findOrFail($id);

        $group->users()->detach();
        $group->delete();

        return response()->json([
            'message' => 'グループを削除しました。',
        ]);
    }

    public function update(Request $request, int $id)
    {
        $validated = $request->validate([
            'name' => ['required', 'string'],
        ]);

        $group = ChatGroup::query()->findOrFail($id);

        $group->update([
            'name' => $validated['name'],
        ]);

        $group->load('users:id,name');

        return response()->json([
            'id' => $group->id,
            'name' => $group->name,
            'targetKey' => $group->target_key,
            'members' => $group->users->pluck('name')->values()->all(),
        ]);
    }
}