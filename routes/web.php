<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\EmployeeDocumentController;
use App\Http\Controllers\LeaveRequestController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

// Guests: login only (no registration route exists)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
});

Route::get('/', fn () => redirect()->route('dashboard'));

Route::middleware(['auth', 'role:admin,hr,employee'])->group(function () {

    // ---------- Everyone ----------
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::post('/heartbeat', fn () => response()->noContent())->name('heartbeat');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/account', [AccountController::class, 'edit'])->name('account.edit');
    Route::put('/account/password', [AccountController::class, 'updatePassword'])->name('account.password');

    Route::post('/attendance/time-in', [AttendanceController::class, 'timeIn'])->name('attendance.in');
    Route::post('/attendance/time-out', [AttendanceController::class, 'timeOut'])->name('attendance.out');

    Route::get('/leaves', [LeaveRequestController::class, 'index'])->name('leaves.index');
    Route::get('/leaves/create', [LeaveRequestController::class, 'create'])->name('leaves.create');
    Route::post('/leaves', [LeaveRequestController::class, 'store'])->name('leaves.store');
    Route::delete('/leaves/{leave}', [LeaveRequestController::class, 'destroy'])->name('leaves.destroy');

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/read-all', [NotificationController::class, 'readAll'])->name('notifications.readAll');
    Route::get('/notifications/{id}', [NotificationController::class, 'open'])->name('notifications.open');

    // Payroll: managers see all, employees only their own paid payslips (PayrollPolicy)
    Route::get('/payroll', [PayrollController::class, 'index'])->name('payroll.index');
    Route::get('/payroll/{payroll}', [PayrollController::class, 'show'])->whereNumber('payroll')->name('payroll.show');

    // ---------- ADMIN only (declared BEFORE the HR group so /employees/create is matched first) ----------
    Route::middleware('role:admin')->group(function () {
        Route::resource('departments', DepartmentController::class)->except('show');
        Route::resource('employees', EmployeeController::class)->only(['create', 'store', 'destroy']);
        Route::delete('/attendance/{attendance}', [AttendanceController::class, 'destroy'])->name('attendance.destroy');
        Route::delete('/payroll/{payroll}', [PayrollController::class, 'destroy'])->name('payroll.destroy');
    });

    // ---------- ADMIN + HR ----------
    Route::middleware('role:admin,hr')->group(function () {
        Route::resource('employees', EmployeeController::class)->only(['index', 'show', 'edit', 'update']);

        Route::post('/employees/{employee}/documents', [EmployeeDocumentController::class, 'store'])->name('documents.store');
        Route::get('/documents/{document}/download', [EmployeeDocumentController::class, 'download'])->name('documents.download');
        Route::delete('/documents/{document}', [EmployeeDocumentController::class, 'destroy'])->name('documents.destroy');

        Route::patch('/leaves/{leave}', [LeaveRequestController::class, 'review'])->name('leaves.review');

        Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
        Route::get('/attendance/{attendance}/edit', [AttendanceController::class, 'edit'])->name('attendance.edit');
        Route::put('/attendance/{attendance}', [AttendanceController::class, 'update'])->name('attendance.update');

        Route::get('/payroll/create', [PayrollController::class, 'create'])->name('payroll.create');
        Route::post('/payroll', [PayrollController::class, 'store'])->name('payroll.store');
        Route::post('/payroll/generate', [PayrollController::class, 'generate'])->name('payroll.generate');
        Route::get('/payroll/{payroll}/edit', [PayrollController::class, 'edit'])->name('payroll.edit');
        Route::put('/payroll/{payroll}', [PayrollController::class, 'update'])->name('payroll.update');

        Route::prefix('reports')->name('reports.')->group(function () {
            Route::get('/', [ReportController::class, 'index'])->name('index');
            Route::get('/employees', [ReportController::class, 'employees'])->name('employees');
            Route::get('/attendance', [ReportController::class, 'attendance'])->name('attendance');
            Route::get('/leaves', [ReportController::class, 'leaves'])->name('leaves');
            Route::get('/payroll', [ReportController::class, 'payroll'])->name('payroll');
            Route::get('/departments', [ReportController::class, 'departments'])->name('departments');
        });
    });
});