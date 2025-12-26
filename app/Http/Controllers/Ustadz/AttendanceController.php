<?php

namespace App\Http\Controllers\Ustadz;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Student;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $query = Attendance::with('student')->latest('tanggal');

        if ($user && $user->hasRole('ustadz') && $user->halaqah) {
             $query->whereHas('student', function($q) use ($user) {
                 $q->where('halaqah_id', $user->halaqah->id);
             });
        }

        $attendances = $query->paginate(15);
        return view('ustadz.attendances.index', compact('attendances'));
    }

    public function create()
    {
        $user = auth()->user();
        $query = Student::where('status', 'Aktif')->orderBy('name');
        
        if ($user && $user->hasRole('ustadz') && $user->halaqah) {
             $query->where('halaqah_id', $user->halaqah->id);
        }
        
        $students = $query->get();
        return view('ustadz.attendances.create', compact('students'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'tanggal' => 'required|date',
            'status' => 'required|in:Hadir,Izin,Sakit,Alpha',
        ], [
            'student_id.required' => 'Santri harus dipilih.',
            'tanggal.required' => 'Tanggal harus diisi.',
            'status.required' => 'Status kehadiran harus dipilih.',
        ]);

        // Prevent duplicate attendance for same student & date
        $exists = Attendance::where('student_id', $request->student_id)
            ->whereDate('tanggal', $request->tanggal)->exists();

        if ($exists) {
            return redirect()->back()->withInput()->withErrors(['student_id' => 'Absensi untuk santri pada tanggal ini sudah ada.']);
        }

        Attendance::create($request->all());

        return redirect()->route('ustadz.attendances.index')->with('success', 'Absensi berhasil dicatat.');
    }

    public function edit(Attendance $attendance)
    {
        $user = auth()->user();
        $query = Student::where('status', 'Aktif')->orderBy('name');
        
        if ($user && $user->hasRole('ustadz') && $user->halaqah) {
             $query->where('halaqah_id', $user->halaqah->id);
        }
        
        $students = $query->get();
        return view('ustadz.attendances.edit', compact('attendance', 'students'));
    }

    public function update(Request $request, Attendance $attendance)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'tanggal' => 'required|date',
            'status' => 'required|in:Hadir,Izin,Sakit,Alpha',
        ], [
            'student_id.required' => 'Santri harus dipilih.',
            'tanggal.required' => 'Tanggal harus diisi.',
            'status.required' => 'Status kehadiran harus dipilih.',
        ]);

        // Prevent editing attendance for past dates (only allow edit for today)
        if ($attendance->tanggal->lt(now()->startOfDay())) {
            return redirect()->back()->withErrors(['tanggal' => 'Tidak dapat mengubah absensi untuk tanggal lama.']);
        }

        $attendance->update($request->all());

        return redirect()->route('ustadz.attendances.index')->with('success', 'Absensi berhasil diperbarui.');
    }

    public function destroy(Attendance $attendance)
    {
        $attendance->delete();
        return redirect()->route('ustadz.attendances.index')->with('success', 'Absensi berhasil dihapus.');
    }

    /**
     * Show mobile-friendly list to quickly mark today's attendance
     */
    public function today()
    {
        $user = auth()->user();
        $query = Student::where('status', 'Aktif')->orderBy('name');

        if ($user && $user->hasRole('ustadz') && $user->halaqah) {
            $query->where('halaqah_id', $user->halaqah->id);
        }

        $students = $query->get();

        // Load existing attendances for today
        $today = now()->format('Y-m-d');
        $attendanceMap = Attendance::whereIn('student_id', $students->pluck('id'))
            ->whereDate('tanggal', $today)
            ->get()
            ->keyBy('student_id');

        return view('ustadz.attendances.today', compact('students', 'attendanceMap', 'today'));
    }

    /**
     * Mark or update attendance for today via AJAX
     */
    public function markToday(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'student_id' => 'required|exists:students,id',
            'status' => 'required|in:Hadir,Izin,Sakit,Alpha',
        ]);

        // Ensure student belongs to ustadz halaqah if applicable
        $student = Student::find($request->student_id);
        if ($user && $user->hasRole('ustadz') && $user->halaqah && $student->halaqah_id != $user->halaqah->id) {
            return response()->json(['message' => 'Unauthorized for this student.'], 403);
        }

        $today = now()->format('Y-m-d');

        $attendance = Attendance::updateOrCreate(
            ['student_id' => $student->id, 'tanggal' => $today],
            ['status' => $request->status]
        );

        return response()->json(['success' => true, 'attendance' => $attendance]);
    }

    /**
     * Store multiple attendances from today's list
     */
    public function storeToday(Request $request)
    {
        $user = auth()->user();
        $request->validate([
            'attendances' => 'required|array',
            'attendances.*.student_id' => 'required|exists:students,id',
            'attendances.*.status' => 'required|in:Hadir,Izin,Sakit,Alpha',
        ]);

        $today = now()->format('Y-m-d');

        foreach ($request->attendances as $attData) {
            // Optional: verify student belongs to ustadz
            Attendance::updateOrCreate(
                ['student_id' => $attData['student_id'], 'tanggal' => $today],
                ['status' => $attData['status']]
            );
        }

        return redirect()->route('ustadz.attendances.index')->with('success', 'Seluruh absensi hari ini berhasil disimpan.');
    }

    /**
     * Show attendance report (daily, weekly, monthly)
     */
    public function report(Request $request)
    {
        $user = auth()->user();
        $query = Student::where('status', 'Aktif')->orderBy('name');

        if ($user->hasRole('ustadz') && $user->halaqah) {
            $query->where('halaqah_id', $user->halaqah->id);
        }

        $students = $query->get();

        // 1. Daily Report Logic
        $selectedDate = $request->get('date', now()->format('Y-m-d'));
        $dailyAttendances = Attendance::whereIn('student_id', $students->pluck('id'))
            ->whereDate('tanggal', $selectedDate)
            ->get()
            ->keyBy('student_id');

        // Summary Statistics for Daily
        $dailyStats = [
            'Hadir' => $dailyAttendances->where('status', 'Hadir')->count(),
            'Izin'  => $dailyAttendances->where('status', 'Izin')->count(),
            'Sakit' => $dailyAttendances->where('status', 'Sakit')->count(),
            'Alpha' => $dailyAttendances->where('status', 'Alpha')->count(),
            'Belum' => $students->count() - $dailyAttendances->count(),
        ];

        // 2. Weekly Report Logic
        $weekFilter = $request->get('week', now()->format('Y-\WW'));
        if (preg_match('/(\d{4})-W(\d{2})/', $weekFilter, $matches)) {
            $year = $matches[1];
            $weekNumber = $matches[2];
            $startOfWeek = now()->setISODate($year, $weekNumber)->startOfWeek();
            $endOfWeek = $startOfWeek->copy()->endOfWeek();
        } else {
            $startOfWeek = now()->startOfWeek();
            $endOfWeek = now()->endOfWeek();
        }
        
        $weeklyAttendances = Attendance::whereIn('student_id', $students->pluck('id'))
            ->whereBetween('tanggal', [$startOfWeek->format('Y-m-d'), $endOfWeek->format('Y-m-d')])
            ->get()
            ->groupBy('student_id');

        // Summary Statistics for Weekly
        $weeklyStats = [
            'Hadir' => $weeklyAttendances->flatten()->where('status', 'Hadir')->count(),
            'Izin'  => $weeklyAttendances->flatten()->where('status', 'Izin')->count(),
            'Sakit' => $weeklyAttendances->flatten()->where('status', 'Sakit')->count(),
            'Alpha' => $weeklyAttendances->flatten()->where('status', 'Alpha')->count(),
        ];

        // 3. Monthly Report Logic
        $monthFilter = $request->get('month', now()->format('Y-m'));
        $startOfMonth = \Carbon\Carbon::parse($monthFilter)->startOfMonth();
        $endOfMonth = $startOfMonth->copy()->endOfMonth();
        
        $monthlyAttendances = Attendance::whereIn('student_id', $students->pluck('id'))
            ->whereBetween('tanggal', [$startOfMonth->format('Y-m-d'), $endOfMonth->format('Y-m-d')])
            ->get()
            ->groupBy('student_id');

        // Summary Statistics for Monthly
        $monthlyStats = [
            'Hadir' => $monthlyAttendances->flatten()->where('status', 'Hadir')->count(),
            'Izin'  => $monthlyAttendances->flatten()->where('status', 'Izin')->count(),
            'Sakit' => $monthlyAttendances->flatten()->where('status', 'Sakit')->count(),
            'Alpha' => $monthlyAttendances->flatten()->where('status', 'Alpha')->count(),
            'Total' => $students->count() * $startOfMonth->daysInMonth,
        ];

        return view('ustadz.attendances.report', compact(
            'students', 
            'selectedDate', 
            'dailyAttendances', 
            'dailyStats',
            'weekFilter',
            'startOfWeek',
            'weeklyAttendances',
            'weeklyStats',
            'monthFilter',
            'startOfMonth',
            'endOfMonth',
            'monthlyAttendances',
            'monthlyStats'
        ));
    }
}
