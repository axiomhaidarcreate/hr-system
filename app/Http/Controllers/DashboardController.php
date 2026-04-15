<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\Payroll;
use App\Models\Notification;
use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * GET /api/dashboard/stats
     * Returns key HR metrics for the admin dashboard.
     */
    public function stats(): JsonResponse
    {
        $today = now()->toDateString();
        $year  = now()->year;
        $month = now()->month;

        // Employee stats
        $totalEmployees  = Employee::active()->count();
        $newThisMonth    = Employee::active()
            ->whereMonth('hire_date', $month)
            ->whereYear('hire_date', $year)
            ->count();

        // Attendance today
        $presentToday = Attendance::forDate($today)->byStatus('present')->count();
        $absentToday  = Attendance::forDate($today)->byStatus('absent')->count();
        $lateToday    = Attendance::forDate($today)->byStatus('late')->count();

        // Attendance rate
        $attendanceRate = $totalEmployees > 0
            ? round(($presentToday / $totalEmployees) * 100, 1)
            : 0;

        // Leave requests
        $pendingLeave   = LeaveRequest::pending()->count();
        $approvedLeave  = LeaveRequest::byStatus('approved')
            ->whereMonth('created_at', $month)
            ->whereYear('created_at', $year)
            ->count();

        // Payroll this month
        $payrollSummary = Payroll::forPeriod($year, $month)->get();
        $totalNetSalary = $payrollSummary->sum('net_salary');
        $paidCount      = $payrollSummary->where('status', 'paid')->count();
        $draftCount     = $payrollSummary->where('status', 'draft')->count();

        // Monthly attendance trend (last 7 days)
        $attendanceTrend = Attendance::select(
                'work_date',
                DB::raw("COUNT(*) FILTER (WHERE status = 'present') as present"),
                DB::raw("COUNT(*) FILTER (WHERE status = 'absent')  as absent"),
                DB::raw("COUNT(*) FILTER (WHERE status = 'late')    as late")
            )
            ->where('work_date', '>=', now()->subDays(6)->toDateString())
            ->where('work_date', '<=', $today)
            ->groupBy('work_date')
            ->orderBy('work_date')
            ->get();

        // Department headcount
        $departmentStats = Employee::active()
            ->with('department:id,name,name_ar')
            ->select('department_id', DB::raw('count(*) as count'))
            ->groupBy('department_id')
            ->get()
            ->map(fn ($row) => [
                'department' => $row->department,
                'count'      => $row->count,
            ]);

        return response()->json([
            'employees' => [
                'total'      => $totalEmployees,
                'new_month'  => $newThisMonth,
            ],
            'attendance_today' => [
                'present'          => $presentToday,
                'absent'           => $absentToday,
                'late'             => $lateToday,
                'attendance_rate'  => $attendanceRate,
            ],
            'leave_requests' => [
                'pending'  => $pendingLeave,
                'approved' => $approvedLeave,
            ],
            'payroll' => [
                'total_net'   => $totalNetSalary,
                'paid_count'  => $paidCount,
                'draft_count' => $draftCount,
                'period'      => "{$month}/{$year}",
            ],
            'attendance_trend'  => $attendanceTrend,
            'department_stats'  => $departmentStats,
        ]);
    }

    /**
     * GET /api/dashboard/announcements
     */
    public function announcements(): JsonResponse
    {
        $announcements = Announcement::active()
            ->orderByDesc('is_pinned')
            ->orderByDesc('published_at')
            ->limit(10)
            ->get();

        return response()->json($announcements);
    }

    /**
     * POST /api/dashboard/announcements
     */
    public function createAnnouncement(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'title_ar'    => 'nullable|string|max:255',
            'body'        => 'required|string',
            'body_ar'     => 'nullable|string',
            'is_pinned'   => 'boolean',
            'target_role' => 'nullable|in:admin,accountant,employee',
            'expires_at'  => 'nullable|date|after:now',
        ]);

        $announcement = Announcement::create(array_merge($validated, [
            'published_by' => $request->user()?->id,
            'published_at' => now(),
        ]));

        return response()->json($announcement, 201);
    }

    /**
     * GET /api/dashboard/reports/attendance
     * Monthly attendance report export data
     */
    public function attendanceReport(Request $request): JsonResponse
    {
        $year  = (int) $request->get('year', now()->year);
        $month = (int) $request->get('month', now()->month);

        $data = Employee::active()
            ->with([
                'department:id,name_ar',
                'attendance' => fn ($q) => $q->forMonth($year, $month),
            ])
            ->get()
            ->map(fn ($emp) => [
                'employee_code' => $emp->employee_code,
                'full_name_ar'  => $emp->full_name_ar ?? $emp->full_name,
                'department'    => $emp->department?->name_ar,
                'present_days'  => $emp->attendance->where('status', 'present')->count(),
                'absent_days'   => $emp->attendance->where('status', 'absent')->count(),
                'late_days'     => $emp->attendance->where('status', 'late')->count(),
                'total_hours'   => round($emp->attendance->sum('working_hours'), 2),
            ]);

        return response()->json([
            'period' => "{$month}/{$year}",
            'data'   => $data,
        ]);
    }
}
