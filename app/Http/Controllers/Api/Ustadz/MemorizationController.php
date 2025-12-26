<?php

namespace App\Http\Controllers\Api\Ustadz;

use App\Http\Controllers\Controller;
use App\Models\Memorization;
use App\Models\Student;
use App\Models\Surah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MemorizationController extends Controller
{
    /**
     * Get data for memorization form (students and surahs)
     */
    public function create()
    {
        $user = auth()->user();
        $query = Student::where('status', 'Aktif')->orderBy('name');
        
        if ($user->hasRole('ustadz') && $user->halaqah) {
             $query->where('halaqah_id', $user->halaqah->id);
        }
        
        $students = $query->get(['id', 'name', 'halaqah_id']);
        $surahs = Surah::orderBy('number')->get(['id', 'number', 'name_latin', 'ayat_count']);

        return response()->json([
            'status' => 'success',
            'data' => [
                'students' => $students,
                'surahs' => $surahs
            ]
        ]);
    }

    /**
     * Store new memorization record
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'student_id' => 'required|exists:students,id',
            'surah_id' => 'required|exists:surahs,id',
            'ayat_awal' => 'required|integer|min:1',
            'ayat_akhir' => 'required|integer|min:1',
            'jenis' => 'required|in:Ziyadah,Murojaah',
            'tanggal' => 'required|date',
            'nilai' => 'nullable|integer|min:0|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ], 422);
        }

        // Logic check (ayat range)
        if ($request->ayat_awal > $request->ayat_akhir) {
            return response()->json([
                'status' => 'error',
                'message' => 'Ayat awal tidak boleh lebih besar dari ayat akhir.'
            ], 422);
        }

        $surah = Surah::find($request->surah_id);
        if ($request->ayat_akhir > $surah->ayat_count) {
            return response()->json([
                'status' => 'error',
                'message' => 'Ayat akhir melebihi jumlah ayat surah ' . $surah->name_latin
            ], 422);
        }

        // Attendance check
        $attendance = \App\Models\Attendance::where('student_id', $request->student_id)
            ->whereDate('tanggal', $request->tanggal)
            ->first();

        if (! $attendance || $attendance->status !== 'Hadir') {
            return response()->json([
                'status' => 'error',
                'message' => 'Santri harus tercatat HADIR pada tanggal ini untuk dapat setor hafalan.'
            ], 422);
        }

        // Overlap check (only for Ziyadah)
        if ($request->jenis === 'Ziyadah') {
            $overlap = Memorization::where('student_id', $request->student_id)
                ->where('surah_id', $request->surah_id)
                ->where('jenis', 'Ziyadah')
                ->where(function ($q) use ($request) {
                    $q->whereBetween('ayat_awal', [$request->ayat_awal, $request->ayat_akhir])
                      ->orWhereBetween('ayat_akhir', [$request->ayat_awal, $request->ayat_akhir])
                      ->orWhere(function ($q2) use ($request) {
                          $q2->where('ayat_awal', '<=', $request->ayat_awal)
                             ->where('ayat_akhir', '>=', $request->ayat_akhir);
                      });
                })->exists();

            if ($overlap) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Ayat ini sudah pernah disetorkan sebagai Ziyadah sebelumnya.'
                ], 422);
            }
        }

        $data = $request->all();
        $data['surah'] = $surah->name_latin;
        $data['ustadz_id'] = auth()->id();

        $memorization = Memorization::create($data);

        return response()->json([
            'status' => 'success',
            'message' => 'Hafalan berhasil dicatat',
            'data' => $memorization
        ]);
    }

    /**
     * Get memorization history for a student
     */
    public function history($student_id)
    {
        $memorizations = Memorization::with('surah')
            ->where('student_id', $student_id)
            ->latest('tanggal')
            ->paginate(10);

        return response()->json([
            'status' => 'success',
            'data' => $memorizations
        ]);
    }
}
