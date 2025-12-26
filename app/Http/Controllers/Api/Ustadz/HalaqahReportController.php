<?php

namespace App\Http\Controllers\Api\Ustadz;

use App\Http\Controllers\Controller;
use App\Models\HalaqahReport;
use App\Models\Memorization;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Carbon\Carbon;

class HalaqahReportController extends Controller
{
    /**
     * Get list of monthly reports
     */
    public function index()
    {
        $ustadz = auth()->user();
        $halaqah = $ustadz->halaqah;

        if (!$halaqah) {
            return response()->json([
                'status' => 'error',
                'message' => 'Anda belum memiliki halaqah.'
            ], 404);
        }

        $reports = HalaqahReport::where('halaqah_id', $halaqah->id)
            ->orderByDesc('year')
            ->orderByDesc('month')
            ->paginate(12);

        // Check current month status
        $currentMonth = date('m');
        $currentYear = date('Y');
        $isSubmitted = HalaqahReport::where('halaqah_id', $halaqah->id)
            ->where('month', $currentMonth)
            ->where('year', $currentYear)
            ->exists();

        return response()->json([
            'status' => 'success',
            'data' => [
                'reports' => $reports,
                'current_month_submitted' => $isSubmitted
            ]
        ]);
    }

    /**
     * Submit monthly report
     */
    public function submit(Request $request)
    {
        $ustadz = auth()->user();
        $halaqah = $ustadz->halaqah;

        if (!$halaqah) {
            return response()->json(['status' => 'error', 'message' => 'Halaqah tidak ditemukan.'], 404);
        }

        $month = date('m');
        $year = date('Y');

        // Statistics calculation (similar to web controller)
        $startDate = Carbon::now()->startOfMonth();
        $endDate = Carbon::now()->endOfMonth();

        $totalStudents = $halaqah->students()->count();
        $totalSetoran = Memorization::whereHas('student', function($q) use ($halaqah) {
                $q->where('halaqah_id', $halaqah->id);
            })
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->count();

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

        $report = HalaqahReport::updateOrCreate(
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

        return response()->json([
            'status' => 'success',
            'message' => 'Laporan bulanan berhasil disetorkan ke Admin.',
            'data' => $report
        ]);
    }
}
