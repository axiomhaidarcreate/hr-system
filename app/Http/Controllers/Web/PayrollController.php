<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Payroll;
use App\Models\Employee;
use Illuminate\Http\Request;

class PayrollController extends Controller
{
    public function index(Request $request)
    {
        $periodMonth = $request->get('month', now()->month);
        $periodYear = $request->get('year', now()->year);

        $statusFilter = $request->get('status', 'all');

        $query = Employee::where('is_active', true)->with(['department', 'payrolls' => function($q) use ($periodMonth, $periodYear) {
            $q->where('pay_period_month', $periodMonth)->where('pay_period_year', $periodYear);
        }]);
            
        if ($statusFilter === 'paid') {
            $query->whereHas('payrolls', function($q) use ($periodMonth, $periodYear) {
                $q->where('pay_period_month', $periodMonth)
                  ->where('pay_period_year', $periodYear)
                  ->where('status', 'paid');
            });
        } elseif ($statusFilter === 'pending') {
            $query->where(function($q) use ($periodMonth, $periodYear) {
                $q->whereDoesntHave('payrolls', function($sq) use ($periodMonth, $periodYear) {
                       $sq->where('pay_period_month', $periodMonth)->where('pay_period_year', $periodYear);
                   })
                  ->orWhereHas('payrolls', function($sq) use ($periodMonth, $periodYear) {
                       $sq->where('pay_period_month', $periodMonth)
                          ->where('pay_period_year', $periodYear)
                          ->where('status', 'draft');
                  });
            });
        }

        $employeesList = $query->paginate(20)->appends($request->all());

        $totalSalaries = Payroll::where('pay_period_month', $periodMonth)
            ->where('pay_period_year', $periodYear)
            ->sum('net_salary');

        // If no salaries exist, give the potential sum
        if ($totalSalaries == 0) {
            $totalSalaries = Employee::where('is_active', true)->sum('base_salary');
        }

        $totalDeductions = Payroll::where('pay_period_month', $periodMonth)
            ->where('pay_period_year', $periodYear)
            ->get()
            ->sum(function ($p) {
                return $p->social_insurance + $p->tax_deduction + $p->absent_deduction + $p->other_deductions;
            });

        $processedCount = Payroll::where('pay_period_month', $periodMonth)
            ->where('pay_period_year', $periodYear)
            ->count();

        $totalEmployees = Employee::where('is_active', true)->count();
        
        $pendingCount = Payroll::where('pay_period_month', $periodMonth)
            ->where('pay_period_year', $periodYear)
            ->where('status', 'draft')
            ->count();
            
        // If no records generated yet, all active employees are pending
        if ($processedCount == 0) {
            $pendingCount = $totalEmployees;
        }

        $paidEmployeeIds = Payroll::where('pay_period_month', $periodMonth)
            ->where('pay_period_year', $periodYear)
            ->pluck('employee_id');

        $unpaidEmployees = Employee::where('is_active', true)
            ->whereNotIn('id', $paidEmployeeIds)
            ->get();

        return view('payroll.index', compact(
            'totalSalaries',
            'totalDeductions',
            'processedCount',
            'totalEmployees',
            'pendingCount',
            'periodMonth',
            'periodYear',
            'employeesList',
            'statusFilter'
        ));
    }

    public function process(Request $request)
    {
        $periodMonth = $request->input('month', now()->month);
        $periodYear = $request->input('year', now()->year);
        $employeeId = $request->input('employee_id');
        $deductionsAmount = (float) $request->input('deductions', 0);
        $loansAmount = (float) $request->input('loans', 0);

        $query = Employee::where('is_active', true);
        if ($employeeId && $employeeId !== 'all') {
            $query->where('id', $employeeId);
        }
        $employees = $query->get();
        
        $processed = 0;

        $absenceSetting = (float) \App\Models\Setting::get('absence_deduction', 0);
        $lateSetting = (float) \App\Models\Setting::get('late_deduction', 0);

        foreach ($employees as $employee) {
            $exists = Payroll::where('employee_id', $employee->id)
                ->where('pay_period_month', $periodMonth)
                ->where('pay_period_year', $periodYear)
                ->exists();

            if (!$exists) {
                // Check automated attendance deductions
                $absentDays = \App\Models\Attendance::where('employee_id', $employee->id)
                    ->where('status', 'absent')
                    ->forMonth($periodYear, $periodMonth)->count();
                $lateDays = \App\Models\Attendance::where('employee_id', $employee->id)
                    ->where('status', 'late')
                    ->forMonth($periodYear, $periodMonth)->count();

                $autoAbsentDeduction = ($absentDays * $absenceSetting) + ($lateDays * $lateSetting);

                // Check automated loan deductions
                $leaveReqs = \App\Models\LeaveRequest::where('employee_id', $employee->id)
                    ->where('leave_type', 'loan')
                    ->where('status', 'approved')
                    ->get();
                
                $totalBorrowed = 0;
                $monthlyInstallmentToApply = 0;
                
                foreach($leaveReqs as $req) {
                    preg_match('/بقيمة\s*([\d\.]+)/', $req->reason, $amtMatch);
                    $amt = isset($amtMatch[1]) ? (float)$amtMatch[1] : 0;
                    
                    $months = 1;
                    preg_match('/تسدد على\s*(.*?)\s*-/', $req->reason, $monMatch);
                    if (isset($monMatch[1])) {
                        $str = trim($monMatch[1]);
                        if (str_contains($str, 'شهران') || str_contains($str, 'شهرين')) $months = 2;
                        elseif (str_contains($str, '3')) $months = 3;
                        elseif (str_contains($str, '6')) $months = 6;
                        elseif (str_contains($str, '12')) $months = 12;
                    }
                    
                    $totalBorrowed += $amt;
                    if ($months > 0) {
                        $monthlyInstallmentToApply += ($amt / $months);
                    }
                }
                
                $totalPaid = \App\Models\Payroll::where('employee_id', $employee->id)->sum('other_deductions');
                $remainingLoan = $totalBorrowed - $totalPaid;
                
                $autoLoanAmount = 0;
                if ($remainingLoan > 0) {
                    $autoLoanAmount = min($monthlyInstallmentToApply, $remainingLoan);
                }

                $finalAbsentDeduction = $deductionsAmount + $autoAbsentDeduction;
                $finalLoansDeduction = $loansAmount + $autoLoanAmount;

                $socialInsurance = 0; 
                $grossSalary = $employee->base_salary;
                $netSalary = $grossSalary - $socialInsurance - $finalAbsentDeduction - $finalLoansDeduction;

                Payroll::create([
                    'employee_id' => $employee->id,
                    'pay_period_month' => $periodMonth,
                    'pay_period_year' => $periodYear,
                    'basic_salary' => $employee->base_salary,
                    'housing_allowance' => 0,
                    'transport_allowance' => 0,
                    'other_allowances' => 0,
                    'gross_salary' => $grossSalary,
                    'social_insurance' => $socialInsurance,
                    'tax_deduction' => 0,
                    'absent_deduction' => $finalAbsentDeduction,
                    'other_deductions' => $finalLoansDeduction,
                    'net_salary' => $netSalary,
                    'working_days' => 30, // Default 30 for now
                    'absent_days' => $absentDays,
                    'status' => 'paid',
                    'paid_at' => now(),
                ]);
                $processed++;
            }
        }

        return redirect()->back()->with('success', "تم صرف وتسجيل رواتب $processed موظف بنجاح (حالة: مدفوع).");
    }

    public function markAsPaid(Payroll $payroll)
    {
        $payroll->update([
            'status' => 'paid',
            'paid_at' => now()
        ]);
        
        return redirect()->back()->with('success', 'تم صرف الراتب وتغيير حالته إلى مدفوع بنجاح.');
    }
}
