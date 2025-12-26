<?php

namespace Tests\Feature;

use App\Models\Memorization;
use App\Models\Student;
use App\Models\User;
use App\Models\Attendance;
use App\Models\Surah;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MemorizationValidationTest extends TestCase
{
    use RefreshDatabase;

    public function test_memorization_requires_hadir_attendance()
    {
        $this->artisan('db:seed', ['--class' => 'Database\\Seeders\\RolesTableSeeder']);
        $this->artisan('db:seed', ['--class' => 'Database\\Seeders\\QuranDataSeeder']);

        $user = User::factory()->create();
        $user->assignRole('ustadz');

        $student = Student::factory()->create();

        // Attendance is Izin
        Attendance::create(['student_id' => $student->id, 'tanggal' => now()->format('Y-m-d'), 'status' => 'Izin']);

        $payload = [
            'student_id' => $student->id,
            'surah_id' => Surah::where('name_latin', 'Al-Fatihah')->first()->id,
            'ayat_awal' => 1,
            'ayat_akhir' => 3,
            'jenis' => 'Ziyadah',
            'tanggal' => now()->format('Y-m-d'),
        ];

        $response = $this->actingAs($user)->post(route('ustadz.memorizations.store'), $payload);
        $response->assertSessionHasErrors('student_id');
    }

    public function test_memorization_overlapping_rejected()
    {
        $this->artisan('db:seed', ['--class' => 'Database\\Seeders\\RolesTableSeeder']);
        $this->artisan('db:seed', ['--class' => 'Database\\Seeders\\QuranDataSeeder']);

        $user = User::factory()->create();
        $user->assignRole('ustadz');

        $student = Student::factory()->create();

        Attendance::create(['student_id' => $student->id, 'tanggal' => now()->format('Y-m-d'), 'status' => 'Hadir']);

        $baqarah = Surah::where('name_latin', 'Al-Baqarah')->first();
        Memorization::create([
            'student_id' => $student->id,
            'surah_id' => $baqarah->id,
            'surah' => $baqarah->name_latin,
            'ayat_awal' => 1,
            'ayat_akhir' => 10,
            'jenis' => 'Ziyadah',
            'tanggal' => now()->format('Y-m-d'),
        ]);

        // Overlapping start
        $payload = [
            'student_id' => $student->id,
            'surah_id' => Surah::where('name_latin', 'Al-Baqarah')->first()->id,
            'ayat_awal' => 5,
            'ayat_akhir' => 15,
            'jenis' => 'Ziyadah',
            'tanggal' => now()->format('Y-m-d'),
        ];

        $response = $this->actingAs($user)->post(route('ustadz.memorizations.store'), $payload);
        $response->assertSessionHasErrors('surah_id');
    }

    public function test_progress_updates_after_memorization()
    {
        $this->artisan('db:seed', ['--class' => 'Database\\Seeders\\RolesTableSeeder']);
        $this->artisan('db:seed', ['--class' => 'Database\\Seeders\\QuranDataSeeder']);

        $user = User::factory()->create();
        $user->assignRole('ustadz');

        $student = Student::factory()->create(['target_juz' => 5.0]);

        Attendance::create(['student_id' => $student->id, 'tanggal' => now()->format('Y-m-d'), 'status' => 'Hadir']);

        $this->actingAs($user)->post(route('ustadz.memorizations.store'), [
            'student_id' => $student->id,
            'surah_id' => Surah::where('name_latin', 'Ali \'Imran')->first()->id,
            'ayat_awal' => 1,
            'ayat_akhir' => 50, // 50 ayat
            'jenis' => 'Ziyadah',
            'tanggal' => now()->format('Y-m-d'),
        ])->assertRedirect();

        $student->refresh();
        $this->assertEquals(50, $student->total_ayat_memorized);
        $this->assertEquals(round(50/200,2), $student->total_juz_completed);
    }

    public function test_ayat_cannot_exceed_surah_ayat_count()
    {
        $this->artisan('db:seed', ['--class' => 'Database\\Seeders\\RolesTableSeeder']);
        $this->artisan('db:seed', ['--class' => 'Database\\Seeders\\QuranDataSeeder']);

        $user = User::factory()->create();
        $user->assignRole('ustadz');

        $student = Student::factory()->create();

        Attendance::create(['student_id' => $student->id, 'tanggal' => now()->format('Y-m-d'), 'status' => 'Hadir']);

        $fatihah = Surah::where('name_latin', 'Al-Fatihah')->first();

        $payload = [
            'student_id' => $student->id,
            'surah_id' => $fatihah->id,
            'ayat_awal' => 1,
            'ayat_akhir' => $fatihah->ayat_count + 5, // exceed
            'jenis' => 'Ziyadah',
            'tanggal' => now()->format('Y-m-d'),
        ];

        $response = $this->actingAs($user)->post(route('ustadz.memorizations.store'), $payload);
        $response->assertSessionHasErrors('ayat_akhir');
    }
}
