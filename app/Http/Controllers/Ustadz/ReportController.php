<?php

namespace App\Http\Controllers\Ustadz;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Memorization;
use App\Models\Attendance;
use App\Models\Target;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index(Student $student, Request $request)
    {
        // Authorize: Ensure ustadz only sees their own halaqah students
        if ($student->halaqah_id !== auth()->user()->halaqah?->id && !auth()->user()->hasRole('admin')) {
            abort(403, 'Unauthorized access to student report.');
        }

        $month = $request->get('month', date('m'));
        $year = $request->get('year', date('Y'));
        $startDate = Carbon::createFromDate($year, $month, 1)->startOfMonth();
        $endDate = Carbon::createFromDate($year, $month, 1)->endOfMonth();

        // Fetch Memorizations
        $memorizations = Memorization::with('surah')
            ->where('student_id', $student->id)
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->orderBy('tanggal')
            ->get();

        // Fetch Attendance Summary
        $attendanceSummary = Attendance::where('student_id', $student->id)
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        // Default statuses to 0 if not present
        $statuses = ['Hadir', 'Izin', 'Sakit', 'Alpa'];
        foreach ($statuses as $status) {
            if (!isset($attendanceSummary[$status])) {
                $attendanceSummary[$status] = 0;
            }
        }

        // Fetch Targets in this period
        $targets = Target::where('student_id', $student->id)
            ->whereBetween('deadline', [$startDate, $endDate])
            ->get();

        $data = [
            'student' => $student,
            'halaqah' => $student->halaqah,
            'ustadz' => $student->halaqah?->user,
            'memorizations' => $memorizations,
            'attendance' => $attendanceSummary,
            'targets' => $targets,
            'period' => $startDate->translatedFormat('F Y'),
            'date_generated' => Carbon::now()->translatedFormat('d F Y')
        ];

        return view('ustadz.reports.student', $data);
    }

    public function downloadPdf(Student $student, Request $request)
    {
        // Authorize
        if ($student->halaqah_id !== auth()->user()->halaqah?->id && !auth()->user()->hasRole('admin')) {
            abort(403);
        }

        $month = $request->get('month', date('m'));
        $year = $request->get('year', date('Y'));
        $startDate = Carbon::createFromDate($year, $month, 1)->startOfMonth();
        $endDate = Carbon::createFromDate($year, $month, 1)->endOfMonth();

        $memorizations = Memorization::with('surah')
            ->where('student_id', $student->id)
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->orderBy('tanggal')
            ->get();

        $attendanceSummary = Attendance::where('student_id', $student->id)
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();

        $statuses = ['Hadir', 'Izin', 'Sakit', 'Alpa'];
        foreach ($statuses as $status) {
            if (!isset($attendanceSummary[$status])) {
                $attendanceSummary[$status] = 0;
            }
        }

        $targets = Target::where('student_id', $student->id)
            ->whereBetween('deadline', [$startDate, $endDate])
            ->get();

        $data = [
            'student' => $student,
            'halaqah' => $student->halaqah,
            'ustadz' => $student->halaqah?->user,
            'memorizations' => $memorizations,
            'attendance' => $attendanceSummary,
            'targets' => $targets,
            'period' => $startDate->translatedFormat('F Y'),
            'date_generated' => Carbon::now()->translatedFormat('d F Y')
        ];

        $pdf = Pdf::loadView('ustadz.reports.student_pdf', $data);
        $filename = 'Raport_' . str_replace(' ', '_', $student->name) . '_' . $startDate->format('M_Y') . '.pdf';
        
        return $pdf->download($filename);
    }
}
