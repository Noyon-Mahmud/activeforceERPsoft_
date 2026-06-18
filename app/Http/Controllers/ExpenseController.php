<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Expense;
use App\Models\ExpenseCategory;
use App\Models\Settings;
use Illuminate\Support\Facades\DB;
use Dompdf\Dompdf;
use Dompdf\Options;

class ExpenseController extends Controller
{
    public function index()
    {
        $settings = Settings::getSettings();
        
        // Fetch all categories from the new table
        $categories = ExpenseCategory::where('created_by', '=', auth()->id(), 'and')
            ->orderBy('name')
            ->get();

        // Calculate stats for categories based on expense records
        $expenseStats = Expense::where('created_by', '=', auth()->id(), 'and')
            ->select('category', DB::raw('SUM(amount) as total_amount'), DB::raw('COUNT(*) as entry_count'))
            ->groupBy('category')
            ->orderBy('total_amount', 'desc')
            ->get();
            
        // Map stats to categories list
        $categorySummary = $categories->map(function($cat) use ($expenseStats) {
            $stats = $expenseStats->where('category', $cat->name)->first();
            return (object)[
                'id' => $cat->id,
                'name' => $cat->name,
                'description' => $cat->description,
                'total_amount' => $stats ? $stats->total_amount : 0,
                'entry_count' => $stats ? $stats->entry_count : 0,
            ];
        })->sortByDesc('total_amount')->values();

        return view('dashboard.expense', [
            'settings' => $settings,
            'expenseCategories' => $categorySummary,
            'categoryList' => $categories
        ]);
    }

    public function categoryExpenses($categoryName)
    {
        $settings = Settings::getSettings();
        
        $expenses = Expense::where('category', '=', $categoryName, 'and')
            ->where('created_by', '=', auth()->id(), 'and')
            ->orderBy('expense_date', 'desc')
            ->get();

        return view('dashboard.expense-category-list', [
            'settings' => $settings,
            'expenses' => $expenses,
            'categoryName' => $categoryName
        ]);
    }

    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:expense_categories,name',
            'description' => 'nullable|string',
        ]);

        ExpenseCategory::create([
            'name' => $request->name,
            'description' => $request->description,
            'created_by' => auth()->id(),
        ]);

        return response()->json(['success' => true, 'message' => 'Category added successfully!']);
    }

    public function updateCategory(Request $request, ExpenseCategory $category)
    {
        if ($category->created_by != auth()->id()) {
            abort(403);
        }

        $request->validate([
            'name' => 'required|string|max:255|unique:expense_categories,name,' . $category->id,
            'description' => 'nullable|string',
        ]);

        $oldName = $category->name;
        $newName = $request->name;

        $category->update([
            'name' => $newName,
            'description' => $request->description,
        ]);

        // Update existing expenses if name changed
        if ($oldName !== $newName) {
            Expense::where('category', '=', $oldName)
                ->where('created_by', '=', auth()->id())
                ->update(['category' => $newName]);
        }

        return response()->json(['success' => true, 'message' => 'Category updated successfully!']);
    }

    public function deleteCategory($id)
    {
        $category = ExpenseCategory::where('id', '=', $id, 'and')->where('created_by', '=', auth()->id(), 'and')->firstOrFail();
        
        $count = Expense::where('category', '=', $category->name, 'and')->count();
        if ($count > 0) {
            return response()->json(['success' => false, 'message' => 'Cannot delete category with existing expense records.']);
        }
        
        $category->delete();
        return response()->json(['success' => true, 'message' => 'Category deleted successfully!']);
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'expense_no' => 'required|string|max:255|unique:expenses,expense_no',
                'expense_date' => 'required|date',
                'category' => 'required|string|max:255',
                'description' => 'nullable|string',
                'amount' => 'required|numeric|min:0',
                'payment_method' => 'nullable|string|max:255',
                'vendor' => 'nullable|string|max:255',
                'reference' => 'nullable|string|max:255',
                'notes' => 'nullable|string',
            ]);

            $validated['created_by'] = auth()->id();

            $expense = Expense::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Expense saved successfully',
                'expense' => $expense,
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function list()
    {
        $expenses = Expense::where('created_by', '=', auth()->id(), 'and')
            ->orderBy('expense_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('dashboard.expense-list', compact('expenses'));
    }

    public function show(Expense $expense)
    {
        if ($expense->created_by != auth()->id()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        return response()->json([
            'success' => true,
            'expense' => $expense,
        ]);
    }

    public function update(Request $request, Expense $expense)
    {
        try {
            if ($expense->created_by != auth()->id()) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
            }

            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'expense_no' => 'required|string|max:255|unique:expenses,expense_no,' . $expense->id,
                'expense_date' => 'required|date',
                'category' => 'required|string|max:255',
                'description' => 'nullable|string',
                'amount' => 'required|numeric|min:0',
                'payment_method' => 'nullable|string|max:255',
                'vendor' => 'nullable|string|max:255',
                'reference' => 'nullable|string|max:255',
                'notes' => 'nullable|string',
            ]);

            $expense->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Expense updated successfully',
                'expense' => $expense,
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function destroy(Expense $expense)
    {
        $user = auth()->user();
        
        if ($expense->created_by != $user->id && !$user->isSuperAdmin() && $user->role !== 'admin') {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        $expense->delete();

        return response()->json([
            'success' => true,
            'message' => 'Expense deleted successfully',
        ]);
    }

    public function exportPdf(Expense $expense)
    {
        try {
            $user = auth()->user();
            if ($expense->created_by != $user->id && !$user->isSuperAdmin() && $user->role !== 'admin') {
                abort(403, 'Unauthorized');
            }
            $settings = Settings::getSettings();
            $backgroundImageBase64 = $this->getImageBase64('storage/pdf-image/AC Pad - Copy.jpg');
            return view('dashboard.expense-pdf', compact('expense', 'settings', 'backgroundImageBase64'));
        } catch (\Exception $e) {
            abort(500, 'Error loading PDF: ' . $e->getMessage());
        }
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
    public function exportCategoryPdf($categoryName)
    {
        try {
            $settings = Settings::getSettings();
            $items = Expense::where('category', '=', $categoryName, 'and')
                ->where('created_by', '=', auth()->id(), 'and')
                ->orderBy('expense_date', 'asc')
                ->get();
            
            $backgroundImageBase64 = $this->getImageBase64('storage/pdf-image/AC Pad - Copy.jpg');
            $type = 'Expense';
            
            return view('dashboard.bulk-pdf', compact('items', 'categoryName', 'settings', 'backgroundImageBase64', 'type'));
        } catch (\Exception $e) {
            abort(500, 'Error loading PDF: ' . $e->getMessage());
        }
    }
}
