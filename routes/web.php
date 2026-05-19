<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LearningTaskController;
use App\Http\Controllers\PerformanceController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RemedialController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::get('/dashboard', DashboardController::class)
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('students', [StudentController::class, 'index'])
        ->middleware('role:teacher,admin')
        ->name('students.index');
    Route::get('students/create', [StudentController::class, 'create'])
        ->middleware('role:admin')
        ->name('students.create');
    Route::post('students', [StudentController::class, 'store'])
        ->middleware('role:admin')
        ->name('students.store');
    Route::get('students/{student}', [StudentController::class, 'show'])
        ->middleware('role:teacher,admin')
        ->name('students.show');
    Route::get('students/{student}/edit', [StudentController::class, 'edit'])
        ->middleware('role:admin')
        ->name('students.edit');
    Route::put('students/{student}', [StudentController::class, 'update'])
        ->middleware('role:admin')
        ->name('students.update');
    Route::delete('students/{student}', [StudentController::class, 'destroy'])
        ->middleware('role:admin')
        ->name('students.destroy');

    Route::post('students/{student}/performance', [PerformanceController::class, 'store'])
        ->middleware('role:teacher,admin')
        ->name('performance.store');

    Route::get('/attendance', [AttendanceController::class, 'index'])
        ->middleware('role:teacher,admin')
        ->name('attendance.index');
    Route::post('/attendance', [AttendanceController::class, 'store'])
        ->middleware('role:teacher,admin')
        ->name('attendance.store');

    Route::get('/remedial', [RemedialController::class, 'index'])->name('remedial.index');
    Route::post('/remedial', [RemedialController::class, 'store'])
        ->middleware('role:teacher,admin')
        ->name('remedial.store');
    Route::patch('/remedial/{remedial}', [RemedialController::class, 'update'])
        ->middleware('role:teacher,admin')
        ->name('remedial.update');

    Route::post('/assignments', [AssignmentController::class, 'store'])
        ->middleware('role:teacher,admin')
        ->name('assignments.store');

    Route::post('/tasks', [LearningTaskController::class, 'store'])
        ->middleware('role:teacher,admin')
        ->name('tasks.store');
    Route::patch('/tasks/{task}', [LearningTaskController::class, 'update'])->name('tasks.update');

    Route::get('/reports/download', [AdminController::class, 'report'])
        ->middleware('role:teacher,admin')
        ->name('reports.download');

    Route::prefix('admin')->middleware('role:admin')->name('admin.')->group(function () {
        Route::get('/users', [AdminController::class, 'users'])->name('users');
        Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
        Route::delete('/users/{user}', [AdminController::class, 'destroyUser'])->name('users.destroy');
        Route::get('/reports/download', [AdminController::class, 'report'])->name('reports.download');
    });
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
