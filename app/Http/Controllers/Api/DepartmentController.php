<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

class DepartmentController extends Controller
{
    public function index()
    {
        return response()->json([
            [
                'id' => 1,
                'name' => '総務部',
                'targetKey' => 'department:1',
            ],
            [
                'id' => 2,
                'name' => '業務部',
                'targetKey' => 'department:2',
            ],
        ]);
    }
}