<?php

namespace App\Http\Controllers\Api\Ustadz;

use App\Http\Controllers\Controller;
use App\Models\Memorization;
use App\Models\Student;
use App\Models\Target;
use App\Models\HalaqahReport;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $ustadz = auth()->user();
        $halaqah = $ustadz->halaqah;

        if (!$halaqah) {
            return response()->json([
                'status' => 'error',
                'message' => 'Ustadz belum memiliki halaqah'
            ], 404);
        }

        // Stats
        $totalStudents = $halaqah->students()->count();
        $totalMemorizations = Memorization::whereHas('student', function ($q) use ($halaqah) {
            $q->where('halaqah_id', $halaqah->id);
        })->count();

        $averageProgress = Student::where('halaqah_id', $halaqah->id)->avg('total_juz_completed');
        $averageProgress = $averageProgress ? round(($averageProgress / 30) * 100, 2) : 0;

        // Top Students
        $topStudents = Student::where('halaqah_id', $halaqah->id)
            ->orderByDesc('total_juz_completed')
            ->take(5)
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => [
                'halaqah_name' => $halaqah->name,
                'stats' => [
                    'total_students' => $totalStudents,
                    'total_memorizations' => $totalMemorizations,
                    'average_progress' => $averageProgress,
                ],
                'top_students' => $topStudents
            ]
        ]);
    }
}
