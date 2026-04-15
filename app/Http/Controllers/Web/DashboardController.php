<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Attendance;
use App\Models\Payroll;
use App\Models\Department;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalEmployees = Employee::count();
        
        $today = now()->toDateString();
        $todayAttendance = Attendance::where('work_date', $today)->count();
        $todayAttendanceRatio = $totalEmployees > 0 ? round(($todayAttendance / $totalEmployees) * 100) : 0;
        
        $totalPayroll = Payroll::where('pay_period_month', now()->month)
                                ->where('pay_period_year', now()->year)
                                ->sum('net_salary');
                                
        // If no payrolls created for this month yet, use sum of base salaries
        if ($totalPayroll == 0) {
            $totalPayroll = Employee::where('is_active', true)->sum('base_salary');
        }
        
        // Total deductions
        $totalDeductions = Payroll::where('pay_period_month', now()->month)
                                    ->where('pay_period_year', now()->year)
                                    ->get()
                                    ->sum(function ($p) {
                                        return $p->social_insurance + $p->tax_deduction + $p->absent_deduction + $p->other_deductions;
                                    });

        // Recent Activities (Mix of recent employees and attendance)
        $recentEmployees = Employee::latest()->take(3)->get()->map(function ($emp) {
            return [
                'title' => 'تمت إضافة موظف جديد',
                'description' => 'انضم "' . $emp->full_name_ar . '" إلى قسم ' . ($emp->department->name_ar ?? 'غير محدد') . '.',
                'time' => $emp->created_at->diffForHumans(),
                'type' => 'employee'
            ];
        });
        
        $recentActivities = $recentEmployees;

        return view('dashboard', compact(
            'totalEmployees',
            'todayAttendance',
            'todayAttendanceRatio',
            'totalPayroll',
            'totalDeductions',
            'recentActivities'
        ));
    }
}
