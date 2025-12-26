<?php

namespace App\Http\Controllers\Ustadz;

use App\Http\Controllers\Controller;
use App\Models\Target;
use App\Models\Student;
use App\Models\AcademicYear;
use Illuminate\Http\Request;

class TargetController extends Controller
{
    public function index()
    {
        $ustadz = auth()->user();
        $halaqah = $ustadz->halaqah;

        if (!$halaqah) {
            return redirect()->route('dashboard')->with('error', 'Anda belum memiliki halaqah.');
        }

        $targets = Target::with('student', 'academicYear')
            ->where('halaqah_id', $halaqah->id)
            ->whereHas('student')
            ->latest()
            ->paginate(10);

        return view('ustadz.targets.index', compact('targets', 'halaqah'));
    }

    public function create()
    {
        $ustadz = auth()->user();
        $halaqah = $ustadz->halaqah;
        
        if (!$halaqah) {
            return redirect()->route('dashboard')->with('error', 'Anda belum memiliki halaqah.');
        }

        $students = $halaqah->students()->orderBy('name')->get();
        $classrooms = $halaqah->students()->pluck('classroom')->unique()->sort();
        $activeYear = AcademicYear::getActive();

        return view('ustadz.targets.create', compact('students', 'classrooms', 'activeYear'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'target_scope' => 'required|in:individu,kelas,halaqah',
            'student_id' => 'required_if:target_scope,individu|exists:students,id',
            'classroom' => 'required_if:target_scope,kelas',
            'target_juz' => 'required|numeric|min:0.1|max:30',
            'deadline' => 'required|date|after_or_equal:today',
            'description' => 'nullable|string',
        ]);

        $ustadz = auth()->user();
        $halaqah = $ustadz->halaqah;
        $activeYear = AcademicYear::getActive();

        if (!$activeYear) {
            return back()->with('error', 'Tahun akademik aktif belum diseting oleh Admin.');
        }

        $studentIds = [];

        if ($request->target_scope === 'individu') {
            $studentIds[] = $request->student_id;
        } elseif ($request->target_scope === 'kelas') {
            $studentIds = $halaqah->students()
                ->where('status', 'Aktif')
                ->where('classroom', $request->classroom)
                ->pluck('id');
                
            if ($studentIds->isEmpty()) {
                return back()->withInput()->with('error', 'Tidak ada santri aktif di kelas ' . $request->classroom);
            }
        } elseif ($request->target_scope === 'halaqah') {
            $studentIds = $halaqah->students()
                ->where('status', 'Aktif')
                ->pluck('id');
                
            if ($studentIds->isEmpty()) {
                return back()->withInput()->with('error', 'Halaqah Anda belum memiliki santri aktif.');
            }
        }

        $count = 0;
        foreach ($studentIds as $sId) {
            Target::create([
                'student_id' => $sId,
                'halaqah_id' => $halaqah->id,
                'academic_year_id' => $activeYear->id,
                'target_type' => 'per_santri',
                'target_juz' => $request->target_juz,
                'deadline' => $request->deadline,
                'description' => $request->description,
            ]);
            $count++;
        }

        $message = $count > 1 
            ? "$count target hafalan berhasil ditetapkan secara massal." 
            : "Target hafalan berhasil ditetapkan.";

        return redirect()->route('ustadz.targets.index')->with('success', $message);
    }

    public function edit(Target $target)
    {
        $this->authorizeAccess($target);
        
        $ustadz = auth()->user();
        $students = $ustadz->halaqah->students;
        $activeYear = AcademicYear::getActive();

        return view('ustadz.targets.edit', compact('target', 'students', 'activeYear'));
    }

    public function update(Request $request, Target $target)
    {
        $this->authorizeAccess($target);

        $request->validate([
            'student_id' => 'required|exists:students,id',
            'target_juz' => 'required|numeric|min:0.1|max:30',
            'deadline' => 'required|date|after_or_equal:today',
            'description' => 'nullable|string',
        ]);

        $target->update($request->all());

        return redirect()->route('ustadz.targets.index')->with('success', 'Target hafalan berhasil diperbarui.');
    }

    public function destroy(Target $target)
    {
        $this->authorizeAccess($target);
        $target->delete();

        return redirect()->route('ustadz.targets.index')->with('success', 'Target hafalan berhasil dihapus.');
    }

    public function grantReward(Target $target)
    {
        $this->authorizeAccess($target);

        if ($target->student->total_juz_completed < $target->target_juz) {
            return back()->with('error', 'Santri belum memenuhi target juz.');
        }

        $target->update([
            'achieved_at' => $target->achieved_at ?? now(),
            'reward_granted_at' => now()
        ]);

        return redirect()->route('ustadz.targets.index')->with('success', 'Monthly Break (Izin Pulang) berhasil diberikan kepada ' . $target->student->name);
    }

    private function authorizeAccess(Target $target)
    {
        if ($target->halaqah_id !== auth()->user()->halaqah->id) {
            abort(403, 'Unauthorized action.');
        }
    }
}
