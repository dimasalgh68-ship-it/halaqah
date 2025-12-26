<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolesTableSeeder extends Seeder
{
    public function run(): void
    {
        $roles = ['admin', 'ustadz', 'santri'];
        foreach ($roles as $role) {
            DB::table('roles')->updateOrInsert(['name' => $role], ['created_at' => now(), 'updated_at' => now()]);
        }
    }
}