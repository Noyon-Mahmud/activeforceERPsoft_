<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SalaryStructure extends Model
{
    protected $fillable = [
        'employee_id',
        'basic_salary',
        'house_rent',
        'medical_allowance',
        'transport_allowance',
        'food_allowance',
        'other_allowance',
        'provident_fund',
        'tax_deduction',
        'other_deduction',
        'gross_salary',
        'net_salary',
        'effective_from',
        'effective_to',
        'is_active',
        'notes',
    ];

    protected $casts = [
        'basic_salary' => 'decimal:2',
        'house_rent' => 'decimal:2',
        'medical_allowance' => 'decimal:2',
        'transport_allowance' => 'decimal:2',
        'food_allowance' => 'decimal:2',
        'other_allowance' => 'decimal:2',
        'provident_fund' => 'decimal:2',
        'tax_deduction' => 'decimal:2',
        'other_deduction' => 'decimal:2',
        'gross_salary' => 'decimal:2',
        'net_salary' => 'decimal:2',
        'effective_from' => 'date',
        'effective_to' => 'date',
        'is_active' => 'boolean',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    /**
     * Calculate total allowances
     */
    public function getTotalAllowancesAttribute(): float
    {
        return $this->house_rent + $this->medical_allowance + $this->transport_allowance 
            + $this->food_allowance + $this->other_allowance;
    }

    /**
     * Calculate total deductions
     */
    public function getTotalDeductionsAttribute(): float
    {
        return $this->provident_fund + $this->tax_deduction + $this->other_deduction;
    }

    /**
     * Calculate gross and net salary
     */
    public function calculateSalaries(): void
    {
        $this->gross_salary = $this->basic_salary + $this->total_allowances;
        $this->net_salary = $this->gross_salary - $this->total_deductions;
    }
}

