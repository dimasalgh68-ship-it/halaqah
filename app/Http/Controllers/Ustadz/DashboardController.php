<?php

namespace App\Http\Controllers\Ustadz;

use App\Http\Controllers\Controller;
use App\Models\Halaqah;
use App\Models\Student;
use App\Models\Memorization;
use App\Models\Target;
use App\Models\HalaqahReport;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $ustadz = auth()->user();
        $halaqah = $ustadz->halaqah; // hasOne relationship
        
        if (!$halaqah) {
            return view('ustadz.dashboard-empty');
        }

        // Check for missing monthly report
        $reportMissing = !HalaqahReport::where('halaqah_id', $halaqah->id)
            ->where('month', date('m'))
            ->where('year', date('Y'))
            ->exists();

        // Total students in this halaqah
        $totalStudents = $halaqah->students()->count();

        // Total memorizations (setoran) for this halaqah
        $totalMemorizations = Memorization::whereHas('student', function ($q) use ($halaqah) {
            $q->where('halaqah_id', $halaqah->id);
        })->count();

        // Average progress across students in this halaqah (percentage)
        $averageProgress = Student::where('halaqah_id', $halaqah->id)
            ->avg('total_juz_completed');
        // Assuming total Juz = 30
        $averageProgress = $averageProgress ? round(($averageProgress / 30) * 100, 2) : 0;

        // Top 5 students by completed Juz within this halaqah
        $topStudents = Student::where('halaqah_id', $halaqah->id)
            ->orderByDesc('total_juz_completed')
            ->take(5)
            ->get();

        // Targets achievement
        $totalTargets = Target::where('halaqah_id', $halaqah->id)->whereHas('student')->count();
        $achievedTargets = 0;
        if ($totalTargets > 0) {
            $targets = Target::with('student')->where('halaqah_id', $halaqah->id)->whereHas('student')->get();
            foreach ($targets as $target) {
                if ($target->student && $target->student->total_juz_completed >= $target->target_juz) {
                    $achievedTargets++;
                }
            }
        }

        // Passive students (no setoran in > 3 days)
        $passiveStudents = Student::where('halaqah_id', $halaqah->id)
            ->where('status', 'Aktif')
            ->get()
            ->filter(function($student) {
                $days = $student->days_since_last_setoran;
                return $days === null || $days > 3;
            })
            ->values();

        // Monthly Break Status
        $readyForBreak = 0;
        if ($totalTargets > 0) {
            foreach ($targets as $target) {
                if ($target->student && $target->student->total_juz_completed >= $target->target_juz && !$target->reward_granted_at) {
                    $readyForBreak++;
                }
            }
        }

        return view('ustadz.dashboard', compact(
            'totalStudents',
            'totalMemorizations',
            'averageProgress',
            'topStudents',
            'halaqah',
            'totalTargets',
            'achievedTargets',
            'passiveStudents',
            'readyForBreak',
            'reportMissing'
        ));
    }
}
