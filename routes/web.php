<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\Admin\AttendanceController as AdminAttendanceController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\DailyAttendanceStatusController;

Route::get('/', function () {
    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| Public Scanner Routes
|--------------------------------------------------------------------------
*/

Route::view('/scanner', 'scanner.scan')->name('scanner.page');
Route::post('/scan', [AttendanceController::class, 'scan'])->name('scan.store');

/*
|--------------------------------------------------------------------------
| Authenticated User Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/attendance', [AdminAttendanceController::class, 'index'])->name('attendance.index');
    Route::delete('/attendance/{attendance}', [AdminAttendanceController::class, 'destroy'])->name('attendance.destroy');
    Route::delete('/attendance/clear/today', [AdminAttendanceController::class, 'clearToday'])->name('attendance.clearToday');
    Route::get('/attendance/{attendance}/note', [AdminAttendanceController::class, 'editNoteForm'])->name('attendance.note.form');
    Route::put('/attendance/{attendance}/note', [AdminAttendanceController::class, 'updateNote'])->name('attendance.note.update');

    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [AdminUserController::class, 'create'])->name('users.create');
    Route::post('/users', [AdminUserController::class, 'store'])->name('users.store');
    Route::get('/users/{user}', [AdminUserController::class, 'show'])->name('users.show');
    Route::get('/users/{user}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [AdminUserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');
    Route::post('/attendance-status/update', [DailyAttendanceStatusController::class, 'update'])
    ->name('attendance-status.update');
    Route::get('/manpower-board-tv', [AdminAttendanceController::class, 'boardTv'])->name('attendance.board-tv');
    
    Route::get('/daily-checklist/wrist-strap/kt-pkwt', [AdminAttendanceController::class, 'dailyChecklistWristStrapKtPkwt'])
    ->name('daily-checklist.wrist-strap.kt-pkwt');

    Route::get('/daily-checklist/wrist-strap/magang-prakerin', [AdminAttendanceController::class, 'dailyChecklistWristStrapMagangPrakerin'])
        ->name('daily-checklist.wrist-strap.magang-prakerin');

    Route::get('/daily-checklist/wrist-strap/kt-pkwt/export', [AdminAttendanceController::class, 'exportDailyChecklistWristStrapKtPkwt'])
        ->name('daily-checklist.wrist-strap.kt-pkwt.export');

    Route::get('/daily-checklist/wrist-strap/magang-prakerin/export', [AdminAttendanceController::class, 'exportDailyChecklistWristStrapMagangPrakerin'])
        ->name('daily-checklist.wrist-strap.magang-prakerin.export');

    Route::post('/attendance/assign-today', [AdminAttendanceController::class, 'assignToday'])
    ->name('attendance.assign-today');
    Route::post('/attendance/remove-assignment', [AdminAttendanceController::class, 'removeAssignment'])
    ->name('attendance.remove-assignment');

    Route::get('/records', [AdminAttendanceController::class, 'records'])
    ->name('records');
    });

require __DIR__.'/auth.php';