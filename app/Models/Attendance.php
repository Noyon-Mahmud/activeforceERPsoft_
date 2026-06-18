<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    protected $fillable = [
        'employee_id',
        'date',
        'status',
        'leave_type',
        'reason',
        'check_in',
        'check_out',
        'email_notification',
    ];

    protected $casts = [
        'date' => 'date',
        // Store check-in/out as plain time strings (HH:MM:SS) for flexibility
        'check_in' => 'string',
        'check_out' => 'string',
        'email_notification' => 'boolean',
    ];

    /**
     * Get the employee that owns the attendance.
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }
}
