<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Message extends Model
{
    protected $fillable = [
        'sender_id',
        'receiver_id',
        'sender_department_id',
        'receiver_department_id',
        'sender_role_id',
        'receiver_role_id',
        'subject',
        'body',
        'is_read',
        'read_at',
        'parent_id', // For replies
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'read_at' => 'datetime',
    ];

    /**
     * Get the sender user.
     */
    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    /**
     * Get the receiver user.
     */
    public function receiver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }

    /**
     * Get the sender department.
     */
    public function senderDepartment(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'sender_department_id');
    }

    /**
     * Get the receiver department.
     */
    public function receiverDepartment(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'receiver_department_id');
    }

    /**
     * Get the sender role.
     */
    public function senderRole(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'sender_role_id');
    }

    /**
     * Get the receiver role.
     */
    public function receiverRole(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'receiver_role_id');
    }

    /**
     * Get the parent message (for replies).
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Message::class, 'parent_id');
    }

    /**
     * Get all replies to this message.
     */
    public function replies()
    {
        return $this->hasMany(Message::class, 'parent_id')->orderBy('created_at', 'asc');
    }

    /**
     * Scope to get unread messages for a user.
     */
    public function scopeUnread($query, $userId)
    {
        return $query->where('receiver_id', $userId)->where('is_read', false);
    }

    /**
     * Scope to get inbox messages for a user.
     */
    public function scopeInbox($query, $userId)
    {
        $user = User::find($userId);
        return $query->where(function($q) use ($userId, $user) {
            $q->where('receiver_id', $userId);
            
            if ($user && $user->employee && $user->employee->department_id) {
                $q->orWhere(function($subQ) use ($user) {
                    $subQ->where('receiver_department_id', $user->employee->department_id)
                         ->whereNull('receiver_id');
                });
            }
            
            if ($user && $user->role_id) {
                $q->orWhere(function($subQ) use ($user) {
                    $subQ->where('receiver_role_id', $user->role_id)
                         ->whereNull('receiver_id')
                         ->whereNull('receiver_department_id');
                });
            }
        });
    }

    /**
     * Scope to get sent messages by a user.
     */
    public function scopeSent($query, $userId)
    {
        return $query->where('sender_id', $userId);
    }
}
