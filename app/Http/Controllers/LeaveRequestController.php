<?php

namespace App\Http\Controllers;

use App\Models\LeaveRequest;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class LeaveRequestController extends Controller
{
    /** GET /api/leave-requests */
    public function index(Request $request): JsonResponse
    {
        $query = LeaveRequest::with([
            'employee:id,full_name,full_name_ar,employee_code,department_id',
            'employee.department:id,name_ar',
            'reviewer:id,full_name,full_name_ar',
        ]);

        if ($request->filled('status')) {
            $query->byStatus($request->status);
        }

        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }

        if ($request->filled('leave_type')) {
            $query->where('leave_type', $request->leave_type);
        }

        $records = $query->orderBy('created_at', 'desc')
                         ->paginate($request->get('per_page', 20));

        return response()->json($records);
    }

    /** GET /api/leave-requests/pending */
    public function pending(): JsonResponse
    {
        $records = LeaveRequest::pending()
            ->with([
                'employee:id,full_name,full_name_ar,employee_code,department_id',
                'employee.department:id,name_ar',
            ])
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($records);
    }

    /** GET /api/leave-requests/{id} */
    public function show(string $id): JsonResponse
    {
        $record = LeaveRequest::with([
            'employee:id,full_name,full_name_ar,employee_code,job_title,department_id',
            'employee.department:id,name_ar',
            'reviewer:id,full_name,full_name_ar',
        ])->findOrFail($id);

        return response()->json($record);
    }

    /** POST /api/leave-requests/{id}/approve */
    public function approve(Request $request, string $id): JsonResponse
    {
        $validated = $request->validate([
            'review_note'  => 'nullable|string|max:500',
            'reviewer_id'  => 'nullable|uuid|exists:employees,id',
        ]);

        $record = LeaveRequest::findOrFail($id);

        if ($record->status !== 'pending') {
            return response()->json(['message' => 'Only pending requests can be approved'], 422);
        }

        $record->update([
            'status'       => 'approved',
            'reviewer_id'  => $validated['reviewer_id'] ?? null,
            'review_note'  => $validated['review_note'] ?? null,
            'reviewed_at'  => now(),
        ]);

        // Fire notification to employee
        $this->notifyEmployee($record, 'approved');

        return response()->json($record->load('employee:id,full_name,user_id'));
    }

    /** POST /api/leave-requests/{id}/reject */
    public function reject(Request $request, string $id): JsonResponse
    {
        $validated = $request->validate([
            'review_note'  => 'required|string|max:500',
            'reviewer_id'  => 'nullable|uuid|exists:employees,id',
        ]);

        $record = LeaveRequest::findOrFail($id);

        if ($record->status !== 'pending') {
            return response()->json(['message' => 'Only pending requests can be rejected'], 422);
        }

        $record->update([
            'status'       => 'rejected',
            'reviewer_id'  => $validated['reviewer_id'] ?? null,
            'review_note'  => $validated['review_note'],
            'reviewed_at'  => now(),
        ]);

        $this->notifyEmployee($record, 'rejected');

        return response()->json($record->load('employee:id,full_name,user_id'));
    }

    private function notifyEmployee(LeaveRequest $leave, string $decision): void
    {
        $employee = $leave->employee()->with('user')->first();
        if (!$employee || !$employee->user_id) return;

        $isApproved = $decision === 'approved';

        Notification::create([
            'user_id'       => $employee->user_id,
            'title'         => $isApproved ? 'Leave Request Approved' : 'Leave Request Rejected',
            'title_ar'      => $isApproved ? 'تمت الموافقة على طلب الإجازة' : 'تم رفض طلب الإجازة',
            'body'          => $isApproved
                ? "Your leave request from {$leave->start_date} to {$leave->end_date} has been approved."
                : "Your leave request from {$leave->start_date} to {$leave->end_date} has been rejected.",
            'body_ar'       => $isApproved
                ? "تمت الموافقة على طلب إجازتك من {$leave->start_date} إلى {$leave->end_date}"
                : "تم رفض طلب إجازتك من {$leave->start_date} إلى {$leave->end_date}",
            'type'          => $isApproved ? 'success' : 'alert',
            'related_id'    => $leave->id,
            'related_table' => 'leave_requests',
            'is_read'       => false,
        ]);
    }
}
