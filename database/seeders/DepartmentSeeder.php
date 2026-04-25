<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        Department::truncate();

        Department::insert([
            [
                'id' => 1,
                'name' => '総務部',
                'target_key' => 'department:1',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'id' => 2,
                'name' => '業務部',
                'target_key' => 'department:2',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}