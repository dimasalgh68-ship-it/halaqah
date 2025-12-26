<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class UstadzController extends Controller
{
    /**
     * Display a listing of Ustadz.
     */
    public function index()
    {
        $ustadzList = User::whereHas('roles', function($q) {
            $q->where('name', 'ustadz');
        })->with(['halaqah' => function($q) {
            $q->withCount('students');
        }])->paginate(10);

        return view('admin.ustadz.index', compact('ustadzList'));
    }

    /**
     * Display the specified Ustadz details and their students.
     */
    public function show(User $ustadz)
    {
        if (!$ustadz->hasRole('ustadz')) {
            abort(404);
        }

        $ustadz->load(['halaqah.students']);
        return view('admin.ustadz.show', compact('ustadz'));
    }

    /**
     * Show the form for creating a new Ustadz.
     */
    public function create()
    {
        return view('admin.ustadz.create');
    }

    /**
     * Store a newly created Ustadz in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        $user->assignRole('ustadz');

        return redirect()->route('admin.ustadz.index')->with('success', 'Ustadz berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified Ustadz.
     */
    public function edit(User $ustadz)
    {
        // Ensure this user has the ustadz role
        if (!$ustadz->hasRole('ustadz')) {
            abort(404);
        }

        return view('admin.ustadz.edit', compact('ustadz'));
    }

    /**
     * Update the specified Ustadz in storage.
     */
    public function update(Request $request, User $ustadz)
    {
        if (!$ustadz->hasRole('ustadz')) {
            abort(404);
        }

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email,' . $ustadz->id],
            'password' => ['nullable', 'confirmed', Rules\Password::defaults()],
        ]);

        $ustadz->name = $request->name;
        $ustadz->email = $request->email;
        
        if ($request->filled('password')) {
            $ustadz->password = Hash::make($request->password);
        }

        $ustadz->save();

        return redirect()->route('admin.ustadz.index')->with('success', 'Data Ustadz berhasil diperbarui.');
    }

    /**
     * Remove the specified Ustadz from storage.
     */
    public function destroy(User $ustadz)
    {
        if (!$ustadz->hasRole('ustadz')) {
            abort(404);
        }

        // Check if ustadz has an active halaqah with students
        if ($ustadz->halaqah && $ustadz->halaqah->students()->count() > 0) {
            return back()->with('error', 'Tidak dapat menghapus Ustadz yang masih memiliki santri di halaqah-nya.');
        }

        $ustadz->delete();

        return redirect()->route('admin.ustadz.index')->with('success', 'Ustadz berhasil dihapus.');
    }
}
