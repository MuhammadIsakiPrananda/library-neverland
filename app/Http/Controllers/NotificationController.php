<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    /**
     * Get all notifications
     */
    public function index()
    {
        $notifications = Notification::orderBy('created_at', 'desc')
            ->limit(50)
            ->get()
            ->map(function($notif) {
                return [
                    'id' => $notif->id,
                    'title' => $notif->title,
                    'message' => $notif->message,
                    'type' => $notif->type,
                    'read' => $notif->read,
                    'timestamp' => $notif->created_at->toISOString(),
                    'data' => $notif->data
                ];
            });

        return response()->json([
            'notifications' => $notifications,
            'unreadCount' => Notification::unreadCount()
        ]);
    }

    /**
     * Mark notification as read
     */
    public function markAsRead($id)
    {
        $notification = Notification::findOrFail($id);
        $notification->markAsRead();

        return response()->json([
            'success' => true,
            'unreadCount' => Notification::unreadCount()
        ]);
    }

    /**
     * Mark all notifications as read
     */
    public function markAllAsRead()
    {
        Notification::markAllAsRead();

        return response()->json([
            'success' => true,
            'unreadCount' => 0
        ]);
    }

    /**
     * Delete notification
     */
    public function destroy($id)
    {
        $notification = Notification::findOrFail($id);
        $notification->delete();

        return response()->json([
            'success' => true,
            'unreadCount' => Notification::unreadCount()
        ]);
    }

    /**
     * Get unread count only
     */
    public function unreadCount()
    {
        return response()->json([
            'count' => Notification::unreadCount()
        ]);
    }
}
