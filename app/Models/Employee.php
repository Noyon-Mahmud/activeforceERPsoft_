<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Employee extends Model
{
    protected $fillable = [
        'employee_id',
        'user_id',
        'first_name',
        'last_name',
        'father_name',
        'email',
        'phone',
        'date_of_birth',
        'gender',
        'blood_group',
        'address',
        'local_address',
        'permanent_address',
        'nid',
        'department_id',
        'designation_id',
        'joining_date',
        'salary',
        'photo',
        'authorised_signature',
        'status',
        'notes',
        'account_holder_name',
        'account_number',
        'bank_name',
        'ifsc_code',
        'routing_number',
        'pan_number',
        'branch',
        'mobile_banking_type',
        'mobile_banking_number',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'joining_date' => 'date',
        'salary' => 'decimal:2',
    ];

    /**
     * Get the user that owns the employee.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the department that owns the employee.
     */
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * Get the designation that owns the employee.
     */
    public function designation(): BelongsTo
    {
        return $this->belongsTo(Designation::class);
    }

    /**
     * Get full name
     */
    public function getFullNameAttribute(): string
    {
        return $this->first_name . ' ' . $this->last_name;
    }

    /**
     * Get salary structures
     */
    public function salaryStructures()
    {
        return $this->hasMany(SalaryStructure::class);
    }

    /**
     * Get active salary structure
     */
    public function activeSalaryStructure()
    {
        return $this->hasOne(SalaryStructure::class)->where('is_active', true);
    }

    /**
     * Get salary payments
     */
    public function salaryPayments()
    {
        return $this->hasMany(SalaryPayment::class);
    }

    /**
     * Get bonuses
     */
    public function bonuses()
    {
        return $this->hasMany(Bonus::class);
    }

    /**
     * Get allowances
     */
    public function allowances()
    {
        return $this->hasMany(Allowance::class);
    }

    /**
     * Get documents
     */
    public function documents()
    {
        return $this->hasMany(Document::class);
    }

    /**
     * Get attendances
     */
    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }
}
