<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AttendanceQuickMarkTest extends TestCase
{
    use RefreshDatabase;

    public function test_ustadz_can_mark_today()
    {
        $this->artisan('db:seed', ['--class' => 'Database\\Seeders\\RolesTableSeeder']);

        $ustadz = User::factory()->create();
        $ustadz->assignRole('ustadz');

        $student = Student::factory()->create();

        $this->actingAs($ustadz)->post(route('ustadz.attendances.mark_today'), [
            'student_id' => $student->id,
            'status' => 'Hadir',
        ])->assertStatus(200)->assertJson(['success' => true]);

        $this->assertDatabaseHas('attendances', ['student_id' => $student->id, 'status' => 'Hadir']);
    }

    public function test_cannot_mark_other_halaqah_student()
    {
        $this->artisan('db:seed', ['--class' => 'Database\\Seeders\\RolesTableSeeder']);

        $ustadz = User::factory()->create();
        $ustadz->assignRole('ustadz');

        // ustadz has a halaqah assigned (create directly)
        $halaqah = \App\Models\Halaqah::create(['name' => 'Halaqah A', 'user_id' => $ustadz->id]);

        // student in different halaqah (create a different owner)
        $otherOwner = User::factory()->create();
        $otherHalaqah = \App\Models\Halaqah::create(['name' => 'Halaqah B', 'user_id' => $otherOwner->id]);
        $student = Student::factory()->create(['halaqah_id' => $otherHalaqah->id]);

        $res = $this->actingAs($ustadz)->post(route('ustadz.attendances.mark_today'), [
            'student_id' => $student->id,
            'status' => 'Izin',
        ]);

        $res->assertStatus(403);
    }
}