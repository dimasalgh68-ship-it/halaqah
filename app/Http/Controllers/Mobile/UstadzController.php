<?php

namespace App\Http\Controllers\Mobile;

use App\Http\Controllers\Controller;
use App\Models\Memorization;
use App\Models\Student;
use App\Models\HalaqahReport;
use App\Models\Target;
use Illuminate\Http\Request;

class UstadzController extends Controller
{
    public function dashboard()
    {
        $ustadz = auth()->user();
        $halaqah = $ustadz->halaqah;

        if (!$halaqah) {
            return view('mobile.ustadz.dashboard-empty');
        }

        $totalStudents = $halaqah->students()->count();
        $totalMemorizations = Memorization::whereHas('student', function ($q) use ($halaqah) {
            $q->where('halaqah_id', $halaqah->id);
        })->count();

        $averageProgress = Student::where('halaqah_id', $halaqah->id)->avg('total_juz_completed');
        $averageProgress = $averageProgress ? round(($averageProgress / 30) * 100, 2) : 0;

        $topStudents = Student::where('halaqah_id', $halaqah->id)
            ->orderByDesc('total_juz_completed')
            ->take(5)
            ->get();

        $latestMemorizations = Memorization::with('student')
            ->whereHas('student', function ($q) use ($halaqah) {
                $q->where('halaqah_id', $halaqah->id);
            })->latest()->take(5)->get();

        $todayAttendance = \App\Models\Attendance::where('date', now()->toDateString())
            ->whereIn('student_id', $halaqah->students->pluck('id'))
            ->where('status', 'Hadir')
            ->count();
            
        $attendancePercentage = $totalStudents > 0 ? round(($todayAttendance / $totalStudents) * 100) : 0;

        return view('mobile.ustadz.dashboard', compact(
            'totalStudents',
            'totalMemorizations',
            'averageProgress',
            'topStudents',
            'halaqah',
            'latestMemorizations',
            'attendancePercentage'
        ));
    }

    public function attendance()
    {
        $ustadz = auth()->user();
        $students = $ustadz->halaqah->students()->where('status', 'Aktif')->get();
        return view('mobile.ustadz.attendance', compact('students'));
    }

    public function memorization()
    {
        $ustadz = auth()->user();
        $students = $ustadz->halaqah->students()->where('status', 'Aktif')->get();
        $surahs = \App\Models\Surah::orderBy('number')->get();
        $juzs = \App\Models\Juz::orderBy('number')->get();
        return view('mobile.ustadz.memorization', compact('students', 'surahs', 'juzs'));
    }
}
