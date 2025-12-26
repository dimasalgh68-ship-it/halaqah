<?php

namespace App\Http\Controllers\Ustadz;

use App\Http\Controllers\Controller;
use App\Models\HalaqahReport;
use App\Models\Student;
use App\Models\Memorization;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Carbon\Carbon;

class HalaqahReportController extends Controller
{
    public function index()
    {
        $ustadz = auth()->user();
        $halaqah = $ustadz->halaqah;

        if (!$halaqah) {
            return redirect()->route('dashboard')->with('error', 'Anda belum memiliki halaqah.');
        }

        $reports = HalaqahReport::where('halaqah_id', $halaqah->id)
            ->orderByDesc('year')
            ->orderByDesc('month')
            ->paginate(12);

        // Check if current month report is already submitted
        $currentMonth = date('m');
        $currentYear = date('Y');
        $currentReport = HalaqahReport::where('halaqah_id', $halaqah->id)
            ->where('month', $currentMonth)
            ->where('year', $currentYear)
            ->first();

        return view('ustadz.halaqah-reports.index', compact('reports', 'currentReport'));
    }

    public function submit(Request $request)
    {
        $ustadz = auth()->user();
        $halaqah = $ustadz->halaqah;
        $month = date('m');
        $year = date('Y');

        // Calculate statistics for the month
        $startDate = Carbon::now()->startOfMonth();
        $endDate = Carbon::now()->endOfMonth();

        $totalStudents = $halaqah->students()->count();
        $totalSetoran = Memorization::whereHas('student', function($q) use ($halaqah) {
                $q->where('halaqah_id', $halaqah->id);
            })
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->count();

        // Avg attendance percentage
        $totalHadir = Attendance::whereHas('student', function($q) use ($halaqah) {
                $q->where('halaqah_id', $halaqah->id);
            })
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->where('status', 'Hadir')
            ->count();
            
        $totalRecords = Attendance::whereHas('student', function($q) use ($halaqah) {
                $q->where('halaqah_id', $halaqah->id);
            })
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->count();

        $avgAttendance = $totalRecords > 0 ? ($totalHadir / $totalRecords) * 100 : 0;

        HalaqahReport::updateOrCreate(
            ['halaqah_id' => $halaqah->id, 'month' => $month, 'year' => $year],
            [
                'ustadz_id' => $ustadz->id,
                'total_students' => $totalStudents,
                'total_setoran' => $totalSetoran,
                'avg_attendance' => $avgAttendance,
                'status' => 'submitted',
                'submitted_at' => now(),
                'notes' => $request->notes
            ]
        );

        return redirect()->route('ustadz.halaqah-reports.index')->with('success', 'Rekapan bulanan halaqah berhasil disetorkan ke Admin.');
    }
}
