<?php

namespace App\Http\Controllers\Api\Ustadz;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AttendanceController extends Controller
{
    /**
     * Get list of students for today's attendance
     */
    public function index()
    {
        $user = auth()->user();
        $query = Student::where('status', 'Aktif')->orderBy('name');

        if ($user && $user->hasRole('ustadz') && $user->halaqah) {
            $query->where('halaqah_id', $user->halaqah->id);
        }

        $students = $query->get();
        $today = now()->format('Y-m-d');

        $attendances = Attendance::whereIn('student_id', $students->pluck('id'))
            ->whereDate('tanggal', $today)
            ->get()
            ->keyBy('student_id');

        $data = $students->map(function ($student) use ($attendances) {
            return [
                'id' => $student->id,
                'name' => $student->name,
                'status' => $attendances->has($student->id) ? $attendances[$student->id]->status : null,
                'photo_url' => $student->photo_url, // Assuming there's a photo
            ];
        });

        return response()->json([
            'status' => 'success',
            'date' => $today,
            'data' => $data
        ]);
    }

    /**
     * Mark attendance for a single student
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'student_id' => 'required|exists:students,id',
            'status' => 'required|in:Hadir,Izin,Sakit,Alpha',
            'tanggal' => 'nullable|date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = auth()->user();
        $student = Student::find($request->student_id);

        // Security check
        if ($user && $user->hasRole('ustadz') && $user->halaqah && $student->halaqah_id != $user->halaqah->id) {
            return response()->json([
                'status' => 'error',
                'message' => 'Anda tidak memiliki akses ke santri ini.'
            ], 403);
        }

        $tanggal = $request->tanggal ?? now()->format('Y-m-d');

        $attendance = Attendance::updateOrCreate(
            ['student_id' => $request->student_id, 'tanggal' => $tanggal],
            ['status' => $request->status]
        );

        return response()->json([
            'status' => 'success',
            'message' => 'Absensi berhasil disimpan',
            'data' => $attendance
        ]);
    }

    /**
     * Bulk store attendance
     */
    public function bulkStore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'attendances' => 'required|array',
            'attendances.*.student_id' => 'required|exists:students,id',
            'attendances.*.status' => 'required|in:Hadir,Izin,Sakit,Alpha',
            'tanggal' => 'nullable|date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ], 422);
        }

        $tanggal = $request->tanggal ?? now()->format('Y-m-d');
        $results = [];

        foreach ($request->attendances as $item) {
            $results[] = Attendance::updateOrCreate(
                ['student_id' => $item['student_id'], 'tanggal' => $tanggal],
                ['status' => $item['status']]
            );
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Semua absensi berhasil disimpan',
            'count' => count($results)
        ]);
    }
}
