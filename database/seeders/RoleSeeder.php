<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table("roles")->insert([
            ['id' => 1,'role_name'=> 1, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 2,'role_name'=> 2, 'created_at' => now(), 'updated_at' => now()],
            ['id' => 3, 'role_name' => 3, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
