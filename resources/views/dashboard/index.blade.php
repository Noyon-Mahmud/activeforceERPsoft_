@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap');
    
    body {
        font-family: 'Inter', 'Poppins', 'Segoe UI', sans-serif;
        background: linear-gradient(135deg, #f5f7fa 0%, #e8ecf1 100%);
        min-height: 100vh;
    }
    
    .dashboard-container {
        padding: 20px 0;
    }
    
    .stat-card {
        border: 2px solid #005BAA;
        border-radius: 5px;
        padding: 20px;
        color: white;
        background: linear-gradient(135deg, #005BAA 0%, #EB3431 100%);
        box-shadow: 0 2px 8px rgba(0, 91, 170, 0.2);
        transition: transform 0.2s, box-shadow 0.2s;
        position: relative;
        overflow: hidden;
        height: 100%;
    }
    
    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 91, 170, 0.3);
    }
    
    .stat-card .card-body {
        position: relative;
        z-index: 2;
    }
    
    .stat-card .card-title {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: 0.85rem;
        letter-spacing: 0.3px;
        opacity: 0.95;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
    }
    
    .stat-card.bg-gradient-primary {
        background: linear-gradient(135deg, #005BAA 0%, #EB3431 100%);
        border: 2px solid #005BAA;
    }
    
    .stat-number {
        font-family: 'Poppins', sans-serif;
        font-size: 2rem;
        font-weight: 700;
        margin: 10px 0 5px 0;
        letter-spacing: -1px;
        line-height: 1.1;
    }
    
    .finance-chart-card {
        min-height: 200px;
    }
    
    .chart-container-mini {
        position: relative;
        height: 80px;
        margin-top: 10px;
        opacity: 0.9;
    }
    
    .chart-container {
        position: relative;
        height: 200px;
        margin-top: 10px;
        cursor: pointer;
    }
    
    .chart-card {
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        transition: all 0.3s ease;
    }
    
    .chart-card:hover {
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.2);
        transform: translateY(-2px);
    }
    
    .chart-card .card-header {
        background: #667eea;
        color: white;
        padding: 12px 15px;
        border-bottom: none;
        font-size: 0.9rem;
    }
    
    .chart-card .card-body {
        padding: 15px;
    }
    
    .section-title {
        font-family: 'Poppins', sans-serif;
        font-size: 1.8rem;
        font-weight: 700;
        margin-bottom: 25px;
        color: #1a202c;
        position: relative;
        padding-bottom: 15px;
        letter-spacing: -0.5px;
    }
    
    .section-title::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 80px;
        height: 4px;
        background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
        border-radius: 2px;
    }
    
    .card {
        border: none;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
        overflow: hidden;
    }
    
    .card:hover {
        box-shadow: 0 8px 30px rgba(0,0,0,0.12);
        transform: translateY(-2px);
    }
    
    .card-header {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: 1.1rem;
        padding: 20px 25px;
        border-bottom: 2px solid rgba(255,255,255,0.2);
        letter-spacing: 0.3px;
    }
    
    .card-body {
        padding: 25px;
    }
    
    .table {
        font-family: 'Inter', sans-serif;
    }
    
    .table thead th {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.85rem;
        letter-spacing: 0.5px;
        color: #4a5568;
        border-bottom: 2px solid #e2e8f0;
        padding: 15px;
    }
    
    .table tbody td {
        padding: 15px;
        vertical-align: middle;
    }
    
    .badge {
        font-family: 'Inter', sans-serif;
        font-weight: 600;
        padding: 6px 12px;
        border-radius: 8px;
        font-size: 0.8rem;
        letter-spacing: 0.3px;
    }
    
    .list-group-item {
        border: none;
        border-bottom: 1px solid #e2e8f0;
        padding: 18px 20px;
        transition: all 0.3s ease;
    }
    
    .list-group-item:hover {
        background-color: #f7fafc;
        transform: translateX(5px);
        border-left: 3px solid #667eea;
    }
    
    .list-group-item h6 {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        color: #1a202c;
        margin-bottom: 5px;
    }
    
    .btn {
        font-family: 'Inter', sans-serif;
        font-weight: 600;
        border-radius: 10px;
        padding: 10px 20px;
        transition: all 0.3s ease;
        letter-spacing: 0.3px;
    }
    
    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }
    
    .shadow-sm {
        box-shadow: 0 2px 15px rgba(0,0,0,0.08) !important;
    }
    
    /* Responsive adjustments */
    @media (max-width: 768px) {
        .stat-number {
            font-size: 2.2rem;
        }
        .stat-icon {
            font-size: 3.5rem;
        }
        .stat-card {
            padding: 25px;
        }
        .section-title {
            font-size: 1.5rem;
        }
    }
</style>

<div class="dashboard-container">

<!-- HR Statistics -->
<div class="row mb-3">
    <div class="col-md-3 mb-3">
        <div class="card stat-card bg-gradient-primary" onclick="window.location.href='{{ route('hr') }}'" style="cursor: pointer;">
            <div class="card-body">
                <h6 class="card-title"><i class="fas fa-users me-2"></i>Total Employees</h6>
                <div class="stat-number">{{ number_format($totalEmployees ?? 0) }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card stat-card bg-gradient-primary" onclick="window.location.href='{{ route('hr.department') }}'" style="cursor: pointer;">
            <div class="card-body">
                <h6 class="card-title"><i class="fas fa-building me-2"></i>Departments</h6>
                <div class="stat-number">{{ number_format($totalDepartments ?? 0) }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card stat-card bg-gradient-primary" onclick="window.location.href='{{ route('attendance.view') }}'" style="cursor: pointer;">
            <div class="card-body">
                <h6 class="card-title"><i class="fas fa-user-check me-2"></i>Present</h6>
                <div class="stat-number">{{ number_format($todayPresent ?? 0) }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card stat-card bg-gradient-primary" onclick="window.location.href='{{ route('leave') }}'" style="cursor: pointer;">
            <div class="card-body">
                <h6 class="card-title"><i class="fas fa-calendar-times me-2"></i>On Leave</h6>
                <div class="stat-number">{{ number_format($todayOnLeave ?? 0) }}</div>
            </div>
        </div>
    </div>
</div>

<!-- Income Statistics -->
<div class="row mb-3">
    <div class="col-md-3 mb-3">
        <div class="card stat-card bg-gradient-primary" onclick="window.location.href='{{ route('accounts.list', ['type' => 'income']) }}'" style="cursor: pointer; background: linear-gradient(135deg, #28a745 0%, #20c997 100%); border-color: #28a745;">
            <div class="card-body">
                <h6 class="card-title"><i class="fas fa-calendar-day me-2"></i>Today's Income</h6>
                <div class="stat-number">৳{{ number_format($todayIncomeAmount ?? 0, 2) }}</div>
                <small style="opacity: 0.8; font-size: 0.75rem;">{{ $todayIncomeCount ?? 0 }} entries</small>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card stat-card bg-gradient-primary" onclick="window.location.href='{{ route('accounts.list', ['type' => 'income']) }}'" style="cursor: pointer; background: linear-gradient(135deg, #28a745 0%, #20c997 100%); border-color: #28a745;">
            <div class="card-body">
                <h6 class="card-title"><i class="fas fa-calendar-alt me-2"></i>This Month's Income</h6>
                <div class="stat-number">৳{{ number_format($monthIncomeAmount ?? 0, 2) }}</div>
                <small style="opacity: 0.8; font-size: 0.75rem;">{{ $monthIncomeCount ?? 0 }} entries</small>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card stat-card bg-gradient-primary" onclick="window.location.href='{{ route('accounts.list', ['type' => 'income']) }}'" style="cursor: pointer; background: linear-gradient(135deg, #28a745 0%, #20c997 100%); border-color: #28a745;">
            <div class="card-body">
                <h6 class="card-title"><i class="fas fa-chart-line me-2"></i>Total Income</h6>
                <div class="stat-number">৳{{ number_format($totalIncomeAmount ?? 0, 2) }}</div>
                <small style="opacity: 0.8; font-size: 0.75rem;">{{ $totalIncomeCount ?? 0 }} entries</small>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card stat-card bg-gradient-primary" onclick="window.location.href='{{ route('generator.current-balance') }}'" style="cursor: pointer;">
            <div class="card-body">
                <h6 class="card-title"><i class="fas fa-wallet me-2"></i>Current Balance</h6>
                <div class="stat-number">৳{{ number_format(optional($settings ?? null)->current_balance ?? 0, 2) }}</div>
            </div>
        </div>
    </div>
</div>

<!-- Expense Statistics -->
<div class="row mb-3">
    <div class="col-md-4 mb-3">
        <div class="card stat-card bg-gradient-primary" onclick="window.location.href='{{ route('accounts.list', ['type' => 'expense']) }}'" style="cursor: pointer; background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); border-color: #dc3545;">
            <div class="card-body">
                <h6 class="card-title"><i class="fas fa-calendar-day me-2"></i>Today's Expense</h6>
                <div class="stat-number">৳{{ number_format($todayExpenseAmount ?? 0, 2) }}</div>
                <small style="opacity: 0.8; font-size: 0.75rem;">{{ $todayExpenseCount ?? 0 }} entries</small>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card stat-card bg-gradient-primary" onclick="window.location.href='{{ route('accounts.list', ['type' => 'expense']) }}'" style="cursor: pointer; background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); border-color: #dc3545;">
            <div class="card-body">
                <h6 class="card-title"><i class="fas fa-calendar-alt me-2"></i>This Month's Expense</h6>
                <div class="stat-number">৳{{ number_format($monthExpenseAmount ?? 0, 2) }}</div>
                <small style="opacity: 0.8; font-size: 0.75rem;">{{ $monthExpenseCount ?? 0 }} entries</small>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card stat-card bg-gradient-primary" onclick="window.location.href='{{ route('accounts.list', ['type' => 'expense']) }}'" style="cursor: pointer; background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); border-color: #dc3545;">
            <div class="card-body">
                <h6 class="card-title"><i class="fas fa-chart-line me-2"></i>Total Expense</h6>
                <div class="stat-number">৳{{ number_format($totalExpenseAmount ?? 0, 2) }}</div>
                <small style="opacity: 0.8; font-size: 0.75rem;">{{ $totalExpenseCount ?? 0 }} entries</small>
            </div>
        </div>
    </div>
</div>

<!-- Store & Inventory Statistics -->
<div class="row mb-3">
    <div class="col-md-3 mb-3">
        <div class="card stat-card bg-gradient-primary" onclick="window.location.href='{{ route('store') }}'" style="cursor: pointer;">
            <div class="card-body">
                <h6 class="card-title"><i class="fas fa-boxes me-2"></i>Total Products</h6>
                <div class="stat-number">{{ number_format($storeStats['total_products'] ?? 0) }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card stat-card bg-gradient-primary" onclick="window.location.href='{{ route('store') }}'" style="cursor: pointer;">
            <div class="card-body">
                <h6 class="card-title"><i class="fas fa-dollar-sign me-2"></i>Stock Value</h6>
                <div class="stat-number">৳{{ number_format($storeStats['total_stock_value'] ?? 0, 0) }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card stat-card bg-gradient-primary" onclick="window.location.href='{{ route('store') }}'" style="cursor: pointer;">
            <div class="card-body">
                <h6 class="card-title"><i class="fas fa-exclamation-triangle me-2"></i>Low Stock</h6>
                <div class="stat-number">{{ number_format($storeStats['low_stock_count'] ?? 0) }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card stat-card bg-gradient-primary" onclick="window.location.href='{{ route('store') }}'" style="cursor: pointer;">
            <div class="card-body">
                <h6 class="card-title"><i class="fas fa-times-circle me-2"></i>Out of Stock</h6>
                <div class="stat-number">{{ number_format($storeStats['out_of_stock_count'] ?? 0) }}</div>
            </div>
        </div>
    </div>
</div>

<!-- Accounts & Finance Charts Section -->
<div class="row mb-4">
    <div class="col-12 mb-3">
        <h5 class="section-title"><i class="fas fa-chart-line me-2"></i>Accounts & Finance Charts</h5>
    </div>
</div>

<div class="row mb-4">
    <!-- Income Chart -->
    <div class="col-md-3 mb-3">
        <div class="stat-card finance-chart-card" onclick="window.location.href='{{ route('accounts.list') }}?type=income'" style="cursor: pointer; background: linear-gradient(135deg, #28a745 0%, #20c997 100%); border-color: #28a745;">
            <div class="card-body">
                <h6 class="card-title"><i class="fas fa-dollar-sign me-2"></i>Income</h6>
                <div class="stat-number">৳{{ number_format($totalIncome, 2) }}</div>
                <div class="chart-container-mini">
                    <canvas id="incomeChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Expense Chart -->
    <div class="col-md-3 mb-3">
        <div class="stat-card finance-chart-card" onclick="window.location.href='{{ route('accounts.list') }}?type=expense'" style="cursor: pointer; background: linear-gradient(135deg, #dc3545 0%, #c82333 100%); border-color: #dc3545;">
            <div class="card-body">
                <h6 class="card-title"><i class="fas fa-money-bill-wave me-2"></i>Expense</h6>
                <div class="stat-number">৳{{ number_format($totalExpense, 2) }}</div>
                <div class="chart-container-mini">
                    <canvas id="expenseChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Company Net Profit Chart -->
    <div class="col-md-3 mb-3">
        <div class="stat-card finance-chart-card" onclick="window.location.href='{{ route('accounts.list') }}'" style="cursor: pointer; background: linear-gradient(135deg, #005BAA 0%, #007bff 100%); border-color: #005BAA;">
            <div class="card-body">
                <h6 class="card-title"><i class="fas fa-chart-line me-2"></i>Company Net Profit</h6>
                <div class="stat-number">৳{{ number_format($companyNetProfit, 2) }}</div>
                <div class="chart-container-mini">
                    <canvas id="companyNetProfitChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Accounts & Finance Net Profit Chart -->
    <div class="col-md-3 mb-3">
        <div class="stat-card finance-chart-card" onclick="window.location.href='{{ route('accounts.list') }}'" style="cursor: pointer; background: linear-gradient(135deg, #6f42c1 0%, #8e44ad 100%); border-color: #6f42c1;">
            <div class="card-body">
                <h6 class="card-title"><i class="fas fa-calculator me-2"></i>Accounts & Finance Net Profit</h6>
                <div class="stat-number">৳{{ number_format($accountsFinanceNetProfit, 2) }}</div>
                <div class="chart-container-mini">
                    <canvas id="accountsFinanceNetProfitChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts and Detailed Information -->
<div class="row mb-4">
    <div class="col-md-6 mb-3">
        <div class="card chart-card" onclick="window.location.href='{{ route('store') }}'" style="cursor: pointer;">
            <div class="card-header">
                <h6 class="mb-0"><i class="fas fa-chart-pie me-2"></i>Products by Category</h6>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="categoryChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6 mb-3">
        <div class="card chart-card" onclick="window.location.href='{{ route('store') }}'" style="cursor: pointer;">
            <div class="card-header">
                <h6 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Stock Status</h6>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="stockStatusChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Top Products -->
<div class="row mb-3">
    <div class="col-md-12 mb-3">
        <div class="card shadow-sm" onclick="window.location.href='{{ route('store') }}'" style="cursor: pointer;">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h6 class="mb-0"><i class="fas fa-star me-2"></i>Top Products (Stock Value)</h6>
                <span class="badge bg-light text-dark">{{ count($topProductsByValue) }} items</span>
            </div>
            <div class="card-body">
                @if(count($topProductsByValue) > 0)
                    <div class="table-responsive">
                        <table class="table table-sm table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Category</th>
                                    <th>Stock</th>
                                    <th>Value</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($topProductsByValue as $product)
                                    <tr>
                                        <td><strong>{{ $product['name'] }}</strong></td>
                                        <td><span class="badge bg-secondary">{{ $product['category'] }}</span></td>
                                        <td>{{ number_format($product['stock']) }}</td>
                                        <td><strong class="text-success">৳{{ number_format($product['stock_value'], 0) }}</strong></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <p class="text-muted text-center py-3 mb-0">No products found</p>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Welcome Card -->
<div class="row">
    <div class="col-md-12">
        <div class="card shadow-sm">
            <div class="card-header bg-gradient-primary text-white">
                <h5 class="mb-0"><i class="fas fa-user me-2"></i>Welcome, {{ Auth::user()->name }}!</h5>
            </div>
            <div class="card-body">
                <p class="lead">Welcome to Active Force HRM System</p>
                <p>You can now start managing your HR operations and inventory.</p>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<script>
// Income Chart
const incomeCtx = document.getElementById('incomeChart');
if (incomeCtx) {
    new Chart(incomeCtx, {
        type: 'doughnut',
        data: {
            labels: ['Income'],
            datasets: [{
                data: [{{ $totalIncome }}],
                backgroundColor: ['rgba(40, 167, 69, 0.8)'],
                borderColor: ['rgba(40, 167, 69, 1)'],
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return '৳' + parseFloat(context.parsed).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
                        }
                    }
                }
            }
        }
    });
}

// Expense Chart
const expenseCtx = document.getElementById('expenseChart');
if (expenseCtx) {
    new Chart(expenseCtx, {
        type: 'doughnut',
        data: {
            labels: ['Expense'],
            datasets: [{
                data: [{{ $totalExpense }}],
                backgroundColor: ['rgba(220, 53, 69, 0.8)'],
                borderColor: ['rgba(220, 53, 69, 1)'],
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return '৳' + parseFloat(context.parsed).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
                        }
                    }
                }
            }
        }
    });
}

// Company Net Profit Chart
const companyNetProfitCtx = document.getElementById('companyNetProfitChart');
if (companyNetProfitCtx) {
    const profitValue = {{ $companyNetProfit }};
    new Chart(companyNetProfitCtx, {
        type: 'doughnut',
        data: {
            labels: ['Net Profit'],
            datasets: [{
                data: [Math.abs(profitValue)],
                backgroundColor: [profitValue >= 0 ? 'rgba(0, 123, 255, 0.8)' : 'rgba(220, 53, 69, 0.8)'],
                borderColor: [profitValue >= 0 ? 'rgba(0, 123, 255, 1)' : 'rgba(220, 53, 69, 1)'],
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return '৳' + parseFloat(context.parsed).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
                        }
                    }
                }
            }
        }
    });
}

// Accounts & Finance Net Profit Chart
const accountsFinanceNetProfitCtx = document.getElementById('accountsFinanceNetProfitChart');
if (accountsFinanceNetProfitCtx) {
    const profitValue = {{ $accountsFinanceNetProfit }};
    new Chart(accountsFinanceNetProfitCtx, {
        type: 'doughnut',
        data: {
            labels: ['Net Profit'],
            datasets: [{
                data: [Math.abs(profitValue)],
                backgroundColor: [profitValue >= 0 ? 'rgba(111, 66, 193, 0.8)' : 'rgba(220, 53, 69, 0.8)'],
                borderColor: [profitValue >= 0 ? 'rgba(111, 66, 193, 1)' : 'rgba(220, 53, 69, 1)'],
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return '৳' + parseFloat(context.parsed).toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
                        }
                    }
                }
            }
        }
    });
}

// Category Distribution Chart
const categoryCtx = document.getElementById('categoryChart');
if (categoryCtx) {
    const categoryData = @json($productsByCategory);
    
    new Chart(categoryCtx, {
        type: 'doughnut',
        data: {
            labels: categoryData.map(item => item.category_name || 'Uncategorized'),
            datasets: [{
                label: 'Products',
                data: categoryData.map(item => item.count || 0),
                backgroundColor: [
                    'rgba(102, 126, 234, 0.7)',
                    'rgba(102, 126, 234, 0.6)',
                    'rgba(102, 126, 234, 0.5)',
                    'rgba(102, 126, 234, 0.4)',
                    'rgba(102, 126, 234, 0.3)',
                    'rgba(102, 126, 234, 0.2)',
                ],
                borderWidth: 2,
                borderColor: '#fff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.label + ': ' + context.parsed + ' products';
                        }
                    }
                }
            }
        }
    });
}

// Stock Status Chart
const stockStatusCtx = document.getElementById('stockStatusChart');
if (stockStatusCtx) {
    const stockStatusData = @json($stockStatus);
    
    new Chart(stockStatusCtx, {
        type: 'bar',
        data: {
            labels: ['In Stock', 'Low Stock', 'Out of Stock'],
            datasets: [{
                label: 'Products',
                data: [
                    stockStatusData.in_stock || 0,
                    stockStatusData.low_stock || 0,
                    stockStatusData.out_of_stock || 0
                ],
                backgroundColor: [
                    'rgba(102, 126, 234, 0.7)',
                    'rgba(102, 126, 234, 0.6)',
                    'rgba(102, 126, 234, 0.5)',
                ],
                borderColor: [
                    'rgba(102, 126, 234, 1)',
                    'rgba(102, 126, 234, 1)',
                    'rgba(102, 126, 234, 1)',
                ],
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.parsed.y + ' products';
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });
}
</script>
</div>
@endsection
