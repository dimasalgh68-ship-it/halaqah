<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class AssignInitialRolesSeeder extends Seeder
{
    public function run(): void
    {
        $map = [
            'admin@halaqah.com' => 'admin',
            'ustadz@halaqah.com' => 'ustadz',
            'ahmad@halaqah.com' => 'ustadz',
        ];

        foreach ($map as $email => $role) {
            if ($user = User::where('email', $email)->first()) {
                $user->assignRole($role);
                $this->command->info("Assigned role {$role} to {$email}");
            }
        }
    }
}