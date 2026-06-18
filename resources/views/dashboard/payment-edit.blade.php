@extends('layouts.app')

@section('title', 'Edit Payment')
@section('page-title', 'Edit Payment')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="mb-0">
                    <i class="fas fa-edit me-2"></i>Edit Payment - {{ $payment->employee->full_name }}
                </h4>
                <a href="{{ route('payment') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-1"></i>Back to List
                </a>
            </div>
            <div class="card-body">
                <form action="{{ route('payment.update', $payment) }}" method="POST" id="paymentForm">
                    @csrf
                    @method('PUT')
                    
                    <!-- Employee Info (Read-only) -->
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <div class="alert alert-info">
                                <strong>Employee:</strong> {{ $payment->employee->full_name }} ({{ $payment->employee->employee_id }})
                                <br>
                                <strong>Month:</strong> {{ \Carbon\Carbon::parse($payment->payment_month . '-01')->format('F Y') }}
                            </div>
                        </div>
                    </div>

                    <!-- Payment Month & Date -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Payment Month <span class="text-danger">*</span></label>
                                <input type="month" class="form-control" name="payment_month" value="{{ $payment->payment_month }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Payment Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" name="payment_date" value="{{ $payment->payment_date->format('Y-m-d') }}" required>
                            </div>
                        </div>
                    </div>

                    <!-- Attendance Days -->
                    <div class="card mb-3">
                        <div class="card-header">
                            <h5 class="mb-0">Attendance Information</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label class="form-label">Working Days <span class="text-danger">*</span></label>
                                        <input type="number" class="form-control" name="working_days" value="{{ $payment->working_days }}" min="0" required>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label class="form-label">Present Days <span class="text-danger">*</span></label>
                                        <input type="number" class="form-control" name="present_days" value="{{ $payment->present_days }}" min="0" required>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label class="form-label">Absent Days <span class="text-danger">*</span></label>
                                        <input type="number" class="form-control" name="absent_days" value="{{ $payment->absent_days }}" min="0" required>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="mb-3">
                                        <label class="form-label">Leave Days <span class="text-danger">*</span></label>
                                        <input type="number" class="form-control" name="leave_days" value="{{ $payment->leave_days }}" min="0" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Overtime Hours</label>
                                        <input type="number" step="0.01" class="form-control" name="overtime_hours" value="{{ $payment->overtime_hours ?? 0 }}" min="0">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Salary Breakdown -->
                    <div class="card mb-3">
                        <div class="card-header">
                            <h5 class="mb-0">Salary Breakdown</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Basic Salary <span class="text-danger">*</span></label>
                                        <input type="number" step="0.01" class="form-control" name="basic_salary" value="{{ $payment->basic_salary }}" min="0" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Allowances</label>
                                        <input type="number" step="0.01" class="form-control" name="allowances" value="{{ $payment->allowances ?? 0 }}" min="0">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Bonuses</label>
                                        <input type="number" step="0.01" class="form-control" name="bonuses" value="{{ $payment->bonuses ?? 0 }}" min="0">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Overtime Amount</label>
                                        <input type="number" step="0.01" class="form-control" name="overtime_amount" value="{{ $payment->overtime_amount ?? 0 }}" min="0">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Deductions -->
                    <div class="card mb-3">
                        <div class="card-header">
                            <h5 class="mb-0">Deductions</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">Total Deductions</label>
                                        <input type="number" step="0.01" class="form-control" name="deductions" value="{{ $payment->deductions ?? 0 }}" min="0">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">Leave Deduction</label>
                                        <input type="number" step="0.01" class="form-control" name="leave_deduction" value="{{ $payment->leave_deduction ?? 0 }}" min="0">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">Absent Deduction</label>
                                        <input type="number" step="0.01" class="form-control" name="absent_deduction" value="{{ $payment->absent_deduction ?? 0 }}" min="0">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Total Salary -->
                    <div class="card mb-3">
                        <div class="card-header">
                            <h5 class="mb-0">Total Salary</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Gross Salary <span class="text-danger">*</span></label>
                                        <input type="number" step="0.01" class="form-control" name="gross_salary" value="{{ $payment->gross_salary }}" min="0" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Net Salary <span class="text-danger">*</span></label>
                                        <input type="number" step="0.01" class="form-control" name="net_salary" value="{{ $payment->net_salary }}" min="0" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Status & Method -->
                    <div class="card mb-3">
                        <div class="card-header">
                            <h5 class="mb-0">Payment Status & Method</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">Payment Status <span class="text-danger">*</span></label>
                                        <select class="form-select" name="payment_status" required>
                                            <option value="pending" {{ $payment->payment_status == 'pending' ? 'selected' : '' }}>Pending</option>
                                            <option value="paid" {{ $payment->payment_status == 'paid' ? 'selected' : '' }}>Paid</option>
                                            <option value="partial" {{ $payment->payment_status == 'partial' ? 'selected' : '' }}>Partial</option>
                                            <option value="cancelled" {{ $payment->payment_status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">Payment Method</label>
                                        <select class="form-select" name="payment_method">
                                            <option value="">Select Method</option>
                                            <option value="cash" {{ $payment->payment_method == 'cash' ? 'selected' : '' }}>Cash</option>
                                            <option value="bank_transfer" {{ $payment->payment_method == 'bank_transfer' ? 'selected' : '' }}>Bank Transfer</option>
                                            <option value="cheque" {{ $payment->payment_method == 'cheque' ? 'selected' : '' }}>Cheque</option>
                                            <option value="mobile_banking" {{ $payment->payment_method == 'mobile_banking' ? 'selected' : '' }}>Mobile Banking</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="mb-3">
                                        <label class="form-label">Transaction ID</label>
                                        <input type="text" class="form-control" name="transaction_id" value="{{ $payment->transaction_id }}" maxlength="255">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="mb-3">
                                        <label class="form-label">Notes</label>
                                        <textarea class="form-control" name="notes" rows="3" maxlength="1000">{{ $payment->notes }}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Submit Buttons -->
                    <div class="row mt-3">
                        <div class="col-12 text-end">
                            <a href="{{ route('payment') }}" class="btn btn-secondary me-2">
                                <i class="fas fa-times me-2"></i>Cancel
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Update Payment
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
// Auto-calculate totals when salary components change
document.addEventListener('DOMContentLoaded', function() {
    const inputs = ['basic_salary', 'allowances', 'bonuses', 'overtime_amount', 'deductions', 'leave_deduction', 'absent_deduction'];
    
    inputs.forEach(inputName => {
        const input = document.querySelector(`input[name="${inputName}"]`);
        if (input) {
            input.addEventListener('input', calculateTotals);
        }
    });
});

function calculateTotals() {
    const basicSalary = parseFloat(document.querySelector('input[name="basic_salary"]').value) || 0;
    const allowances = parseFloat(document.querySelector('input[name="allowances"]').value) || 0;
    const bonuses = parseFloat(document.querySelector('input[name="bonuses"]').value) || 0;
    const overtimeAmount = parseFloat(document.querySelector('input[name="overtime_amount"]').value) || 0;
    const deductions = parseFloat(document.querySelector('input[name="deductions"]').value) || 0;
    const leaveDeduction = parseFloat(document.querySelector('input[name="leave_deduction"]').value) || 0;
    const absentDeduction = parseFloat(document.querySelector('input[name="absent_deduction"]').value) || 0;
    
    const grossSalary = basicSalary + allowances + bonuses + overtimeAmount;
    const totalDeductions = deductions + leaveDeduction + absentDeduction;
    const netSalary = grossSalary - totalDeductions;
    
    document.querySelector('input[name="gross_salary"]').value = grossSalary.toFixed(2);
    document.querySelector('input[name="net_salary"]').value = netSalary.toFixed(2);
}
</script>
@endsection

