<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Ensure roles exist
        $roles = ['admin', 'ustadz', 'santri'];
        foreach ($roles as $role) {
            $exists = DB::table('roles')->where('name', $role)->exists();
            if (! $exists) {
                DB::table('roles')->insert(['name' => $role, 'created_at' => now(), 'updated_at' => now()]);
            }
        }

        // Migrate users.role into pivot
        if (Schema::hasColumn('users', 'role')) {
            $users = DB::table('users')->select('id', 'role')->get();
            foreach ($users as $user) {
                if (! $user->role) continue;
                $roleRow = DB::table('roles')->where('name', $user->role)->first();
                if ($roleRow) {
                    DB::table('role_user')->updateOrInsert([
                        'role_id' => $roleRow->id,
                        'user_id' => $user->id,
                    ], ['created_at' => now(), 'updated_at' => now()]);
                }
            }

            // Drop the old role column
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('role');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Recreate users.role if missing
        if (! Schema::hasColumn('users', 'role')) {
            Schema::table('users', function (Blueprint $table) {
                $table->enum('role', ['admin', 'ustadz'])->default('ustadz')->after('email');
            });

            // Copy back first role per user
            $users = DB::table('users')->select('id')->get();
            foreach ($users as $user) {
                $role = DB::table('role_user')
                    ->join('roles', 'role_user.role_id', '=', 'roles.id')
                    ->where('role_user.user_id', $user->id)
                    ->select('roles.name')
                    ->first();
                if ($role) {
                    DB::table('users')->where('id', $user->id)->update(['role' => $role->name]);
                }
            }
        }
    }
};