<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\LeaveRequestController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NotificationController;

/*
|--------------------------------------------------------------------------
| API Routes — HR System
| All routes are prefixed with /api automatically
|
| Auth Middleware Stack:
|   supabase.auth  → verifies Supabase JWT Bearer token
|   role:admin     → requires admin role
|   role:admin,accountant → requires admin or accountant role
|--------------------------------------------------------------------------
*/

// ─── Public Health Check ────────────────────────────────────────────────
Route::get('/health', fn () => response()->json([
    'status' => 'ok',
    'app'    => config('app.name'),
    'ts'     => now()->toIso8601String(),
]));

// ─── Protected Routes ───────────────────────────────────────────────────
Route::middleware(['supabase.auth'])->group(function () {

    // ── Dashboard ──────────────────────────────────────────────────────
    Route::middleware(['role:admin,accountant'])->group(function () {
        Route::get('/dashboard/stats',               [DashboardController::class, 'stats']);
        Route::get('/dashboard/announcements',       [DashboardController::class, 'announcements']);
        Route::post('/dashboard/announcements',      [DashboardController::class, 'createAnnouncement']);
        Route::get('/dashboard/reports/attendance',  [DashboardController::class, 'attendanceReport']);
    });

    // ── Employees ──────────────────────────────────────────────────────
    Route::get('/departments',              [EmployeeController::class, 'departments']);

    Route::middleware(['role:admin,accountant'])->group(function () {
        Route::get('/employees',            [EmployeeController::class, 'index']);
        Route::get('/employees/{id}',       [EmployeeController::class, 'show']);
    });

    Route::middleware(['role:admin'])->group(function () {
        Route::post('/employees',           [EmployeeController::class, 'store']);
        Route::put('/employees/{id}',       [EmployeeController::class, 'update']);
        Route::delete('/employees/{id}',    [EmployeeController::class, 'destroy']);
    });

    // ── Attendance ─────────────────────────────────────────────────────
    Route::middleware(['role:admin,accountant'])->group(function () {
        Route::get('/attendance',                    [AttendanceController::class, 'index']);
        Route::get('/attendance/today',              [AttendanceController::class, 'today']);
        Route::get('/attendance/monthly-summary',    [AttendanceController::class, 'monthlySummary']);
        Route::post('/attendance',                   [AttendanceController::class, 'store']);
        Route::put('/attendance/{id}',               [AttendanceController::class, 'update']);
    });

    // ── Leave Requests ─────────────────────────────────────────────────
    Route::middleware(['role:admin,accountant'])->group(function () {
        Route::get('/leave-requests',                [LeaveRequestController::class, 'index']);
        Route::get('/leave-requests/pending',        [LeaveRequestController::class, 'pending']);
        Route::get('/leave-requests/{id}',           [LeaveRequestController::class, 'show']);
        Route::post('/leave-requests/{id}/approve',  [LeaveRequestController::class, 'approve']);
        Route::post('/leave-requests/{id}/reject',   [LeaveRequestController::class, 'reject']);
    });

    // ── Payroll ────────────────────────────────────────────────────────
    Route::middleware(['role:admin,accountant'])->group(function () {
        Route::get('/payroll',                       [PayrollController::class, 'index']);
        Route::get('/payroll/summary',               [PayrollController::class, 'summary']);
        Route::get('/payroll/{id}',                  [PayrollController::class, 'show']);
        Route::post('/payroll/{id}/approve',         [PayrollController::class, 'approve']);
        Route::post('/payroll/{id}/mark-paid',       [PayrollController::class, 'markPaid']);
    });

    Route::middleware(['role:admin'])->group(function () {
        Route::post('/payroll/generate',             [PayrollController::class, 'generate']);
        Route::post('/payroll/bulk-approve',         [PayrollController::class, 'bulkApprove']);
        Route::post('/payroll/bulk-mark-paid',       [PayrollController::class, 'bulkMarkPaid']);
    });

    // ── Notifications ──────────────────────────────────────────────────
    Route::get('/notifications',                     [NotificationController::class, 'index']);
    Route::get('/notifications/unread-count',        [NotificationController::class, 'unreadCount']);
    Route::patch('/notifications/{id}/read',         [NotificationController::class, 'markRead']);
    Route::patch('/notifications/mark-all-read',     [NotificationController::class, 'markAllRead']);

    Route::middleware(['role:admin,accountant'])->group(function () {
        Route::post('/notifications/broadcast',      [NotificationController::class, 'broadcast']);
    });
});
