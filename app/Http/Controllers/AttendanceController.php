<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class AttendanceController extends Controller
{
    /** GET /api/attendance — list attendance records */
    public function index(Request $request): JsonResponse
    {
        $query = Attendance::with([
            'employee:id,full_name,full_name_ar,employee_code,department_id',
            'employee.department:id,name_ar',
        ]);

        // Filter by date
        if ($request->filled('date')) {
            $query->forDate($request->date);
        }

        // Filter by employee
        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }

        // Filter by month
        if ($request->filled('year') && $request->filled('month')) {
            $query->forMonth((int) $request->year, (int) $request->month);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->byStatus($request->status);
        }

        $records = $query->orderBy('work_date', 'desc')
                         ->paginate($request->get('per_page', 30));

        return response()->json($records);
    }

    /** GET /api/attendance/today — today's attendance summary */
    public function today(): JsonResponse
    {
        $today = now()->toDateString();

        $records = Attendance::with([
            'employee:id,full_name,full_name_ar,employee_code,department_id',
            'employee.department:id,name_ar',
        ])
        ->forDate($today)
        ->orderBy('check_in')
        ->get();

        $summary = [
            'date'    => $today,
            'present' => $records->where('status', 'present')->count(),
            'absent'  => $records->where('status', 'absent')->count(),
            'late'    => $records->where('status', 'late')->count(),
            'total'   => Employee::active()->count(),
            'records' => $records,
        ];

        return response()->json($summary);
    }

    /** GET /api/attendance/monthly-summary — aggregate per employee */
    public function monthlySummary(Request $request): JsonResponse
    {
        $year  = (int) $request->get('year', now()->year);
        $month = (int) $request->get('month', now()->month);

        $records = Attendance::select('employee_id', 'status')
            ->with('employee:id,full_name,full_name_ar,employee_code')
            ->forMonth($year, $month)
            ->get()
            ->groupBy('employee_id')
            ->map(function ($group) {
                $employee = $group->first()->employee;
                return [
                    'employee'     => $employee,
                    'present_days' => $group->where('status', 'present')->count(),
                    'absent_days'  => $group->where('status', 'absent')->count(),
                    'late_days'    => $group->where('status', 'late')->count(),
                    'half_days'    => $group->where('status', 'half_day')->count(),
                    'total_hours'  => $group->sum('working_hours'),
                ];
            })
            ->values();

        return response()->json([
            'year'    => $year,
            'month'   => $month,
            'summary' => $records,
        ]);
    }

    /** POST /api/attendance — manual record */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'employee_id'    => 'required|uuid|exists:employees,id',
            'work_date'      => 'required|date',
            'check_in'       => 'nullable|date_format:H:i',
            'check_out'      => 'nullable|date_format:H:i',
            'status'         => 'required|in:present,absent,late,half_day,holiday',
            'overtime_hours' => 'nullable|numeric|min:0',
            'notes'          => 'nullable|string',
        ]);

        $record = Attendance::updateOrCreate(
            [
                'employee_id' => $validated['employee_id'],
                'work_date'   => $validated['work_date'],
            ],
            array_merge($validated, ['created_by' => $request->user()?->id])
        );

        return response()->json($record->load('employee:id,full_name,full_name_ar'), 201);
    }

    /** PUT /api/attendance/{id} — update a record */
    public function update(Request $request, string $id): JsonResponse
    {
        $record    = Attendance::findOrFail($id);
        $validated = $request->validate([
            'check_in'       => 'nullable|date_format:H:i',
            'check_out'      => 'nullable|date_format:H:i',
            'status'         => 'in:present,absent,late,half_day,holiday',
            'overtime_hours' => 'nullable|numeric|min:0',
            'notes'          => 'nullable|string',
        ]);

        $record->update($validated);
        return response()->json($record);
    }
}
