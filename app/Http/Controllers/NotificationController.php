<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /**
     * Return the latest 20 notifications for the authenticated user as JSON.
     */
    public function index()
    {
        $notifications = Notification::where('user_id', Auth::id())
            ->latest()
            ->limit(20)
            ->get();

        $unreadCount = Notification::where('user_id', Auth::id())
            ->where('is_read', false)
            ->count();

        return response()->json([
            'notifications' => $notifications,
            'unread_count'  => $unreadCount,
        ]);
    }

    /**
     * Mark a single notification as read and redirect to its related page.
     */
    public function markRead(Notification $notification)
    {
        if ($notification->user_id !== Auth::id()) {
            abort(403);
        }

        $notification->update(['is_read' => true]);

        // Redirect based on notification type
        if ($notification->rental_id) {
            if (in_array(Auth::user()->role, ['Superadmin', 'Admin'])) {
                return redirect()->route('rental.show', $notification->rental_id);
            } else {
                return redirect()->route('driver.show-order', $notification->rental_id);
            }
        }

        return redirect()->route('dashboard.index');
    }

    /**
     * Mark all notifications for the authenticated user as read.
     */
    public function markAllRead()
    {
        Notification::where('user_id', Auth::id())
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return response()->json(['success' => true]);
    }
}
