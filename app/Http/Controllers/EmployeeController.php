<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;

class EmployeeController extends Controller
{
    /** GET /api/employees — list all active employees */
    public function index(Request $request): JsonResponse
    {
        $query = Employee::with('department:id,name,name_ar')
            ->active()
            ->orderBy('full_name');

        // Optional filters
        if ($request->filled('department_id')) {
            $query->byDepartment($request->department_id);
        }

        if ($request->filled('search')) {
            $q = $request->search;
            $query->where(function ($builder) use ($q) {
                $builder->where('full_name', 'ilike', "%{$q}%")
                        ->orWhere('full_name_ar', 'ilike', "%{$q}%")
                        ->orWhere('employee_code', 'ilike', "%{$q}%")
                        ->orWhere('email', 'ilike', "%{$q}%");
            });
        }

        $employees = $query->paginate($request->get('per_page', 20));

        return response()->json($employees);
    }

    /** GET /api/employees/{id} — single employee detail */
    public function show(string $id): JsonResponse
    {
        $employee = Employee::with([
            'department:id,name,name_ar',
            'manager:id,full_name,full_name_ar,job_title',
        ])->findOrFail($id);

        return response()->json($employee);
    }

    /** POST /api/employees — create new employee */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'full_name'       => 'required|string|max:255',
            'full_name_ar'    => 'nullable|string|max:255',
            'email'           => 'required|email|unique:employees,email',
            'phone'           => 'nullable|string|max:20',
            'national_id'     => 'nullable|string|unique:employees,national_id',
            'gender'          => 'nullable|in:male,female',
            'date_of_birth'   => 'nullable|date',
            'hire_date'       => 'required|date',
            'department_id'   => 'nullable|uuid|exists:departments,id',
            'job_title'       => 'nullable|string|max:255',
            'job_title_ar'    => 'nullable|string|max:255',
            'employment_type' => 'in:full_time,part_time,contract,intern',
            'base_salary'     => 'required|numeric|min:0',
            'bank_account'    => 'nullable|string',
            'address'         => 'nullable|string',
        ]);

        // Auto-generate employee code
        $validated['employee_code'] = $this->generateEmployeeCode();

        $employee = Employee::create($validated);

        return response()->json($employee->load('department:id,name,name_ar'), 201);
    }

    /** PUT /api/employees/{id} — update employee */
    public function update(Request $request, string $id): JsonResponse
    {
        $employee = Employee::findOrFail($id);

        $validated = $request->validate([
            'full_name'       => 'sometimes|string|max:255',
            'full_name_ar'    => 'nullable|string|max:255',
            'email'           => "sometimes|email|unique:employees,email,{$id}",
            'phone'           => 'nullable|string|max:20',
            'national_id'     => "nullable|string|unique:employees,national_id,{$id}",
            'gender'          => 'nullable|in:male,female',
            'date_of_birth'   => 'nullable|date',
            'hire_date'       => 'sometimes|date',
            'termination_date'=> 'nullable|date',
            'department_id'   => 'nullable|uuid|exists:departments,id',
            'job_title'       => 'nullable|string|max:255',
            'job_title_ar'    => 'nullable|string|max:255',
            'employment_type' => 'in:full_time,part_time,contract,intern',
            'base_salary'     => 'sometimes|numeric|min:0',
            'bank_account'    => 'nullable|string',
            'address'         => 'nullable|string',
            'avatar_url'      => 'nullable|url',
            'is_active'       => 'boolean',
            'notes'           => 'nullable|string',
        ]);

        $employee->update($validated);

        return response()->json($employee->load('department:id,name,name_ar'));
    }

    /** DELETE /api/employees/{id} — soft-deactivate */
    public function destroy(string $id): JsonResponse
    {
        $employee = Employee::findOrFail($id);
        $employee->update(['is_active' => false]);

        return response()->json(['message' => 'Employee deactivated successfully']);
    }

    /** GET /api/departments — list all departments */
    public function departments(): JsonResponse
    {
        $departments = Department::active()
            ->with('manager:id,full_name,full_name_ar')
            ->withCount('employees')
            ->orderBy('name_ar')
            ->get();

        return response()->json($departments);
    }

    private function generateEmployeeCode(): string
    {
        $year = now()->year;
        $count = Employee::whereYear('created_at', $year)->count() + 1;
        return "EMP-{$year}-" . str_pad($count, 4, '0', STR_PAD_LEFT);
    }
}
