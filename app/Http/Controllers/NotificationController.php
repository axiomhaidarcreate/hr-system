<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class NotificationController extends Controller
{
    /** GET /api/notifications — current user's notifications */
    public function index(Request $request): JsonResponse
    {
        $notifications = Notification::forUser($request->attributes->get('supabase_user_id'))
            ->orderByDesc('created_at')
            ->paginate($request->get('per_page', 30));

        return response()->json($notifications);
    }

    /** GET /api/notifications/unread-count */
    public function unreadCount(Request $request): JsonResponse
    {
        $count = Notification::forUser($request->attributes->get('supabase_user_id'))
            ->unread()
            ->count();

        return response()->json(['count' => $count]);
    }

    /** PATCH /api/notifications/{id}/read */
    public function markRead(string $id): JsonResponse
    {
        $notification = Notification::findOrFail($id);
        $notification->update(['is_read' => true]);

        return response()->json(['message' => 'Marked as read']);
    }

    /** PATCH /api/notifications/mark-all-read */
    public function markAllRead(Request $request): JsonResponse
    {
        $count = Notification::forUser($request->attributes->get('supabase_user_id'))
            ->unread()
            ->update(['is_read' => true]);

        return response()->json(['message' => "Marked {$count} notifications as read"]);
    }

    /**
     * POST /api/notifications/broadcast
     * Send a notification to all users of a role.
     */
    public function broadcast(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'role'     => 'required|in:admin,accountant,employee',
            'title'    => 'required|string|max:255',
            'title_ar' => 'nullable|string|max:255',
            'body'     => 'required|string',
            'body_ar'  => 'nullable|string',
            'type'     => 'in:info,warning,success,alert,attendance,salary,leave',
        ]);

        // Get all user IDs with that role from profiles table
        $profiles = \DB::table('profiles')
            ->where('role', $validated['role'])
            ->where('is_active', true)
            ->pluck('id');

        $notifications = $profiles->map(fn ($uid) => [
            'id'         => \Illuminate\Support\Str::uuid()->toString(),
            'user_id'    => $uid,
            'title'      => $validated['title'],
            'title_ar'   => $validated['title_ar'] ?? $validated['title'],
            'body'       => $validated['body'],
            'body_ar'    => $validated['body_ar'] ?? $validated['body'],
            'type'       => $validated['type'] ?? 'info',
            'is_read'    => false,
            'created_at' => now(),
            'updated_at' => now(),
        ])->toArray();

        Notification::insert($notifications);

        return response()->json([
            'message'    => "Broadcast sent to {$profiles->count()} users",
            'recipients' => $profiles->count(),
        ], 201);
    }
}
