<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\LeaveRequest;
use Illuminate\Http\Request;

class LeaveRequestController extends Controller
{
    public function index(Request $request)
    {
        $type = $request->get('type', 'leave'); // default to leave? Let's use 'all'

        $query = LeaveRequest::with('employee');
        
        if ($type === 'leave') {
            $query->where(function($q) {
                $q->whereRaw("leave_type::text LIKE '%إجازة%'")
                  ->orWhereRaw("leave_type::text IN ('annual', 'sick', 'emergency', 'unpaid', 'leave')");
            });
        } elseif ($type === 'loan') {
            $query->where(function($q) {
                $q->whereRaw("leave_type::text LIKE '%قرض%'")
                  ->orWhereRaw("leave_type::text IN ('advance', 'loan', 'قرض')");
            });
        } elseif ($type === 'resignation') {
            $query->where(function($q) {
                $q->whereRaw("leave_type::text LIKE '%استقالة%'")
                  ->orWhereRaw("leave_type::text IN ('resignation', 'استقالة')");
            });
        }
        
        $requests = $query->latest()->paginate(15);
            
        $pendingCount = LeaveRequest::where('status', 'pending')->count();
        $approvedCount = LeaveRequest::where('status', 'approved')->count();
        $rejectedCount = LeaveRequest::where('status', 'rejected')->count();
        
        $leavesCount = LeaveRequest::whereRaw("leave_type::text LIKE '%إجازة%'")->orWhereRaw("leave_type::text IN ('annual', 'sick', 'emergency', 'unpaid', 'leave')")->count();
        $loansCount = LeaveRequest::whereRaw("leave_type::text LIKE '%قرض%'")->orWhereRaw("leave_type::text IN ('advance', 'loan', 'قرض')")->count();
        $resignationsCount = LeaveRequest::whereRaw("leave_type::text LIKE '%استقالة%'")->orWhereRaw("leave_type::text IN ('resignation', 'استقالة')")->count();

        $selectedId = $request->get('selected');
        
        $selectedRequest = null;
        if ($selectedId) {
            $selectedRequest = LeaveRequest::with('employee')->find($selectedId);
        }
        
        if (!$selectedRequest) {
            $selectedRequest = LeaveRequest::with('employee')->where('status', 'pending')->latest()->first() 
                            ?? LeaveRequest::with('employee')->latest()->first();
        }

        return view('requests.index', compact(
            'requests',
            'pendingCount',
            'approvedCount',
            'rejectedCount',
            'leavesCount',
            'loansCount',
            'resignationsCount',
            'type',
            'selectedRequest'
        ));
    }

    public function updateStatus(Request $request, LeaveRequest $leaveRequest)
    {
        $status = $request->input('status');
        if (in_array($status, ['approved', 'rejected'])) {
            $leaveRequest->status = $status;
            $leaveRequest->save();
            return back()->with('success', 'تم تحديث حالة الطلب بنجاح.');
        }
        return back()->with('error', 'حالة غير صالحة.');
    }
}
