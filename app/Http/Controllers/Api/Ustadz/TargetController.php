<?php

namespace App\Http\Controllers\Api\Ustadz;

use App\Http\Controllers\Controller;
use App\Models\Target;
use App\Models\Student;
use App\Models\AcademicYear;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class TargetController extends Controller
{
    /**
     * Get list of targets for the halaqah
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

        $targets = Target::with('student:id,name', 'academicYear:id,name')
            ->where('halaqah_id', $halaqah->id)
            ->latest()
            ->paginate(15);

        return response()->json([
            'status' => 'success',
            'data' => $targets
        ]);
    }

    /**
     * Store a new target
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'student_id' => 'required|exists:students,id',
            'target_juz' => 'required|numeric|min:0.1|max:30',
            'deadline' => 'required|date|after:today',
            'description' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ], 422);
        }

        $ustadz = auth()->user();
        $activeYear = AcademicYear::where('is_active', true)->first(); // Use where for API consistency

        if (!$activeYear) {
            return response()->json([
                'status' => 'error',
                'message' => 'Tahun akademik aktif belum diseting oleh Admin.'
            ], 422);
        }

        $target = Target::create([
            'student_id' => $request->student_id,
            'halaqah_id' => $ustadz->halaqah->id,
            'academic_year_id' => $activeYear->id,
            'target_type' => 'per_santri',
            'target_juz' => $request->target_juz,
            'deadline' => $request->deadline,
            'description' => $request->description,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Target hafalan berhasil ditetapkan.',
            'data' => $target
        ]);
    }

    /**
     * Grant reward for achieved target
     */
    public function grantReward(Target $target)
    {
        // Security check
        if ($target->halaqah_id !== auth()->user()->halaqah->id) {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized action.'
            ], 403);
        }

        if ($target->student->total_juz_completed < $target->target_juz) {
            return response()->json([
                'status' => 'error',
                'message' => 'Santri belum memenuhi target juz.'
            ], 422);
        }

        $target->update([
            'achieved_at' => $target->achieved_at ?? now(),
            'reward_granted_at' => now()
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Reward berhasil diberikan kepada ' . $target->student->name,
            'data' => $target
        ]);
    }
}
