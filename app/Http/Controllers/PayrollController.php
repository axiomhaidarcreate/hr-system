<?php

namespace App\Http\Controllers;

use App\Models\Payroll;
use App\Models\Employee;
use App\Models\Attendance;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class PayrollController extends Controller
{
    /** GET /api/payroll — list payroll records, filterable by period & status */
    public function index(Request $request): JsonResponse
    {
        $query = Payroll::with([
            'employee:id,full_name,full_name_ar,employee_code,department_id',
            'employee.department:id,name_ar',
        ]);

        if ($request->filled('year') && $request->filled('month')) {
            $query->forPeriod((int) $request->year, (int) $request->month);
        }

        if ($request->filled('status')) {
            $query->byStatus($request->status);
        }

        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }

        $records = $query->orderBy('pay_period_year', 'desc')
                         ->orderBy('pay_period_month', 'desc')
                         ->paginate($request->get('per_page', 30));

        return response()->json($records);
    }

    /** GET /api/payroll/summary — totals for a period */
    public function summary(Request $request): JsonResponse
    {
        $year  = (int) $request->get('year', now()->year);
        $month = (int) $request->get('month', now()->month);

        $records = Payroll::forPeriod($year, $month)->get();

        return response()->json([
            'year'             => $year,
            'month'            => $month,
            'total_employees'  => $records->count(),
            'total_gross'      => $records->sum('gross_salary'),
            'total_net'        => $records->sum('net_salary'),
            'total_deductions' => $records->sum('social_insurance')
                                + $records->sum('tax_deduction')
                                + $records->sum('other_deductions'),
            'total_bonuses'    => $records->sum('bonuses'),
            'paid_count'       => $records->where('status', 'paid')->count(),
            'approved_count'   => $records->where('status', 'approved')->count(),
            'draft_count'      => $records->where('status', 'draft')->count(),
        ]);
    }

    /** GET /api/payroll/{id} — single payslip */
    public function show(string $id): JsonResponse
    {
        $record = Payroll::with([
            'employee:id,full_name,full_name_ar,employee_code,job_title,bank_account,department_id',
            'employee.department:id,name,name_ar',
        ])->findOrFail($id);

        return response()->json($record);
    }

    /**
     * POST /api/payroll/generate
     * Auto-generate payroll for all active employees for a given month.
     */
    public function generate(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'year'  => 'required|integer|min:2020|max:2100',
            'month' => 'required|integer|min:1|max:12',
        ]);

        $year  = $validated['year'];
        $month = $validated['month'];

        // Check if already generated
        $existing = Payroll::forPeriod($year, $month)->count();
        if ($existing > 0) {
            return response()->json([
                'message' => "Payroll for {$year}/{$month} already exists ({$existing} records). Delete them first or use update.",
            ], 422);
        }

        $employees = Employee::active()->get();
        $records   = [];

        foreach ($employees as $emp) {
            // Calculate absent days from attendance
            $absentDays = Attendance::where('employee_id', $emp->id)
                ->forMonth($year, $month)
                ->where('status', 'absent')
                ->count();

            $workingDays = Attendance::where('employee_id', $emp->id)
                ->forMonth($year, $month)
                ->whereIn('status', ['present', 'late', 'half_day'])
                ->count();

            $dailyRate      = $emp->base_salary / 26; // 26 working days
            $absentDeduction = round($absentDays * $dailyRate, 2);
            $socialInsurance = round($emp->base_salary * 0.0975, 2); // 9.75%

            $grossSalary = $emp->base_salary;
            $netSalary   = $grossSalary - $socialInsurance - $absentDeduction;

            $records[] = [
                'id'                 => \Illuminate\Support\Str::uuid()->toString(),
                'employee_id'        => $emp->id,
                'pay_period_year'    => $year,
                'pay_period_month'   => $month,
                'basic_salary'       => $emp->base_salary,
                'gross_salary'       => $grossSalary,
                'social_insurance'   => $socialInsurance,
                'absent_deduction'   => $absentDeduction,
                'net_salary'         => max(0, $netSalary),
                'working_days'       => $workingDays,
                'absent_days'        => $absentDays,
                'status'             => 'draft',
                'created_at'         => now(),
                'updated_at'         => now(),
            ];
        }

        Payroll::insert($records);

        return response()->json([
            'message'  => "Generated payroll for {$month}/{$year}",
            'count'    => count($records),
        ], 201);
    }

    /** POST /api/payroll/{id}/approve */
    public function approve(string $id): JsonResponse
    {
        $record = Payroll::findOrFail($id);

        if ($record->status !== 'draft') {
            return response()->json(['message' => 'Only draft payrolls can be approved'], 422);
        }

        $record->update([
            'status'      => 'approved',
            'approved_by' => request()->user()?->id,
            'approved_at' => now(),
        ]);

        return response()->json($record);
    }

    /** POST /api/payroll/{id}/mark-paid */
    public function markPaid(string $id): JsonResponse
    {
        $record = Payroll::with('employee')->findOrFail($id);

        if ($record->status !== 'approved') {
            return response()->json(['message' => 'Only approved payrolls can be marked as paid'], 422);
        }

        $record->update([
            'status'  => 'paid',
            'paid_at' => now(),
        ]);

        // Notify employee
        if ($record->employee?->user_id) {
            Notification::create([
                'user_id'       => $record->employee->user_id,
                'title'         => 'Salary Paid',
                'title_ar'      => 'تم صرف الراتب',
                'body'          => "Your salary for {$record->pay_period_month}/{$record->pay_period_year} has been paid. Net: {$record->net_salary}",
                'body_ar'       => "تم صرف راتبك لشهر {$record->pay_period_month}/{$record->pay_period_year}. الصافي: {$record->net_salary}",
                'type'          => 'salary',
                'related_id'    => $record->id,
                'related_table' => 'payroll',
                'is_read'       => false,
            ]);
        }

        return response()->json($record);
    }

    /** POST /api/payroll/bulk-approve  */
    public function bulkApprove(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'year'  => 'required|integer',
            'month' => 'required|integer',
        ]);

        $count = Payroll::forPeriod($validated['year'], $validated['month'])
            ->byStatus('draft')
            ->update([
                'status'      => 'approved',
                'approved_by' => $request->user()?->id,
                'approved_at' => now(),
            ]);

        return response()->json(['message' => "Approved {$count} payroll records"]);
    }

    /** POST /api/payroll/bulk-mark-paid */
    public function bulkMarkPaid(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'year'  => 'required|integer',
            'month' => 'required|integer',
        ]);

        $count = Payroll::forPeriod($validated['year'], $validated['month'])
            ->byStatus('approved')
            ->update([
                'status'  => 'paid',
                'paid_at' => now(),
            ]);

        return response()->json(['message' => "Marked {$count} payroll records as paid"]);
    }
}
