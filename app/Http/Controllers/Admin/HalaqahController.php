<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Halaqah;
use App\Models\User;
use Illuminate\Http\Request;

class HalaqahController extends Controller
{
    public function index()
    {
        $halaqahs = Halaqah::with('user', 'students')->paginate(10);
        return view('admin.halaqahs.index', compact('halaqahs'));
    }

    public function create()
    {
        $ustadzs = User::whereHas('roles', function($q) {
            $q->where('name', 'ustadz');
        })->get();
        return view('admin.halaqahs.create', compact('ustadzs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'user_id' => 'required|exists:users,id',
        ], [
            'name.required' => 'Nama Halaqah harus diisi.',
            'user_id.required' => 'Ustadz pengampu harus dipilih.',
            'user_id.exists' => 'Ustadz yang dipilih tidak valid.',
        ]);

        Halaqah::create($request->all());

        return redirect()->route('admin.halaqahs.index')->with('success', 'Halaqah berhasil dibuat.');
    }

    public function edit(Halaqah $halaqah)
    {
        $ustadzs = User::whereHas('roles', function($q) {
            $q->where('name', 'ustadz');
        })->get();
        return view('admin.halaqahs.edit', compact('halaqah', 'ustadzs'));
    }

    public function update(Request $request, Halaqah $halaqah)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'user_id' => 'required|exists:users,id',
        ], [
            'name.required' => 'Nama Halaqah harus diisi.',
            'user_id.required' => 'Ustadz pengampu harus dipilih.',
            'user_id.exists' => 'Ustadz yang dipilih tidak valid.',
        ]);

        $halaqah->update($request->all());

        return redirect()->route('admin.halaqahs.index')->with('success', 'Halaqah berhasil diperbarui.');
    }

    /**
     * Show form to assign multiple students to this halaqah.
     */
    public function assignStudents(Halaqah $halaqah)
    {
        $unassignedStudents = \App\Models\Student::where(function($q) use ($halaqah) {
            $q->whereNull('halaqah_id')->orWhere('halaqah_id', '!=', $halaqah->id);
        })->where('status', 'Aktif')->orderBy('name')->get();

        return view('admin.halaqahs.assign-students', compact('halaqah', 'unassignedStudents'));
    }

    /**
     * Process bulk student assignment to halaqah.
     */
    public function processAssignment(Request $request, Halaqah $halaqah)
    {
        $request->validate([
            'student_ids' => 'required|array',
            'student_ids.*' => 'exists:students,id',
        ]);

        \App\Models\Student::whereIn('id', $request->student_ids)
            ->update(['halaqah_id' => $halaqah->id]);

        return redirect()->route('admin.halaqahs.show', $halaqah)->with('success', count($request->student_ids) . ' santri berhasil dimasukkan ke halaqah.');
    }

    public function show(Halaqah $halaqah)
    {
        $halaqah->load(['user', 'students']);
        return view('admin.halaqahs.show', compact('halaqah'));
    }

    public function destroy(Halaqah $halaqah)
    {
        // Optional: Check if halaqah has students
        if ($halaqah->students()->count() > 0) {
            return redirect()->route('admin.halaqahs.index')->with('error', 'Halaqah tidak bisa dihapus karena masih memiliki santri.');
        }

        $halaqah->delete();
        return redirect()->route('admin.halaqahs.index')->with('success', 'Halaqah berhasil dihapus.');
    }
}
