<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductSize;
use App\Models\ProductColor;
use App\Models\Stock;
use App\Models\Income;
use App\Models\Expense;
use App\Models\Settings;
use App\Models\Employee;
use App\Models\Department;
use App\Models\Bill;
use App\Models\Attendance;
use App\Models\LeaveApplication;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Dompdf\Dompdf;
use Dompdf\Options;

class DashboardController extends Controller
{
    public function index()
    {
        try {
            // HR Statistics
            $totalEmployees = Employee::count();
            $totalDepartments = Department::where('is_active', '=', true, 'and')->count();
            
            // Today's attendance
            $todayPresent = Attendance::whereDate('date', today())
                ->where('status', '=', 'present', 'and')
                ->count();
            
            // Today's on leave (approved leaves that include today)
            $todayOnLeave = LeaveApplication::where('status', '=', 'approved', 'and')
                ->whereDate('start_date', '<=', today())
                ->whereDate('end_date', '>=', today())
                ->count();
            
            // Today's absent (total employees - present - on leave)
            $todayAbsent = max(0, $totalEmployees - $todayPresent - $todayOnLeave);

            // Income Statistics (instead of Bill)
            $userId = auth()->id();

            // Today's income
            $todayIncomeAmount = Income::where('created_by', '=', $userId, 'and')
                ->whereDate('income_date', today())
                ->sum('amount');
            $todayIncomeCount = Income::where('created_by', '=', $userId, 'and')
                ->whereDate('income_date', today())
                ->count();

            // This month's income
            $monthIncomeAmount = Income::where('created_by', '=', $userId, 'and')
                ->whereYear('income_date', now()->year)
                ->whereMonth('income_date', now()->month)
                ->sum('amount');
            $monthIncomeCount = Income::where('created_by', $userId)
                ->whereYear('income_date', now()->year)
                ->whereMonth('income_date', now()->month)
                ->count();

            // Total income (all time for this user)
            $totalIncomeAmount = Income::where('created_by', $userId)->sum('amount');
            $totalIncomeCount = Income::where('created_by', $userId)->count();

            // Expense Statistics
            // Today's expense
            $todayExpenseAmount = Expense::where('created_by', $userId)
                ->whereDate('expense_date', today())
                ->sum('amount');
            $todayExpenseCount = Expense::where('created_by', $userId)
                ->whereDate('expense_date', today())
                ->count();

            // This month's expense
            $monthExpenseAmount = Expense::where('created_by', $userId)
                ->whereYear('expense_date', now()->year)
                ->whereMonth('expense_date', now()->month)
                ->sum('amount');
            $monthExpenseCount = Expense::where('created_by', $userId)
                ->whereYear('expense_date', now()->year)
                ->whereMonth('expense_date', now()->month)
                ->count();

            // Total expense (all time for this user)
            $totalExpenseAmount = Expense::where('created_by', $userId)->sum('amount');
            $totalExpenseCount = Expense::where('created_by', $userId)->count();
            
            // Store & Inventory Statistics
            $storeStats = [
                'total_products' => Product::count(),
                'active_products' => Product::where('is_active', true)->count(),
                'total_categories' => ProductCategory::where('is_active', true)->count(),
                'total_sizes' => ProductSize::where('is_active', true)->count(),
                'total_colors' => ProductColor::where('is_active', true)->count(),
            ];

            // Calculate stock value and statistics
            $products = Product::with(['productCategory'])->get();
            $total_stock_value = 0;
            $low_stock_count = 0;
            $out_of_stock_count = 0;
            $total_quantity = 0;
            
            foreach ($products as $product) {
                $stock = $product->current_stock;
                $stock_value = $stock * $product->purchase_price;
                $total_stock_value += $stock_value;
                $total_quantity += $stock;
                
                if ($stock <= 0) {
                    $out_of_stock_count++;
                } elseif ($product->reorder_level && $stock <= $product->reorder_level) {
                    $low_stock_count++;
                }
            }

            $storeStats['total_stock_value'] = $total_stock_value;
            $storeStats['low_stock_count'] = $low_stock_count;
            $storeStats['out_of_stock_count'] = $out_of_stock_count;
            $storeStats['total_quantity'] = $total_quantity;

            // Top 5 Products by Stock Value
            $topProductsByValue = $products->map(function($product) {
                return [
                    'id' => $product->id,
                    'name' => $product->name,
                    'stock' => $product->current_stock,
                    'stock_value' => $product->current_stock * $product->purchase_price,
                    'purchase_price' => $product->purchase_price,
                    'category' => $product->productCategory ? $product->productCategory->name : ($product->category ?? 'N/A'),
                ];
            })->sortByDesc('stock_value')->take(5)->values();

            // Products by Category for chart
            $productsByCategory = DB::table('products')
                ->leftJoin('product_categories', 'products.category_id', '=', 'product_categories.id')
                ->select(
                    DB::raw('COALESCE(product_categories.name, products.category, "Uncategorized") as category_name'),
                    DB::raw('COUNT(*) as count')
                )
                ->groupBy('category_name')
                ->get()
                ->map(function($item) {
                    return [
                        'category_name' => $item->category_name,
                        'count' => (int)$item->count
                    ];
                })
                ->values();

            // Stock status distribution
            $stockStatus = [
                'in_stock' => $products->filter(fn($p) => $p->current_stock > 0)->count(),
                'low_stock' => $low_stock_count,
                'out_of_stock' => $out_of_stock_count,
            ];

            // Recent Stock Movements (last 10)
            $recentMovements = Stock::with('product')
                ->orderBy('created_at', 'desc')
                ->take(10)
                ->get();

        } catch (\Exception $e) {
            // If tables don't exist, use default values
            $totalEmployees = 0;
            $totalDepartments = 0;
            $todayPresent = 0;
            $todayOnLeave = 0;
            $todayAbsent = 0;
            $todayIncomeAmount = 0;
            $monthIncomeAmount = 0;
            $totalIncomeAmount = 0;
            $todayIncomeCount = 0;
            $monthIncomeCount = 0;
            $totalIncomeCount = 0;
            $todayExpenseAmount = 0;
            $monthExpenseAmount = 0;
            $totalExpenseAmount = 0;
            $todayExpenseCount = 0;
            $monthExpenseCount = 0;
            $totalExpenseCount = 0;
            $storeStats = [
                'total_products' => 0,
                'active_products' => 0,
                'total_categories' => 0,
                'total_sizes' => 0,
                'total_colors' => 0,
                'total_stock_value' => 0,
                'low_stock_count' => 0,
                'out_of_stock_count' => 0,
                'total_quantity' => 0,
            ];
            $topProductsByValue = collect([]);
            $productsByCategory = collect([]);
            $stockStatus = ['in_stock' => 0, 'low_stock' => 0, 'out_of_stock' => 0];
            $recentMovements = collect([]);
        }

        // Accounts & Finance Statistics
        try {
            $userId = auth()->id();
            
            // Income Statistics
            $totalIncome = Income::where('created_by', $userId)->sum('amount');
            $incomeCount = Income::where('created_by', $userId)->count();
            
            // Expense Statistics
            $totalExpense = Expense::where('created_by', $userId)->sum('amount');
            $expenseCount = Expense::where('created_by', $userId)->count();
            
            // Net Profit Calculations (using Income & Expense tables only)
            // Note: Bill-based incomes/expenses already create Income/Expense records,
            // so we should not add bill totals again (avoid double counting).
            $companyNetProfit = $totalIncome - $totalExpense; // Income - Expense
            $accountsFinanceNetProfit = $companyNetProfit;    // Same as company net profit from Accounts & Finance List
            
        } catch (\Exception $e) {
            $totalIncome = 0;
            $incomeCount = 0;
            $totalExpense = 0;
            $expenseCount = 0;
            $totalExpense = 0;
            $companyNetProfit = 0;
            $accountsFinanceNetProfit = 0;
        }

        $settings = Settings::getSettings();

        return view('dashboard.index', compact(
            'totalEmployees',
            'totalDepartments',
            'todayPresent',
            'todayOnLeave',
            'todayAbsent',
            'todayIncomeAmount',
            'monthIncomeAmount',
            'totalIncomeAmount',
            'todayIncomeCount',
            'monthIncomeCount',
            'totalIncomeCount',
            'todayExpenseAmount',
            'monthExpenseAmount',
            'totalExpenseAmount',
            'todayExpenseCount',
            'monthExpenseCount',
            'totalExpenseCount',
            'storeStats',
            'topProductsByValue',
            'productsByCategory',
            'stockStatus',
            'recentMovements',
            'totalIncome',
            'incomeCount',
            'totalExpense',
            'expenseCount',
            'companyNetProfit',
            'accountsFinanceNetProfit',
            'settings'
        ));
    }

    public function payment()
    {
        return view('dashboard.payment');
    }

    public function reports()
    {
        return view('dashboard.reports');
    }

    public function hr()
    {
        return view('dashboard.hr');
    }


    public function leave()
    {
        return view('dashboard.leave');
    }


    public function accounts()
    {
        return view('dashboard.accounts');
    }

    public function accountsList(Request $request)
    {
        $type = $request->get('type', 'all'); // all, income, expense
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');
        $search = $request->get('search');

        $incomesQuery = Income::where('created_by', auth()->id());
        $expensesQuery = Expense::where('created_by', auth()->id());

        // Apply filters
        if ($startDate) {
            $incomesQuery->where('income_date', '>=', $startDate);
            $expensesQuery->where('expense_date', '>=', $startDate);
        }
        if ($endDate) {
            $incomesQuery->where('income_date', '<=', $endDate);
            $expensesQuery->where('expense_date', '<=', $endDate);
        }
        if ($search) {
            $incomesQuery->where(function($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                  ->orWhere('income_no', 'like', '%' . $search . '%')
                  ->orWhere('source', 'like', '%' . $search . '%');
            });
            $expensesQuery->where(function($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                  ->orWhere('expense_no', 'like', '%' . $search . '%')
                  ->orWhere('category', 'like', '%' . $search . '%');
            });
        }

        // Get all for totals calculation
        $allIncomes = $type !== 'expense' ? $incomesQuery->get() : collect();
        $allExpenses = $type !== 'income' ? $expensesQuery->get() : collect();

        // Get all results to combine
        $incomes = $type !== 'expense' ? $incomesQuery->orderBy('income_date', 'desc')->get() : collect();
        $expenses = $type !== 'income' ? $expensesQuery->orderBy('expense_date', 'desc')->get() : collect();

        // Combine and sort
        $combined = collect();
        
        foreach ($incomes as $income) {
            $combined->push([
                'id' => $income->id,
                'type' => 'income',
                'number' => $income->income_no,
                'title' => $income->title,
                'date' => $income->income_date,
                'amount' => $income->amount,
                'source' => $income->source,
                'payment_method' => $income->payment_method,
                'description' => $income->description,
                'created_at' => $income->created_at,
            ]);
        }
        
        foreach ($expenses as $expense) {
            $combined->push([
                'id' => $expense->id,
                'type' => 'expense',
                'number' => $expense->expense_no,
                'title' => $expense->title,
                'date' => $expense->expense_date,
                'amount' => $expense->amount,
                'source' => $expense->category,
                'payment_method' => $expense->payment_method,
                'description' => $expense->description,
                'created_at' => $expense->created_at,
            ]);
        }

        // Sort by type (income first), then by date descending
        $combined = $combined->sort(function($a, $b) {
            if ($a['type'] !== $b['type']) {
                return $a['type'] === 'income' ? -1 : 1;
            }
            return $b['date'] <=> $a['date'];
        })->values();

        // Calculate totals from all records (avoid double counting bills)
        $totalIncome = $allIncomes->sum('amount');
        $totalExpense = $allExpenses->sum('amount');
        $netAmount = $totalIncome - $totalExpense;

        // Create pagination for combined results
        $perPage = 20;
        $currentPage = $request->get('page', 1);
        $items = $combined->slice(($currentPage - 1) * $perPage, $perPage)->values();
        $total = $combined->count();
        
        $paginator = new \Illuminate\Pagination\LengthAwarePaginator(
            $items,
            $total,
            $perPage,
            $currentPage,
            [
                'path' => $request->url(),
                'query' => $request->query()
            ]
        );

        return view('dashboard.accounts-list', compact('combined', 'paginator', 'type', 'startDate', 'endDate', 'search', 'totalIncome', 'totalExpense', 'netAmount'));
    }

    public function accountsExportPdf(Request $request)
    {
        $type = $request->get('type', 'all');
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');
        $search = $request->get('search');

        $incomesQuery = Income::where('created_by', auth()->id());
        $expensesQuery = Expense::where('created_by', auth()->id());

        if ($startDate) {
            $incomesQuery->where('income_date', '>=', $startDate);
            $expensesQuery->where('expense_date', '>=', $startDate);
        }
        if ($endDate) {
            $incomesQuery->where('income_date', '<=', $endDate);
            $expensesQuery->where('expense_date', '<=', $endDate);
        }
        if ($search) {
            $incomesQuery->where(function($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                  ->orWhere('income_no', 'like', '%' . $search . '%')
                  ->orWhere('source', 'like', '%' . $search . '%');
            });
            $expensesQuery->where(function($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                  ->orWhere('expense_no', 'like', '%' . $search . '%')
                  ->orWhere('category', 'like', '%' . $search . '%');
            });
        }

        $incomes = $type !== 'expense' ? $incomesQuery->orderBy('income_date', 'desc')->get() : collect();
        $expenses = $type !== 'income' ? $expensesQuery->orderBy('expense_date', 'desc')->get() : collect();

        $combined = collect();
        foreach ($incomes as $income) {
            $combined->push([
                'id' => $income->id,
                'type' => 'income',
                'number' => $income->income_no,
                'title' => $income->title,
                'date' => $income->income_date,
                'amount' => $income->amount,
                'source' => $income->source,
                'payment_method' => $income->payment_method,
            ]);
        }
        foreach ($expenses as $expense) {
            $combined->push([
                'id' => $expense->id,
                'type' => 'expense',
                'number' => $expense->expense_no,
                'title' => $expense->title,
                'date' => $expense->expense_date,
                'amount' => $expense->amount,
                'source' => $expense->category,
                'payment_method' => $expense->payment_method,
            ]);
        }

        // Sort by type (income first), then by date descending
        $combined = $combined->sort(function($a, $b) {
            if ($a['type'] !== $b['type']) {
                return $a['type'] === 'income' ? -1 : 1;
            }
            return $b['date'] <=> $a['date'];
        })->values();
        $totalIncome = $incomes->sum('amount');
        $totalExpense = $expenses->sum('amount');
        $netAmount = $totalIncome - $totalExpense;
        $settings = Settings::getSettings();

        // Get background image (AC Pad - Copy.jpg)
        $backgroundImageBase64 = $this->getImageBase64('storage/pdf-image/AC Pad - Copy.jpg');

        // Return HTML view with action buttons (Print and PDF download)
        // Users can use the action buttons to print or download PDF
        return view('dashboard.accounts-list-pdf', compact('combined', 'type', 'startDate', 'endDate', 'search', 'totalIncome', 'totalExpense', 'netAmount', 'settings', 'backgroundImageBase64'));
    }

    protected function getImageBase64(string $imagePath): ?string
    {
        $possiblePaths = [
            public_path($imagePath),
            storage_path('app/public/' . str_replace('storage/', '', $imagePath)),
            public_path('storage/' . str_replace('storage/', '', $imagePath)),
        ];

        foreach ($possiblePaths as $fullPath) {
            if (file_exists($fullPath) && is_file($fullPath)) {
                $imageData = @file_get_contents($fullPath);
                $imageInfo = @getimagesize($fullPath);

                if ($imageData && $imageInfo !== false) {
                    $mimeType = $imageInfo['mime'] ?? 'image/png';
                    return 'data:' . $mimeType . ';base64,' . base64_encode($imageData);
                }
            }
        }

        return null;
    }

    public function role()
    {
        return view('dashboard.role');
    }

    public function settings()
    {
        return redirect()->route('settings');
    }
}
