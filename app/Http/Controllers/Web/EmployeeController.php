<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::with('department')->latest()->paginate(10);
        
        $totalEmployees = Employee::count();
        $fullTime = Employee::where('is_active', true)->count();
        $recentApplications = 0; // Placeholder
        
        $today = now()->toDateString();
        $absentToday = Employee::whereDoesntHave('attendance', function ($query) use ($today) {
            $query->where('work_date', $today);
        })->where('is_active', true)->count();

        return view('employees.index', compact(
            'employees',
            'totalEmployees',
            'fullTime',
            'recentApplications',
            'absentToday'
        ));
    }

    public function create()
    {
        return view('employees.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name_ar' => 'required|string|max:255',
            'full_name' => 'required|string|max:255',
            'employee_code' => 'required|string|min:6|unique:employees,employee_code',
            'password' => 'required|string|min:6',
            'email' => 'required|email|unique:employees,email',
            'phone' => 'required|string',
            'national_id' => 'nullable|string',
            'hire_date' => 'required|date',
            'base_salary' => 'required|numeric',
            'department_id' => 'nullable|exists:departments,id',
            'employment_type' => 'nullable|string',
            'is_active' => 'required|boolean',
            'avatar' => 'nullable|image|max:2048',
        ]);

        $userPassword = $validated['password'];
        // Keep password in employees table for admin visibility

        if ($request->hasFile('avatar')) {
            $path = $request->file('avatar')->store('', 'supabase');
            $validated['avatar_url'] = \Illuminate\Support\Facades\Storage::disk('supabase')->url($path);
        }

        // Create user in Supabase Auth
        $supabaseUrl = env('SUPABASE_API_URL');
        $supabaseKey = env('SUPABASE_SERVICE_ROLE_KEY');
        
        if ($supabaseUrl && $supabaseKey) {
            $response = \Illuminate\Support\Facades\Http::withHeaders([
                'apikey' => $supabaseKey,
                'Authorization' => "Bearer {$supabaseKey}",
                'Content-Type' => 'application/json',
            ])->post("{$supabaseUrl}/auth/v1/admin/users", [
                'email' => $validated['email'],
                'password' => $userPassword,
                'email_confirm' => true,
                'user_metadata' => [
                    'full_name' => $validated['full_name_ar'] ?? $validated['full_name'],
                    'role' => 'employee'
                ]
            ]);

            if ($response->successful()) {
                $validated['user_id'] = $response->json('id');
            } else {
                \Illuminate\Support\Facades\Log::error('Supabase user creation failed: ' . $response->body());
            }
        }

        Employee::create($validated);

        return redirect()->route('employees.index')->with('success', 'تم إضافة الموظف بنجاح.');
    }

    public function edit(Employee $employee)
    {
        return view('employees.edit', compact('employee'));
    }

    public function update(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'full_name_ar' => 'required|string|max:255',
            'full_name' => 'required|string|max:255',
            'employee_code' => 'required|string|unique:employees,employee_code,' . $employee->id,
            'password' => 'nullable|string|min:6',
            'email' => 'required|email|unique:employees,email,' . $employee->id,
            'phone' => 'required|string',
            'national_id' => 'nullable|string',
            'hire_date' => 'required|date',
            'base_salary' => 'required|numeric',
            'department_id' => 'nullable|exists:departments,id',
            'employment_type' => 'nullable|string',
            'is_active' => 'required|boolean',
            'avatar' => 'nullable|image|max:2048',
        ]);

        // Handle password update
        $newPassword = $validated['password'] ?? null;
        if (!$newPassword) {
            // Keep old password if no new one provided
            unset($validated['password']);
        }

        // Update password in Supabase Auth if changed
        if ($newPassword && $employee->user_id) {
            $supabaseUrl = env('SUPABASE_API_URL');
            $supabaseKey = env('SUPABASE_SERVICE_ROLE_KEY');
            if ($supabaseUrl && $supabaseKey) {
                \Illuminate\Support\Facades\Http::withHeaders([
                    'apikey' => $supabaseKey,
                    'Authorization' => "Bearer {$supabaseKey}",
                    'Content-Type' => 'application/json',
                ])->put("{$supabaseUrl}/auth/v1/admin/users/{$employee->user_id}", [
                    'password' => $newPassword,
                ]);
            }
        }

        if ($request->hasFile('avatar')) {
            $path = $request->file('avatar')->store('', 'supabase');
            $validated['avatar_url'] = \Illuminate\Support\Facades\Storage::disk('supabase')->url($path);
        }

        $employee->update($validated);

        return redirect()->route('employees.index')->with('success', 'تم تحديث بيانات الموظف بنجاح.');
    }

    public function destroy(Employee $employee)
    {
        // Delete from Supabase Auth first
        if ($employee->user_id) {
            $supabaseUrl = env('SUPABASE_API_URL');
            $supabaseKey = env('SUPABASE_SERVICE_ROLE_KEY');
            if ($supabaseUrl && $supabaseKey) {
                \Illuminate\Support\Facades\Http::withHeaders([
                    'apikey' => $supabaseKey,
                    'Authorization' => "Bearer {$supabaseKey}",
                    'Content-Type' => 'application/json',
                ])->delete("{$supabaseUrl}/auth/v1/admin/users/{$employee->user_id}");
            }
        }

        $employee->delete();
        return back()->with('success', 'تم حذف الموظف بنجاح.');
    }

    public function toggleStatus(Employee $employee)
    {
        $employee->is_active = !$employee->is_active;
        $employee->save();
        return back()->with('success', 'تم تحديث حالة الموظف بنجاح.');
    }
}
