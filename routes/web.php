<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\HalaqahController;
use App\Http\Controllers\Admin\UstadzController;
use App\Http\Controllers\Ustadz\MemorizationController;
use App\Http\Controllers\Ustadz\AttendanceController;
use App\Http\Controllers\Ustadz\TargetController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    // Cek jika user adalah santri

    $totalStudents = \App\Models\Student::count();
    $totalMemorizations = \App\Models\Memorization::count();
    $latestMemorizations = \App\Models\Memorization::with('student')->latest()->paginate(5);
    return view('dashboard', compact('totalStudents', 'totalMemorizations', 'latestMemorizations'));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Folder Admin
    Route::middleware(['auth', 'role:admin'])->group(function () {
        Route::prefix('admin')->name('admin.')->group(function () {
            Route::resource('students', StudentController::class);
            Route::get('halaqahs/{halaqah}/assign', [HalaqahController::class, 'assignStudents'])->name('halaqahs.assign');
            Route::post('halaqahs/{halaqah}/assign', [HalaqahController::class, 'processAssignment'])->name('halaqahs.assign.process');
            Route::resource('halaqahs', HalaqahController::class);
            Route::resource('ustadz', UstadzController::class);
            
            // Halaqah Reports Management
            Route::get('/halaqah-reports', [\App\Http\Controllers\Admin\HalaqahReportController::class, 'index'])->name('halaqah-reports.index');
            Route::patch('/halaqah-reports/{report}/status', [\App\Http\Controllers\Admin\HalaqahReportController::class, 'updateStatus'])->name('halaqah-reports.update-status');
        });
    });

    // Folder Ustadz
    Route::middleware('role:ustadz')->prefix('ustadz')->name('ustadz.')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\Ustadz\DashboardController::class, 'index'])->name('dashboard');
        Route::resource('memorizations', MemorizationController::class);
        Route::resource('attendances', AttendanceController::class);
        Route::resource('targets', TargetController::class);
        Route::post('/targets/{target}/grant-reward', [TargetController::class, 'grantReward'])->name('targets.grantReward');
        
        // Reports
        Route::get('/reports/student/{student}', [\App\Http\Controllers\Ustadz\ReportController::class, 'index'])->name('reports.student');
        Route::get('/reports/student/{student}/pdf', [\App\Http\Controllers\Ustadz\ReportController::class, 'downloadPdf'])->name('reports.student.pdf');
        
        // Halaqah Reports (Monthly Submission)
        Route::get('/halaqah-reports', [\App\Http\Controllers\Ustadz\HalaqahReportController::class, 'index'])->name('halaqah-reports.index');
        Route::post('/halaqah-reports/submit', [\App\Http\Controllers\Ustadz\HalaqahReportController::class, 'submit'])->name('halaqah-reports.submit');
        
        Route::get('/attendances-today', [AttendanceController::class, 'today'])->name('attendances.today');
        Route::post('/attendances-today', [AttendanceController::class, 'storeToday'])->name('attendances.storeToday');
        Route::post('/attendances/mark-today', [AttendanceController::class, 'markToday'])->name('attendances.mark_today');
        Route::get('/attendances-report', [AttendanceController::class, 'report'])->name('attendances.report');
        Route::get('/memorizations-report', [MemorizationController::class, 'report'])->name('memorizations.report');
    });

    Route::middleware(['auth', 'role:admin'])->group(function () {
        Route::get('/admin/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('admin.dashboard');
    });

    // Mobile Dedicated Routes
    Route::middleware('role:ustadz')->prefix('mobile/ustadz')->name('mobile.ustadz.')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\Mobile\UstadzController::class, 'dashboard'])->name('dashboard');
        Route::get('/attendance', [\App\Http\Controllers\Mobile\UstadzController::class, 'attendance'])->name('attendance');
        Route::get('/memorization', [\App\Http\Controllers\Mobile\UstadzController::class, 'memorization'])->name('memorization');
    });

    // Note: Santri tidak memiliki akses ke sistem karena tidak boleh memegang HP
    // Data santri dikelola oleh Admin dan Ustadz
});

require __DIR__.'/auth.php';
