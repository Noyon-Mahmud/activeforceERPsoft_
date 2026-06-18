<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Stock;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Settings;
use App\Models\ProductCategory;
use App\Models\ProductSize;
use App\Models\ProductColor;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Dompdf\Dompdf;
use Dompdf\Options;

class StoreController extends Controller
{
    public function index(Request $request)
    {
        $tab = request()->get('tab', 'stock');
        
        try {
            // Build query with filters
            $query = Product::with(['productCategory', 'productSize', 'productColor']);
            
            // Search functionality
            if ($request->has('search') && !empty($request->search)) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('name', 'like', '%' . $search . '%')
                      ->orWhere('product_code', 'like', '%' . $search . '%')
                      ->orWhere('description', 'like', '%' . $search . '%');
                });
            }
            
            // Filter by category
            if ($request->has('category') && !empty($request->category)) {
                if (is_numeric($request->category)) {
                    $query->where('category_id', $request->category);
                } else {
                    $query->where('category', $request->category);
                }
            }
            
            // Filter by size
            if ($request->has('size') && !empty($request->size)) {
                $query->where('size_id', $request->size);
            }
            
            // Filter by color
            if ($request->has('color') && !empty($request->color)) {
                $query->where('color_id', $request->color);
            }
            
            // Filter by stock status
            if ($request->has('stock_status') && !empty($request->stock_status)) {
                if ($request->stock_status === 'in_stock') {
                    $query->where('current_stock', '>', 0);
                } elseif ($request->stock_status === 'out_of_stock') {
                    $query->where('current_stock', '<=', 0);
                } elseif ($request->stock_status === 'low_stock') {
                    $query->where('current_stock', '>', 0)
                          ->where('current_stock', '<=', 10); // Adjust threshold as needed
                }
            }
            
            // Load all products with relationships
            $products = $query->orderBy('name', 'asc')
                ->get()
                ->map(function($product) {
                    // Add image_url attribute using product image route with cache-busting version
                    if ($product->image) {
                        $version = $product->updated_at ? $product->updated_at->timestamp : time();
                        $product->image_url = route('store.product.image', ['product' => $product->id, 'v' => $version]);
                    } else {
                        $product->image_url = null;
                    }
                    return $product;
                });
            
            $categories = ProductCategory::where('is_active', true)->orderBy('name', 'asc')->get();
            $sizes = ProductSize::where('is_active', true)->orderBy('name', 'asc')->get();
            $colors = ProductColor::where('is_active', true)->orderBy('name', 'asc')->get();
            
            // Get old categories for backward compatibility
            $oldCategories = Product::whereNotNull('category')
                ->where('category', '!=', '')
                ->distinct()
                ->pluck('category')
                ->filter()
                ->sort()
                ->values();
            
            // Prepare products data for JavaScript
            $productsData = $products->map(function($product) {
                return [
                    'id' => $product->id,
                    'product_code' => $product->product_code,
                    'name' => $product->name,
                    'description' => $product->description,
                    'category' => $product->category,
                    'category_id' => $product->category_id,
                    'size_id' => $product->size_id,
                    'color_id' => $product->color_id,
                    'weight' => $product->weight,
                    'unit' => $product->unit,
                    'purchase_price' => $product->purchase_price,
                    'selling_price' => $product->selling_price,
                    'wholesale_price' => $product->wholesale_price,
                    'image' => $product->image,
                    'image_url' => $product->image_url,
                    'is_active' => $product->is_active,
                    'current_stock' => $product->current_stock,
                    'product_category' => $product->productCategory ? [
                        'id' => $product->productCategory->id,
                        'name' => $product->productCategory->name
                    ] : null,
                    'product_size' => $product->productSize ? [
                        'id' => $product->productSize->id,
                        'name' => $product->productSize->name
                    ] : null,
                    'product_color' => $product->productColor ? [
                        'id' => $product->productColor->id,
                        'name' => $product->productColor->name,
                        'color_code' => $product->productColor->color_code
                    ] : null,
                ];
            });
            
            return view('dashboard.store', compact('products', 'productsData', 'categories', 'sizes', 'colors', 'oldCategories', 'tab'));
        } catch (\Exception $e) {
            // If tables don't exist yet, return empty collections
            $products = collect([]);
            $productsData = collect([]);
            $categories = collect([]);
            $sizes = collect([]);
            $colors = collect([]);
            $oldCategories = collect([]);
            
            return view('dashboard.store', compact('products', 'productsData', 'categories', 'sizes', 'colors', 'oldCategories', 'tab'));
        }
    }

    // Product Management
    public function storeProduct(Request $request)
    {
        try {
            $validated = $request->validate([
                'product_code' => 'nullable|string|max:255|unique:products,product_code',
                'name' => 'required|string|max:255',
                'description' => 'nullable|string',
                'category' => 'nullable|string|max:255',
                'category_id' => 'nullable|exists:product_categories,id',
                'size_id' => 'nullable|exists:product_sizes,id',
                'color_id' => 'nullable|exists:product_colors,id',
                'weight' => 'nullable|numeric|min:0',
                'unit' => 'required|string|max:50',
                'purchase_price' => 'required|numeric|min:0',
                'selling_price' => 'required|numeric|min:0',
                'wholesale_price' => 'nullable|numeric|min:0',
                'reorder_level' => 'nullable|integer|min:0',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'is_active' => 'nullable|boolean',
            ]);

            if (!$validated['product_code']) {
                $validated['product_code'] = 'PRD-' . strtoupper(Str::random(8));
            }

            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imageName = time() . '_' . Str::slug(pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $image->getClientOriginalExtension();
                $imagePath = $image->storeAs('products', $imageName, 'public');
                $validated['image'] = $imagePath;
            }

            $validated['is_active'] = $request->has('is_active') ? true : false;

            Product::create($validated);

            // Return JSON response for AJAX requests
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'পণ্য সফলভাবে যোগ করা হয়েছে!'
                ]);
            }

            return redirect()->route('store')->with('success', 'পণ্য সফলভাবে যোগ করা হয়েছে!');
        } catch (\Illuminate\Validation\ValidationException $e) {
            // Handle validation errors for AJAX requests
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'ভ্যালিডেশন ত্রুটি',
                    'errors' => $e->errors()
                ], 422);
            }
            throw $e;
        }
    }

    public function updateProduct(Request $request, Product $product)
    {
            $validated = $request->validate([
                'product_code' => 'nullable|string|max:255|unique:products,product_code,' . $product->id,
                'name' => 'required|string|max:255',
                'description' => 'nullable|string',
                'category' => 'nullable|string|max:255',
                'category_id' => 'nullable|exists:product_categories,id',
                'size_id' => 'nullable|exists:product_sizes,id',
                'color_id' => 'nullable|exists:product_colors,id',
                'weight' => 'nullable|numeric|min:0',
                'unit' => 'required|string|max:50',
                'purchase_price' => 'required|numeric|min:0',
                'selling_price' => 'required|numeric|min:0',
                'wholesale_price' => 'nullable|numeric|min:0',
                'reorder_level' => 'nullable|integer|min:0',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'is_active' => 'nullable|boolean',
            ]);

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }
            
            $image = $request->file('image');
            $imageName = time() . '_' . Str::slug(pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $image->getClientOriginalExtension();
            $imagePath = $image->storeAs('products', $imageName, 'public');
            $validated['image'] = $imagePath;
        }

        $validated['is_active'] = $request->has('is_active') ? true : false;

        $product->update($validated);

        // Return JSON response for AJAX requests
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'পণ্য সফলভাবে আপডেট করা হয়েছে!'
            ]);
        }

        return redirect()->route('store')->with('success', 'পণ্য সফলভাবে আপডেট করা হয়েছে!');
    }

    public function destroyProduct(Request $request, Product $product)
    {
        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }
        $product->delete();

        // Return JSON response for AJAX requests
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'পণ্য সফলভাবে মুছে ফেলা হয়েছে!'
            ]);
        }

        return redirect()->route('store')->with('success', 'পণ্য সফলভাবে মুছে ফেলা হয়েছে!');
    }

    /**
     * Serve product image from storage safely (for environments where /storage URL is restricted)
     */
    public function productImage(Product $product)
    {
        if (!$product->image || !Storage::disk('public')->exists($product->image)) {
            abort(404);
        }

        $path = Storage::disk('public')->path($product->image);

        return response()->file($path, [
            'Content-Type' => mime_content_type($path),
        ]);
    }

    // Product Category Management (New System)
    public function storeProductCategory(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:product_categories,name',
            'description' => 'nullable|string',
        ]);

        $category = ProductCategory::create([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'is_active' => true,
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Category created successfully',
                'data' => $category
            ]);
        }

        return redirect()->route('store', ['tab' => 'categories'])->with('success', 'Category created successfully');
    }

    public function updateProductCategory(Request $request, ProductCategory $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:product_categories,name,' . $category->id,
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);

        $category->update($validated);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Category updated successfully',
                'data' => $category
            ]);
        }

        return redirect()->route('store', ['tab' => 'categories'])->with('success', 'Category updated successfully');
    }

    public function destroyProductCategory(ProductCategory $category)
    {
        // Set category_id to null for all products using this category
        Product::where('category_id', $category->id)->update(['category_id' => null]);
        $category->delete();

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Category deleted successfully'
            ]);
        }

        return redirect()->route('store', ['tab' => 'categories'])->with('success', 'Category deleted successfully');
    }

    // Product Size Management
    public function storeProductSize(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:product_sizes,name',
            'description' => 'nullable|string',
        ]);

        $size = ProductSize::create([
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'is_active' => true,
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Size created successfully',
                'data' => $size
            ]);
        }

        return redirect()->route('store', ['tab' => 'sizes'])->with('success', 'Size created successfully');
    }

    public function updateProductSize(Request $request, ProductSize $size)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:product_sizes,name,' . $size->id,
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);

        $size->update($validated);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Size updated successfully',
                'data' => $size
            ]);
        }

        return redirect()->route('store', ['tab' => 'sizes'])->with('success', 'Size updated successfully');
    }

    public function destroyProductSize(ProductSize $size)
    {
        Product::where('size_id', $size->id)->update(['size_id' => null]);
        $size->delete();

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Size deleted successfully'
            ]);
        }

        return redirect()->route('store', ['tab' => 'sizes'])->with('success', 'Size deleted successfully');
    }

    // Product Color Management
    public function storeProductColor(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:product_colors,name',
            'color_code' => 'nullable|string|max:7',
            'description' => 'nullable|string',
        ]);

        $color = ProductColor::create([
            'name' => $validated['name'],
            'color_code' => $validated['color_code'] ?? null,
            'description' => $validated['description'] ?? null,
            'is_active' => true,
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Color created successfully',
                'data' => $color
            ]);
        }

        return redirect()->route('store', ['tab' => 'colors'])->with('success', 'Color created successfully');
    }

    public function updateProductColor(Request $request, ProductColor $color)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:product_colors,name,' . $color->id,
            'color_code' => 'nullable|string|max:7',
            'description' => 'nullable|string',
            'is_active' => 'nullable|boolean',
        ]);

        $color->update($validated);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Color updated successfully',
                'data' => $color
            ]);
        }

        return redirect()->route('store', ['tab' => 'colors'])->with('success', 'Color updated successfully');
    }

    public function destroyProductColor(ProductColor $color)
    {
        Product::where('color_id', $color->id)->update(['color_id' => null]);
        $color->delete();

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Color deleted successfully'
            ]);
        }

        return redirect()->route('store', ['tab' => 'colors'])->with('success', 'Color deleted successfully');
    }

    // Old Category Management (Backward Compatibility)
    public function deleteCategory(Request $request)
    {
        $request->validate([
            'category' => 'required|string'
        ]);

        // Remove category from all products
        Product::where('category', $request->category)->update(['category' => null]);

        return response()->json([
            'success' => true,
            'message' => 'Category deleted successfully'
        ]);
    }

    // Stock Management
    public function adjustStock(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|numeric|min:0',
            'weight' => 'nullable|numeric|min:0',
            'type' => 'required|in:in,out,adjustment',
            'notes' => 'nullable|string',
        ]);

        // Get product for weight calculation
        $product = Product::findOrFail($validated['product_id']);
        
        // Calculate weight if not provided and product has weight
        $weight = $validated['weight'] ?? null;
        if (!$weight && $product->weight) {
            $weight = $product->weight * abs($validated['quantity']);
        }

        Stock::create([
            'product_id' => $validated['product_id'],
            'quantity' => abs($validated['quantity']),
            'weight' => $weight,
            'type' => $validated['type'],
            'notes' => $validated['notes'],
            'created_by' => auth()->id(),
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Stock updated successfully'
            ]);
        }

        return redirect()->route('store', ['tab' => 'stock'])->with('success', 'স্টক সফলভাবে আপডেট করা হয়েছে!');
    }

    // Purchase Management
    public function purchases()
    {
        $purchases = Purchase::with(['items.product', 'creator'])->latest()->paginate(20);
        return view('dashboard.purchases', compact('purchases'));
    }

    public function storePurchase(Request $request)
    {
        $validated = $request->validate([
            'purchase_date' => 'required|date',
            'supplier_name' => 'required|string|max:255',
            'supplier_phone' => 'nullable|string|max:255',
            'supplier_email' => 'nullable|email|max:255',
            'supplier_address' => 'nullable|string',
            'discount' => 'nullable|numeric|min:0',
            'tax' => 'nullable|numeric|min:0',
            'payment_status' => 'required|in:pending,partial,paid',
            'payment_method' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        // Generate purchase number
        $purchaseNumber = 'PUR-' . date('Ymd') . '-' . strtoupper(Str::random(6));

        $subtotal = 0;
        foreach ($validated['items'] as $item) {
            $subtotal += $item['quantity'] * $item['unit_price'];
        }

        $discount = $validated['discount'] ?? 0;
        $tax = $validated['tax'] ?? 0;
        $total = $subtotal - $discount + $tax;

        $purchase = Purchase::create([
            'purchase_number' => $purchaseNumber,
            'purchase_date' => $validated['purchase_date'],
            'supplier_name' => $validated['supplier_name'],
            'supplier_phone' => $validated['supplier_phone'] ?? null,
            'supplier_email' => $validated['supplier_email'] ?? null,
            'supplier_address' => $validated['supplier_address'] ?? null,
            'subtotal' => $subtotal,
            'discount' => $discount,
            'tax' => $tax,
            'total' => $total,
            'payment_status' => $validated['payment_status'],
            'payment_method' => $validated['payment_method'] ?? null,
            'notes' => $validated['notes'] ?? null,
            'created_by' => auth()->id(),
        ]);

        // Create purchase items and update stock
        foreach ($validated['items'] as $item) {
            PurchaseItem::create([
                'purchase_id' => $purchase->id,
                'product_id' => $item['product_id'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'total' => $item['quantity'] * $item['unit_price'],
            ]);

            // Add stock
            Stock::create([
                'product_id' => $item['product_id'],
                'quantity' => $item['quantity'],
                'type' => 'in',
                'reference_type' => 'purchase',
                'reference_id' => $purchase->id,
                'notes' => 'Purchase: ' . $purchaseNumber,
                'created_by' => auth()->id(),
            ]);
        }

        return redirect()->route('store.purchases')->with('success', 'ক্রয় সফলভাবে তৈরি করা হয়েছে!');
    }

    public function destroyPurchase(Purchase $purchase)
    {
        // Reverse stock entries
        foreach ($purchase->items as $item) {
            Stock::where('reference_type', 'purchase')
                ->where('reference_id', $purchase->id)
                ->where('product_id', $item->product_id)
                ->delete();
        }

        $purchase->delete();

        return redirect()->route('store.purchases')->with('success', 'ক্রয় সফলভাবে মুছে ফেলা হয়েছে!');
    }

    // Invoice Management
    public function invoices()
    {
        $invoices = Invoice::with(['items.product', 'creator'])->latest()->paginate(20);
        return view('dashboard.invoices', compact('invoices'));
    }

    public function createInvoice()
    {
        $products = Product::where('is_active', true)->orderBy('name')->get();
        return view('dashboard.invoice-create', compact('products'));
    }

    public function storeInvoice(Request $request)
    {
        $validated = $request->validate([
            'invoice_date' => 'required|date',
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'nullable|string|max:255',
            'customer_email' => 'nullable|email|max:255',
            'customer_address' => 'nullable|string',
            'discount' => 'nullable|numeric|min:0',
            'tax' => 'nullable|numeric|min:0',
            'payment_status' => 'required|in:pending,partial,paid',
            'payment_method' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        // Check stock availability
        foreach ($validated['items'] as $item) {
            $product = Product::findOrFail($item['product_id']);
            if ($product->current_stock < $item['quantity']) {
                return redirect()->back()->with('error', "{$product->name} এর পর্যাপ্ত স্টক নেই! (বর্তমান: {$product->current_stock})");
            }
        }

        // Generate invoice number
        $invoiceNumber = 'INV-' . date('Ymd') . '-' . strtoupper(Str::random(6));

        $subtotal = 0;
        foreach ($validated['items'] as $item) {
            $subtotal += $item['quantity'] * $item['unit_price'];
        }

        $discount = $validated['discount'] ?? 0;
        $tax = $validated['tax'] ?? 0;
        $total = $subtotal - $discount + $tax;

        $invoice = Invoice::create([
            'invoice_number' => $invoiceNumber,
            'invoice_date' => $validated['invoice_date'],
            'customer_name' => $validated['customer_name'],
            'customer_phone' => $validated['customer_phone'] ?? null,
            'customer_email' => $validated['customer_email'] ?? null,
            'customer_address' => $validated['customer_address'] ?? null,
            'subtotal' => $subtotal,
            'discount' => $discount,
            'tax' => $tax,
            'total' => $total,
            'payment_status' => $validated['payment_status'],
            'payment_method' => $validated['payment_method'] ?? null,
            'notes' => $validated['notes'] ?? null,
            'created_by' => auth()->id(),
        ]);

        // Create invoice items and update stock
        foreach ($validated['items'] as $item) {
            InvoiceItem::create([
                'invoice_id' => $invoice->id,
                'product_id' => $item['product_id'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'total' => $item['quantity'] * $item['unit_price'],
            ]);

            // Deduct stock
            Stock::create([
                'product_id' => $item['product_id'],
                'quantity' => $item['quantity'],
                'type' => 'out',
                'reference_type' => 'invoice',
                'reference_id' => $invoice->id,
                'notes' => 'Invoice: ' . $invoiceNumber,
                'created_by' => auth()->id(),
            ]);
        }

        return redirect()->route('store.invoices')->with('success', 'ইনভয়েস সফলভাবে তৈরি করা হয়েছে!');
    }

    public function showInvoice(Invoice $invoice)
    {
        $invoice->load(['items.product', 'creator']);
        $settings = Settings::getSettings();
        return view('dashboard.invoice-show', compact('invoice', 'settings'));
    }

    public function printInvoice(Invoice $invoice)
    {
        try {
            $user = auth()->user();
            
            // Allow access if user is the creator, super admin, or admin (similar to employee profile PDF)
            if ($invoice->created_by !== $user->id && !$user->isSuperAdmin() && $user->role !== 'admin') {
                abort(403, 'Unauthorized');
            }
            
            $settings = Settings::getSettings();
            $invoice->load(['items.product', 'creator']);

            // Convert logo to base64 for PDF
            $logoBase64 = null;
            if ($settings->company_logo) {
                $possiblePaths = [
                    storage_path('app/public/' . $settings->company_logo),
                    public_path('storage/' . $settings->company_logo),
                    storage_path('app/' . $settings->company_logo),
                ];
                
                foreach ($possiblePaths as $logoPath) {
                    if (file_exists($logoPath) && is_file($logoPath)) {
                        try {
                            $imageData = file_get_contents($logoPath);
                            $imageInfo = @getimagesize($logoPath);
                            if ($imageInfo !== false) {
                                $mimeType = $imageInfo['mime'] ?? 'image/png';
                                $logoBase64 = 'data:' . $mimeType . ';base64,' . base64_encode($imageData);
                                break;
                            }
                        } catch (\Exception $e) {
                            continue;
                        }
                    }
                }
            }

            $html = view('dashboard.invoice-print', compact('invoice', 'settings', 'logoBase64'))->render();

            $options = new Options();
            $options->set('isHtml5ParserEnabled', true);
            $options->set('isRemoteEnabled', true);
            $options->set('defaultFont', 'Arial');
            $options->set('chroot', public_path());
            $options->set('isPhpEnabled', true);

            $dompdf = new Dompdf($options);
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();

            return $dompdf->stream('invoice-' . $invoice->invoice_number . '.pdf', ['Attachment' => false]);
        } catch (\Exception $e) {
            abort(500, 'Error loading PDF: ' . $e->getMessage());
        }
    }

    public function destroyInvoice(Invoice $invoice)
    {
        // Reverse stock entries
        foreach ($invoice->items as $item) {
            Stock::where('reference_type', 'invoice')
                ->where('reference_id', $invoice->id)
                ->where('product_id', $item->product_id)
                ->delete();
        }

        $invoice->delete();

        return redirect()->route('store.invoices')->with('success', 'ইনভয়েস সফলভাবে মুছে ফেলা হয়েছে!');
    }
}

