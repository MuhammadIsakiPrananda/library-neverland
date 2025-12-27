<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $fillable = [
        'title',
        'message',
        'type',
        'read',
        'data'
    ];

    protected $casts = [
        'read' => 'boolean',
        'data' => 'array',
        'created_at' => 'datetime',
    ];

    /**
     * Create a new notification
     */
    public static function create(array $attributes = [])
    {
        $notification = static::query()->create($attributes);
        return $notification;
    }

    /**
     * Get unread notifications count
     */
    public static function unreadCount()
    {
        return static::where('read', false)->count();
    }

    /**
     * Mark notification as read
     */
    public function markAsRead()
    {
        $this->update(['read' => true]);
    }

    /**
     * Mark all notifications as read
     */
    public static function markAllAsRead()
    {
        static::where('read', false)->update(['read' => true]);
    }

    /**
     * Get recent notifications
     */
    public static function recent($limit = 10)
    {
        return static::orderBy('created_at', 'desc')->limit($limit)->get();
    }
}
