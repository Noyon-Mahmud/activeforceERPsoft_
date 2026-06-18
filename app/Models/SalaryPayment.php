<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SalaryPayment extends Model
{
    protected $fillable = [
        'employee_id',
        'salary_structure_id',
        'payment_month',
        'start_date',
        'end_date',
        'payment_date',
        'working_days',
        'present_days',
        'absent_days',
        'leave_days',
        'overtime_hours',
        'basic_salary',
        'allowances',
        'bonuses',
        'overtime_amount',
        'deductions',
        'leave_deduction',
        'absent_deduction',
        'gross_salary',
        'net_salary',
        'payment_status',
        'payment_method',
        'transaction_id',
        'notes',
        'processed_by',
        'processed_at',
    ];

    protected $casts = [
        'payment_date' => 'date',
        'start_date' => 'date',
        'end_date' => 'date',
        'processed_at' => 'datetime',
        'basic_salary' => 'decimal:2',
        'allowances' => 'decimal:2',
        'bonuses' => 'decimal:2',
        'overtime_amount' => 'decimal:2',
        'deductions' => 'decimal:2',
        'leave_deduction' => 'decimal:2',
        'absent_deduction' => 'decimal:2',
        'gross_salary' => 'decimal:2',
        'net_salary' => 'decimal:2',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function salaryStructure(): BelongsTo
    {
        return $this->belongsTo(SalaryStructure::class);
    }

    public function processedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by');
    }
}

