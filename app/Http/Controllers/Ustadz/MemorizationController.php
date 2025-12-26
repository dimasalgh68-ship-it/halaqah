<?php

namespace App\Http\Controllers\Ustadz;

use App\Http\Controllers\Controller;
use App\Models\Memorization;
use App\Models\Student;
use App\Models\Surah;
use App\Models\Juz;
use Illuminate\Http\Request;

class MemorizationController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $query = Memorization::with('student')->latest();
        
        if ($user && $user->hasRole('ustadz') && $user->halaqah) {
             $query->whereHas('student', function($q) use ($user) {
                 $q->where('halaqah_id', $user->halaqah->id);
             });
        }
        
        $memorizations = $query->paginate(10);
        return view('ustadz.memorizations.index', compact('memorizations'));
    }

    public function create(Request $request)
    {
        $user = auth()->user();
        $query = Student::where('status', 'Aktif')->orderBy('name');
        
        if ($user->hasRole('ustadz') && $user->halaqah) {
             $query->where('halaqah_id', $user->halaqah->id);
        }
        
        $students = $query->get();
        $surahs = Surah::orderBy('number')->get();
        $juzs = Juz::orderBy('number')->get();
        $selectedStudentId = $request->student_id;

        return view('ustadz.memorizations.create', compact('students', 'surahs', 'juzs', 'selectedStudentId'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'surah_id' => 'required|exists:surahs,id',
            'juz_id' => 'nullable|exists:juz,id',
            'ayat_awal' => 'required|integer|min:1',
            'ayat_akhir' => 'required|integer|min:1',
            'jenis' => 'required|in:Ziyadah,Murojaah',
            'tanggal' => 'required|date',
            'nilai' => 'nullable|string|in:Mumtaz,Jayyid Jiddan,Jayyid,Maqbul,Dhaif',
        ], [
            'student_id.required' => 'Santri harus dipilih.',
            'surah_id.required' => 'Surah harus dipilih.',
            'ayat_awal.required' => 'Ayat awal harus diisi.',
            'ayat_akhir.required' => 'Ayat akhir harus diisi.',
            'jenis.required' => 'Jenis hafalan harus dipilih.',
            'tanggal.required' => 'Tanggal harus diisi.',
            'nilai.in' => 'Nilai kelancaran tidak valid.',
        ]);

        // Ensure ayat range is valid
        if ($request->ayat_awal > $request->ayat_akhir) {
            return redirect()->back()->withInput()->withErrors(['ayat_awal' => 'Ayat awal tidak boleh lebih besar dari ayat akhir.']);
        }

        // Check surah bounds
        $surah = Surah::find($request->surah_id);
        if (! $surah) {
            return redirect()->back()->withInput()->withErrors(['surah_id' => 'Surah tidak ditemukan.']);
        }

        if ($request->ayat_akhir > $surah->ayat_count) {
            return redirect()->back()->withInput()->withErrors(['ayat_akhir' => 'Ayat akhir melebihi jumlah ayat surah yang dipilih.']);
        }

        // If juz is provided ensure it matches the surah's juz
        if ($request->filled('juz_id') && $surah->juz_id && $surah->juz_id != $request->juz_id) {
            return redirect()->back()->withInput()->withErrors(['juz_id' => 'Juz yang dipilih tidak sesuai dengan surah.']);
        }

        // Require attendance 'Hadir' for the student on the given date
        $attendance = \App\Models\Attendance::where('student_id', $request->student_id)
            ->whereDate('tanggal', $request->tanggal)
            ->first();

        if (! $attendance || $attendance->status !== 'Hadir') {
            return redirect()->back()->withInput()->withErrors(['student_id' => 'Santri harus tercatat HADIR pada tanggal ini untuk dapat setor hafalan. Silakan isi absensi terlebih dahulu.']);
        }

        // Prevent overlapping ayat for the same surah (only for Ziyadah)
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
                return redirect()->back()->withInput()->withErrors(['surah_id' => 'Ayat ini sudah pernah disetorkan sebagai Ziyadah sebelumnya. Silakan pilih jenis Murojaah jika ingin mengulang.']);
            }
        }

        $data = $request->all();
        $data['surah'] = $surah->name_latin;
        $data['ustadz_id'] = auth()->id();

        Memorization::create($data);

        return redirect()->route('ustadz.memorizations.index')->with('success', 'Hafalan berhasil dicatat.');
    }

    public function edit(Memorization $memorization)
    {
        $user = auth()->user();
        $query = Student::where('status', 'Aktif')->orderBy('name');
        
        if ($user->hasRole('ustadz') && $user->halaqah) {
             $query->where('halaqah_id', $user->halaqah->id);
        }
        
        $students = $query->get();
        $surahs = Surah::orderBy('number')->get();
        $juzs = Juz::orderBy('number')->get();
        return view('ustadz.memorizations.edit', compact('memorization', 'students', 'surahs', 'juzs'));
    }

    public function update(Request $request, Memorization $memorization)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'surah_id' => 'required|exists:surahs,id',
            'juz_id' => 'nullable|exists:juz,id',
            'ayat_awal' => 'required|integer|min:1',
            'ayat_akhir' => 'required|integer|min:1',
            'jenis' => 'required|in:Ziyadah,Murojaah',
            'tanggal' => 'required|date',
            'nilai' => 'nullable|string|in:Mumtaz,Jayyid Jiddan,Jayyid,Maqbul,Dhaif',
        ], [
            'student_id.required' => 'Santri harus dipilih.',
            'surah_id.required' => 'Surah harus dipilih.',
            'ayat_awal.required' => 'Ayat awal harus diisi.',
            'ayat_akhir.required' => 'Ayat akhir harus diisi.',
            'jenis.required' => 'Jenis hafalan harus dipilih.',
            'tanggal.required' => 'Tanggal harus diisi.',
            'nilai.in' => 'Nilai kelancaran tidak valid.',
        ]);

        // Ensure ayat range is valid
        if ($request->ayat_awal > $request->ayat_akhir) {
            return redirect()->back()->withInput()->withErrors(['ayat_awal' => 'Ayat awal tidak boleh lebih besar dari ayat akhir.']);
        }

        // Check surah bounds
        $surah = Surah::find($request->surah_id);
        if (! $surah) {
            return redirect()->back()->withInput()->withErrors(['surah_id' => 'Surah tidak ditemukan.']);
        }

        if ($request->ayat_akhir > $surah->ayat_count) {
            return redirect()->back()->withInput()->withErrors(['ayat_akhir' => 'Ayat akhir melebihi jumlah ayat surah yang dipilih.']);
        }

        // If juz is provided ensure it matches the surah's juz
        if ($request->filled('juz_id') && $surah->juz_id && $surah->juz_id != $request->juz_id) {
            return redirect()->back()->withInput()->withErrors(['juz_id' => 'Juz yang dipilih tidak sesuai dengan surah.']);
        }

        // Prevent overlapping ayat for the same surah (excluding current record, only for Ziyadah)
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
                })->where('id', '!=', $memorization->id)->exists();

            if ($overlap) {
                return redirect()->back()->withInput()->withErrors(['surah_id' => 'Ayat ini sudah pernah disetorkan sebagai Ziyadah sebelumnya.']);
            }
        }

        $data = $request->all();
        $data['surah'] = $surah->name_latin;
        $data['ustadz_id'] = auth()->id();

        $memorization->update($data);

        return redirect()->route('ustadz.memorizations.index')->with('success', 'Catatan hafalan berhasil diperbarui.');
    }

    public function destroy(Memorization $memorization)
    {
        $memorization->delete();
        return redirect()->route('ustadz.memorizations.index')->with('success', 'Catatan hafalan berhasil dihapus.');
    }

    public function report(Request $request)
    {
        $user = auth()->user();
        $query = Student::where('status', 'Aktif')->orderBy('name');

        if ($user->hasRole('ustadz') && $user->halaqah) {
            $query->where('halaqah_id', $user->halaqah->id);
        }

        $students = $query->get();

        // 1. Daily Summary
        $selectedDate = $request->get('date', now()->format('Y-m-d'));
        $dailyRecords = Memorization::with('surah')
            ->whereIn('student_id', $students->pluck('id'))
            ->whereDate('tanggal', $selectedDate)
            ->get()
            ->groupBy('student_id');

        // 2. Weekly Summary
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

        $weeklyRecords = Memorization::with('surah')
            ->whereIn('student_id', $students->pluck('id'))
            ->whereBetween('tanggal', [$startOfWeek->format('Y-m-d'), $endOfWeek->format('Y-m-d')])
            ->get()
            ->groupBy('student_id');

        // 3. Monthly Summary
        $monthFilter = $request->get('month', now()->format('Y-m'));
        $startOfMonth = \Carbon\Carbon::parse($monthFilter)->startOfMonth();
        $endOfMonth = $startOfMonth->copy()->endOfMonth();

        $monthlyRecords = Memorization::with('surah')
            ->whereIn('student_id', $students->pluck('id'))
            ->whereBetween('tanggal', [$startOfMonth->format('Y-m-d'), $endOfMonth->format('Y-m-d')])
            ->get()
            ->groupBy('student_id');

        // Summary Statistics (Calculated once)
        $stats = [
            'daily' => [
                'total_records' => $dailyRecords->flatten()->count(),
                'ziyadah' => $dailyRecords->flatten()->where('jenis', 'Ziyadah')->count(),
                'murojaah' => $dailyRecords->flatten()->where('jenis', 'Murojaah')->count(),
            ],
            'weekly' => [
                'total_records' => $weeklyRecords->flatten()->count(),
                'total_pages' => $weeklyRecords->flatten()->sum('ayat_count') / 15, // Approx pages (15 ayat/page)
            ],
            'monthly' => [
                'total_records' => $monthlyRecords->flatten()->count(),
                'total_pages' => $monthlyRecords->flatten()->sum('ayat_count') / 15,
            ]
        ];

        return view('ustadz.memorizations.report', compact(
            'students',
            'selectedDate',
            'dailyRecords',
            'weekFilter',
            'startOfWeek',
            'weeklyRecords',
            'monthFilter',
            'startOfMonth',
            'endOfMonth',
            'monthlyRecords',
            'stats'
        ));
    }
}
