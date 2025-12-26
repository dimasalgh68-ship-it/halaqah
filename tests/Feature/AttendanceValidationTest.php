<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AttendanceValidationTest extends TestCase
{
    use RefreshDatabase;

    public function test_cannot_create_duplicate_attendance()
    {
        $this->artisan('db:seed', ['--class' => 'Database\\Seeders\\RolesTableSeeder']);

        $user = User::factory()->create();
        $user->assignRole('ustadz');

        $student = Student::factory()->create();

        $payload = ['student_id' => $student->id, 'tanggal' => now()->format('Y-m-d'), 'status' => 'Hadir'];

        $this->actingAs($user)->post(route('ustadz.attendances.store'), $payload)->assertRedirect();

        // Try again
        $response = $this->actingAs($user)->post(route('ustadz.attendances.store'), $payload);
        $response->assertSessionHasErrors('student_id');
    }

    public function test_cannot_edit_attendance_for_past_date()
    {
        $this->artisan('db:seed', ['--class' => 'Database\\Seeders\\RolesTableSeeder']);

        $user = User::factory()->create();
        $user->assignRole('ustadz');

        $student = Student::factory()->create();

        $attendance = Attendance::create(['student_id' => $student->id, 'tanggal' => now()->subDays(2)->toDateString(), 'status' => 'Hadir']);

        $response = $this->actingAs($user)->put(route('ustadz.attendances.update', $attendance), [
            'student_id' => $student->id,
            'tanggal' => $attendance->tanggal->format('Y-m-d'),
            'status' => 'Izin',
        ]);

        $response->assertSessionHasErrors();
    }
}
