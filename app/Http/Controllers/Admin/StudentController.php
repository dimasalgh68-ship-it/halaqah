<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Halaqah;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::with('halaqah')->latest()->paginate(10);
        return view('admin.students.index', compact('students'));
    }

    public function create()
    {
        $halaqahs = Halaqah::all();
        return view('admin.students.create', compact('halaqahs'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'nis' => 'required|unique:students',
            'classroom' => 'required',
            'asrama' => 'nullable|string',
            'phone' => 'nullable|string',
            'status' => 'required|in:Aktif,Alumni,Keluar',
            'halaqah_id' => 'nullable|exists:halaqahs,id',
        ], [
            'name.required' => 'Nama harus diisi.',
            'nis.required' => 'NIS harus diisi.',
            'nis.unique' => 'NIS sudah terdaftar.',
            'classroom.required' => 'Kelas harus diisi.',
            'status.required' => 'Status harus dipilih.',
            'halaqah_id.exists' => 'Halaqah yang dipilih tidak valid.',
        ]);

        Student::create($request->all());

        return redirect()->route('admin.students.index')->with('success', 'Santri berhasil ditambahkan.');
    }

    public function show(Student $student)
    {
        $student->load(['memorizations', 'attendances']);
        return view('admin.students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        $halaqahs = Halaqah::all();
        return view('admin.students.edit', compact('student', 'halaqahs'));
    }

    public function update(Request $request, Student $student)
    {
        $request->validate([
            'name' => 'required',
            'nis' => 'required|unique:students,nis,' . $student->id,
            'classroom' => 'required',
            'asrama' => 'nullable|string',
            'phone' => 'nullable|string',
            'status' => 'required|in:Aktif,Alumni,Keluar',
            'halaqah_id' => 'nullable|exists:halaqahs,id',
        ], [
            'name.required' => 'Nama harus diisi.',
            'nis.required' => 'NIS harus diisi.',
            'nis.unique' => 'NIS sudah terdaftar.',
            'classroom.required' => 'Kelas harus diisi.',
            'status.required' => 'Status harus dipilih.',
            'halaqah_id.exists' => 'Halaqah yang dipilih tidak valid.',
        ]);

        $student->update($request->all());

        return redirect()->route('admin.students.index')->with('success', 'Data santri berhasil diperbarui.');
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('admin.students.index')->with('success', 'Santri berhasil dihapus.');
    }
}
