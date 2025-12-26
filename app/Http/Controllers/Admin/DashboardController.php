<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Memorization;
use App\Models\Halaqah;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalStudents = Student::count();
        $totalUstadz = User::where('role', 'ustadz')->count();
        $totalHalaqah = Halaqah::count();
        $totalMemorizations = Memorization::count();

        // Average progress across all students (percentage)
        $averageProgress = Student::avg('total_juz_completed') / 30 * 100; // assuming 30 Juz total
        $averageProgress = round($averageProgress, 2);

        // Top 5 students by progress
        $topStudents = Student::orderByDesc('total_juz_completed')->take(5)->get();

        return view('admin.dashboard', compact(
            'totalStudents',
            'totalUstadz',
            'totalHalaqah',
            'totalMemorizations',
            'averageProgress',
            'topStudents'
        ));
    }
}
