<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class NotificationController extends Controller
{
    /**
     * Get all notifications for authenticated user (method yang dipakai di JavaScript)
     */
    public function get()
    {
        $notifications = Notification::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($notification) {
                return [
                    'id' => $notification->id,
                    'message' => $notification->message,
                    'type' => $notification->type,
                    'is_read' => (bool) $notification->is_read, // Pastikan boolean
                    'created_at' => $notification->created_at,
                ];
            });

        return response()->json($notifications);
    }

    /**
     * Get notifications with limit (alternative method)
     */
    public function getNotifications()
    {
        $notifications = Notification::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get()
            ->map(function ($notification) {
                return [
                    'id' => $notification->id,
                    'message' => $notification->message,
                    'type' => $notification->type,
                    'is_read' => (bool) $notification->is_read,
                    'created_at' => $notification->created_at,
                ];
            });

        return response()->json($notifications);
    }

    /**
     * Mark a specific notification as read
     */
    public function markAsRead(Request $request)
    {
        $request->validate([
            'notification_id' => 'required|exists:notifications,id'
        ]);

        $notification = Notification::where('user_id', Auth::id())
            ->findOrFail($request->notification_id);

        $notification->update([
            'is_read' => true
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Notification marked as read',
            'notification_id' => $notification->id
        ]);
    }

    /**
     * Mark all notifications as read
     */
    public function markAllAsRead()
    {
        try {
            // Cek apakah user sudah login
            if (!Auth::check()) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not authenticated'
                ], 401);
            }

            $userId = Auth::id();
            
            // Cek apakah ada notifikasi yang belum dibaca
            $unreadNotifications = Notification::where('user_id', $userId)
                ->where('is_read', false)
                ->get();

            if ($unreadNotifications->isEmpty()) {
                return response()->json([
                    'success' => true,
                    'message' => 'No unread notifications found',
                    'updated_count' => 0
                ]);
            }

            // Update semua notifikasi yang belum dibaca - HAPUS read_at karena kolom tidak ada
            $updatedCount = Notification::where('user_id', $userId)
                ->where('is_read', false)
                ->update([
                    'is_read' => true
                ]);

            return response()->json([
                'success' => true,
                'message' => 'All notifications marked as read',
                'updated_count' => $updatedCount
            ]);

        } catch (\Exception $e) {
            // Log error untuk debugging
            \Log::error('Error in markAllAsRead: ' . $e->getMessage(), [
                'user_id' => Auth::id(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error marking notifications as read: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete a specific notification
     */
    public function destroy($id)
    {
        $notification = Notification::where('user_id', Auth::id())
            ->findOrFail($id);

        $notification->delete();

        return response()->json([
            'success' => true,
            'message' => 'Notification deleted successfully'
        ]);
    }

    /**
     * Get unread notifications count
     */
    public function getUnreadCount()
    {
        $count = Notification::where('user_id', Auth::id())
            ->where('is_read', false)
            ->count();

        return response()->json([
            'unread_count' => $count
        ]);
    }

    /**
     * Create a new notification
     */
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'message' => 'required|string',
            'type' => 'required|string'
        ]);

        $notification = Notification::create([
            'user_id' => $request->user_id,
            'message' => $request->message,
            'type' => $request->type,
            'is_read' => false
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Notification created successfully',
            'notification' => $notification
        ], 201);
    }
}