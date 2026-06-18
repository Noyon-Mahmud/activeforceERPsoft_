<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Income;
use App\Models\IncomeCategory;
use App\Models\Settings;
use Illuminate\Support\Facades\DB;
use Dompdf\Dompdf;
use Dompdf\Options;

class IncomeController extends Controller
{
    public function index()
    {
        $settings = Settings::getSettings();
        
        // Fetch all categories from the new table
        $categories = IncomeCategory::where('created_by', '=', auth()->id(), 'and')
            ->orderBy('name')
            ->get();

        // Calculate stats for categories based on income records
        $incomeCategories = Income::where('created_by', '=', auth()->id(), 'and')
            ->select('source', DB::raw('SUM(amount) as total_amount'), DB::raw('COUNT(*) as entry_count'))
            ->groupBy('source')
            ->orderBy('total_amount', 'desc')
            ->get();
            
        // Map stats to categories list to ensure even categories without incomes show up
        $categorySummary = $categories->map(function($cat) use ($incomeCategories) {
            $stats = $incomeCategories->where('source', $cat->name)->first();
            return (object)[
                'id' => $cat->id,
                'source' => $cat->name,
                'description' => $cat->description,
                'total_amount' => $stats ? $stats->total_amount : 0,
                'entry_count' => $stats ? $stats->entry_count : 0,
            ];
        })->sortByDesc('total_amount')->values();

        return view('dashboard.income', [
            'settings' => $settings,
            'incomeCategories' => $categorySummary,
            'categoryList' => $categories // For the dropdown
        ]);
    }

    public function categoryIncomes($categoryName)
    {
        $settings = Settings::getSettings();
        
        $incomes = Income::where('source', '=', $categoryName, 'and')
            ->where('created_by', '=', auth()->id(), 'and')
            ->orderBy('income_date', 'desc')
            ->get();

        return view('dashboard.income-category-list', [
            'settings' => $settings,
            'incomes' => $incomes,
            'categoryName' => $categoryName
        ]);
    }

    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:income_categories,name',
            'description' => 'nullable|string',
        ]);

        IncomeCategory::create([
            'name' => $request->name,
            'description' => $request->description,
            'created_by' => auth()->id(),
        ]);

        return response()->json(['success' => true, 'message' => 'Category added successfully!']);
    }

    public function updateCategory(Request $request, IncomeCategory $category)
    {
        if ($category->created_by != auth()->id()) {
            abort(403);
        }

        $request->validate([
            'name' => 'required|string|max:255|unique:income_categories,name,' . $category->id,
            'description' => 'nullable|string',
        ]);

        $oldName = $category->name;
        $newName = $request->name;

        $category->update([
            'name' => $newName,
            'description' => $request->description,
        ]);

        // Update existing incomes if name changed
        if ($oldName !== $newName) {
            Income::where('source', '=', $oldName, 'and')
                ->where('created_by', '=', auth()->id(), 'and')
                ->update(['source' => $newName]);
        }

        return response()->json(['success' => true, 'message' => 'Category updated successfully!']);
    }

    public function deleteCategory($id)
    {
        $category = IncomeCategory::where('id', '=', $id, 'and')->first();
        
        if (!$category) {
            return response()->json(['success' => false, 'message' => 'Category not found.']);
        }

        // Authorization: Allow if owner or super admin
        if ($category->created_by && $category->created_by != auth()->id() && !auth()->user()->isSuperAdmin()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized action.']);
        }
        
        // Check if incomes exist for this category
        $count = Income::where('source', '=', $category->name, 'and')->count();
        if ($count > 0) {
            return response()->json(['success' => false, 'message' => 'Cannot delete category with existing income records.']);
        }
        
        $category->delete();
        return response()->json(['success' => true, 'message' => 'Category deleted successfully!']);
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'income_no' => 'required|string|max:255|unique:incomes,income_no',
                'income_date' => 'required|date',
                'source' => 'required|string|max:255',
                'description' => 'nullable|string',
                'amount' => 'required|numeric|min:0',
                'payment_method' => 'nullable|string|max:255',
                'reference' => 'nullable|string|max:255',
                'notes' => 'nullable|string',
            ]);

            $validated['created_by'] = auth()->id();

            $income = Income::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Income saved successfully',
                'income' => $income,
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
        $incomes = Income::where('created_by', '=', auth()->id(), 'and')
            ->orderBy('income_date', 'desc')
            ->get();
            
        return view('dashboard.income-list', compact('incomes'));
    }

    public function show(Income $income)
    {
        if ($income->created_by != auth()->id()) {
            abort(403);
        }

        if (request()->query('format') === 'json') {
            return response()->json([
                'success' => true,
                'income' => $income
            ]);
        }

        return view('dashboard.income-show', compact('income'));
    }

    public function exportPdf(Income $income)
    {
        try {
            $user = auth()->user();
            if ($income->created_by != $user->id && !$user->isSuperAdmin() && $user->role !== 'admin') {
                abort(403, 'Unauthorized');
            }
            $settings = Settings::getSettings();
            $backgroundImageBase64 = $this->getImageBase64('storage/pdf-image/AC Pad - Copy.jpg');
            return view('dashboard.income-pdf', compact('income', 'settings', 'backgroundImageBase64'));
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

    public function update(Request $request, Income $income)
    {
        if ($income->created_by != auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'income_no' => 'required|string|max:255|unique:incomes,income_no,' . $income->id,
            'income_date' => 'required|date',
            'source' => 'required|string|max:255',
            'description' => 'nullable|string',
            'amount' => 'required|numeric|min:0',
            'payment_method' => 'nullable|string|max:255',
            'reference' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        $income->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Income updated successfully',
            'income' => $income,
        ]);
    }

    public function destroy(Income $income)
    {
        if ($income->created_by != auth()->id()) {
            abort(403);
        }

        $income->delete();

        return response()->json([
            'success' => true,
            'message' => 'Income deleted successfully',
        ]);
    }
    public function exportCategoryPdf($categoryName)
    {
        try {
            $settings = Settings::getSettings();
            $items = Income::where('source', '=', $categoryName, 'and')
                ->where('created_by', '=', auth()->id(), 'and')
                ->orderBy('income_date', 'asc')
                ->get();
            
            $backgroundImageBase64 = $this->getImageBase64('storage/pdf-image/AC Pad - Copy.jpg');
            $type = 'Income';
            
            return view('dashboard.bulk-pdf', compact('items', 'categoryName', 'settings', 'backgroundImageBase64', 'type'));
        } catch (\Exception $e) {
            abort(500, 'Error loading PDF: ' . $e->getMessage());
        }
    }
}
