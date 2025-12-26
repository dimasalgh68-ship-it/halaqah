<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\AcademicYear;
use App\Models\Target;
use App\Models\Student;
use App\Models\Halaqah;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed Quran data and roles first
        $this->call(QuranDataSeeder::class);
        $this->call(RolesTableSeeder::class);

        // Create Admin user
        $admin = User::updateOrCreate(
            ['email' => 'admin@halaqah.com'],
            [
                'name' => 'Admin Pesantren',
                'password' => bcrypt('password'),
            ]
        );
        $admin->assignRole('admin');

        // Create Ustadz users
        $ustadz1 = User::updateOrCreate(
            ['email' => 'ustadz@halaqah.com'],
            [
                'name' => 'Ustadz Abdullah',
                'password' => bcrypt('password'),
            ]
        );
        $ustadz1->assignRole('ustadz');

        $ustadz2 = User::updateOrCreate(
            ['email' => 'ahmad@halaqah.com'],
            [
                'name' => 'Ustadz Ahmad',
                'password' => bcrypt('password'),
            ]
        );
        $ustadz2->assignRole('ustadz');

        // Create Halaqahs
        $halaqah1 = Halaqah::updateOrCreate(
            ['name' => 'Halaqah Al-Fatih'],
            ['user_id' => $ustadz1->id]
        );

        $halaqah2 = Halaqah::updateOrCreate(
            ['name' => 'Halaqah An-Nur'],
            ['user_id' => $ustadz2->id]
        );

        // Create students only if they don't exist yet (checking by NIS if possible, or just checking count)
        if (Student::count() < 50) {
            // Create students for halaqah 1
            Student::factory(25)->create([
                'halaqah_id' => $halaqah1->id,
                'target_juz' => 5.0,
            ]);

            // Create students for halaqah 2
            Student::factory(25)->create([
                'halaqah_id' => $halaqah2->id,
                'target_juz' => 3.0,
            ]);
        }

        // Create Academic Year
        $academicYear = AcademicYear::updateOrCreate(
            ['name' => '2024/2025 Semester 1'],
            [
                'start_date' => '2024-07-01',
                'end_date' => '2024-12-31',
                'is_active' => true,
            ]
        );

        // Create targets for halaqah 1
        Target::updateOrCreate(
            [
                'halaqah_id' => $halaqah1->id,
                'academic_year_id' => $academicYear->id,
                'target_type' => 'per_halaqah'
            ],
            [
                'target_juz' => 5.0,
                'deadline' => '2024-12-31',
                'description' => 'Target hafalan untuk Halaqah Al-Fatih semester 1',
            ]
        );

        // Create targets for halaqah 2
        Target::updateOrCreate(
            [
                'halaqah_id' => $halaqah2->id,
                'academic_year_id' => $academicYear->id,
                'target_type' => 'per_halaqah'
            ],
            [
                'target_juz' => 3.0,
                'deadline' => '2024-12-31',
                'description' => 'Target hafalan untuk Halaqah An-Nur semester 1',
            ]
        );

        // Create some individual student targets for top students
        $topStudents1 = Student::where('halaqah_id', $halaqah1->id)->take(5)->get();
        foreach ($topStudents1 as $student) {
            Target::updateOrCreate(
                [
                    'student_id' => $student->id,
                    'academic_year_id' => $academicYear->id,
                    'target_type' => 'per_santri'
                ],
                [
                    'target_juz' => 7.0,
                    'deadline' => '2024-12-31',
                    'description' => 'Target khusus untuk santri berprestasi',
                ]
            );
        }

        $this->command->info('Database seeded successfully!');
        $this->command->info('Admin: admin@halaqah.com / password');
        $this->command->info('Ustadz 1: ustadz@halaqah.com / password');
        $this->command->info('Ustadz 2: ahmad@halaqah.com / password');
    }
}
