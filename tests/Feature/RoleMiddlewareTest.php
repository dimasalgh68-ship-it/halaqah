<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleMiddlewareTest extends TestCase
{
    use RefreshDatabase;

    public function test_role_middleware_allows_correct_role()
    {
        // Seed roles
        $this->artisan('db:seed', ['--class' => 'Database\\Seeders\\RolesTableSeeder']);

        $user = User::factory()->create();
        $user->assignRole('ustadz');

        // Register temporary route
        \Route::middleware(['auth', 'role:ustadz'])->get('/test-ustadz', function () {
            return 'ok';
        });

        $response = $this->actingAs($user)->get('/test-ustadz');
        $response->assertStatus(200)->assertSee('ok');
    }

    public function test_role_middleware_blocks_other_roles()
    {
        $this->artisan('db:seed', ['--class' => 'Database\\Seeders\\RolesTableSeeder']);

        $user = User::factory()->create();
        $user->assignRole('santri');

        \Route::middleware(['auth', 'role:ustadz'])->get('/test-ustadz-2', function () {
            return 'ok';
        });

        $response = $this->actingAs($user)->get('/test-ustadz-2');
        $response->assertStatus(403);
    }
}
