<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Employee;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $date = $request->get('date', now()->toDateString());
        
        $attendances = Attendance::with('employee.department')
            ->where('work_date', $date)
            ->latest()
            ->paginate(20);
            
        $totalEmployees = Employee::where('is_active', true)->count();
        $presentCount = Attendance::where('work_date', $date)
            ->whereIn('status', ['present', 'late'])
            ->select('employee_id')
            ->distinct()
            ->count();
            
        $lateCount = Attendance::where('work_date', $date)
            ->where('status', 'late')
            ->count();
            
        $absentCount = $totalEmployees - $presentCount;
        $adherenceRate = $totalEmployees > 0 ? round(($presentCount / $totalEmployees) * 100, 1) : 0;

        return view('attendance.index', compact(
            'attendances',
            'presentCount',
            'lateCount',
            'absentCount',
            'adherenceRate',
            'date'
        ));
    }
}
