<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Product;
use App\Models\Stock;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Dompdf\Dompdf;
use Dompdf\Options;

class SalesController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');
        $search = $request->get('search');
        $paymentStatus = $request->get('payment_status', 'all');
        
        $invoicesQuery = Invoice::with(['items.product', 'creator']);
        
        // Apply filters
        if ($startDate) {
            $invoicesQuery->whereDate('invoice_date', '>=', $startDate);
        }
        if ($endDate) {
            $invoicesQuery->whereDate('invoice_date', '<=', $endDate);
        }
        if ($paymentStatus !== 'all') {
            $invoicesQuery->where('payment_status', $paymentStatus);
        }
        if ($search) {
            $invoicesQuery->where(function($q) use ($search) {
                $q->where('invoice_number', 'like', '%' . $search . '%')
                  ->orWhere('customer_name', 'like', '%' . $search . '%')
                  ->orWhere('customer_phone', 'like', '%' . $search . '%')
                  ->orWhere('customer_email', 'like', '%' . $search . '%');
            });
        }
        
        $invoices = $invoicesQuery->latest()->paginate(40);
            
        // Statistics
        $todaySales = Invoice::whereDate('invoice_date', today())->sum('total');
        $monthSales = Invoice::whereMonth('invoice_date', now()->month)
            ->whereYear('invoice_date', now()->year)
            ->sum('total');
        $totalSales = Invoice::sum('total');
        $pendingPayments = Invoice::where('payment_status', '!=', 'paid')->sum('total');
        $totalInvoices = Invoice::count();
        $todayInvoices = Invoice::whereDate('invoice_date', today())->count();
        
        return view('dashboard.sales', compact(
            'invoices',
            'todaySales',
            'monthSales',
            'totalSales',
            'pendingPayments',
            'totalInvoices',
            'todayInvoices',
            'startDate',
            'endDate',
            'search',
            'paymentStatus'
        ));
    }

    public function create()
    {
        try {
            // Get all products (both active and inactive for now, can filter later)
            $productsQuery = Product::with(['productCategory', 'productSize', 'productColor'])
                ->orderBy('name', 'asc');
            
            // Get all products for now
            $products = $productsQuery->get();
            
            // If no products at all, return empty collection
            if ($products->isEmpty()) {
                $products = collect([]);
            }
            
            $products = $products->map(function($product) {
                // Calculate current stock
                $currentStock = 0;
                try {
                    $in = \App\Models\Stock::where('product_id', $product->id)->where('type', 'in')->sum('quantity');
                    $out = \App\Models\Stock::where('product_id', $product->id)->where('type', 'out')->sum('quantity');
                    $currentStock = max(0, $in - $out);
                } catch (\Exception $e) {
                    $currentStock = 0;
                }
                
                return [
                    'id' => $product->id,
                    'name' => $product->name ?? 'N/A',
                    'product_code' => $product->product_code ?? 'N/A',
                    'selling_price' => (float)($product->selling_price ?? 0),
                    'wholesale_price' => (float)($product->wholesale_price ?? 0),
                    'current_stock' => (int)$currentStock,
                    'unit' => $product->unit ?? 'pcs',
                    'category' => $product->productCategory ? $product->productCategory->name : ($product->category ?? 'N/A'),
                ];
            })
            ->filter(function($product) {
                // Filter out invalid products
                return !empty($product['id']) && !empty($product['name']);
            })
            ->values(); // Reset array keys
                
        } catch (\Exception $e) {
            $products = collect([]);
        }
            
        return view('dashboard.sales.create', compact('products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'invoice_number' => 'nullable|string|max:255|unique:invoices,invoice_number',
            'invoice_date' => 'required|date',
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'nullable|string|max:255',
            'customer_email' => 'nullable|email|max:255',
            'customer_address' => 'nullable|string',
            'attention' => 'nullable|string|max:255',
            'po_no' => 'nullable|string|max:255',
            'po_date' => 'nullable|date',
            'item_name' => 'nullable|string|max:255',
            'discount' => 'nullable|numeric|min:0',
            'tax' => 'nullable|numeric|min:0',
            'payment_status' => 'required|in:pending,partial,paid',
            'payment_method' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.price_type' => 'nullable|in:selling,wholesale',
        ]);

        // Use provided invoice number or generate one
        $invoiceNumber = $validated['invoice_number'] ?? ('INV-' . date('Ymd') . '-' . strtoupper(Str::random(6)));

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
            'customer_phone' => !empty($validated['customer_phone']) ? $validated['customer_phone'] : null,
            'customer_email' => !empty($validated['customer_email']) ? $validated['customer_email'] : null,
            'customer_address' => !empty($validated['customer_address']) ? $validated['customer_address'] : null,
            'attention' => !empty($validated['attention']) ? $validated['attention'] : null,
            'po_no' => !empty($validated['po_no']) ? $validated['po_no'] : null,
            'po_date' => !empty($validated['po_date']) ? $validated['po_date'] : null,
            'item_name' => !empty($validated['item_name']) ? $validated['item_name'] : null,
            'subtotal' => $subtotal,
            'discount' => $discount,
            'tax' => $tax,
            'total' => $total,
            'payment_status' => $validated['payment_status'],
            'payment_method' => !empty($validated['payment_method']) ? $validated['payment_method'] : null,
            'notes' => !empty($validated['notes']) ? $validated['notes'] : null,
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
                'reference_type' => 'Invoice',
                'reference_id' => $invoice->id,
                'notes' => 'Sales Invoice: ' . $invoiceNumber,
                'created_by' => auth()->id(),
            ]);
        }

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Sales invoice created successfully',
                'invoice_id' => $invoice->id,
                'redirect' => route('sales')
            ]);
        }

        return redirect()->route('sales')->with('success', 'Sales invoice created successfully!');
    }

    public function show(Invoice $invoice)
    {
        $invoice->load(['items.product.productCategory', 'creator']);
        return view('dashboard.sales.show', compact('invoice'));
    }

    public function edit(Invoice $invoice)
    {
        $invoice->load(['items.product.productCategory', 'creator']);
        
        try {
            // Get all products (both active and inactive for now, can filter later)
            $productsQuery = Product::with(['productCategory', 'productSize', 'productColor'])
                ->orderBy('name', 'asc');
            
            // Get all products for now
            $products = $productsQuery->get();
            
            // If no products at all, return empty collection
            if ($products->isEmpty()) {
                $products = collect([]);
            }
            
            $products = $products->map(function($product) {
                // Calculate current stock
                $currentStock = 0;
                try {
                    $in = \App\Models\Stock::where('product_id', $product->id)->where('type', 'in')->sum('quantity');
                    $out = \App\Models\Stock::where('product_id', $product->id)->where('type', 'out')->sum('quantity');
                    $currentStock = max(0, $in - $out);
                } catch (\Exception $e) {
                    $currentStock = 0;
                }
                
                return [
                    'id' => $product->id,
                    'name' => $product->name ?? 'N/A',
                    'product_code' => $product->product_code ?? 'N/A',
                    'selling_price' => (float)($product->selling_price ?? 0),
                    'wholesale_price' => (float)($product->wholesale_price ?? 0),
                    'current_stock' => (int)$currentStock,
                    'unit' => $product->unit ?? 'pcs',
                    'category' => $product->productCategory ? $product->productCategory->name : ($product->category ?? 'N/A'),
                ];
            })
            ->filter(function($product) {
                // Filter out invalid products
                return !empty($product['id']) && !empty($product['name']);
            })
            ->values(); // Reset array keys
                
        } catch (\Exception $e) {
            $products = collect([]);
        }
        
        // Prepare existing items data for the view
        $existingItems = $invoice->items->map(function($item) {
            $priceType = 'selling';
            try {
                if ($item->product && isset($item->product->wholesale_price) && $item->product->wholesale_price) {
                    if (abs(floatval($item->unit_price) - floatval($item->product->wholesale_price)) < 0.01) {
                        $priceType = 'wholesale';
                    }
                }
            } catch (\Exception $e) {
                // Default to selling if there's any error
            }
            return [
                'id' => $item->product_id,
                'quantity' => $item->quantity,
                'unit_price' => $item->unit_price,
                'price_type' => $priceType
            ];
        })->values();
        
        return view('dashboard.sales.edit', compact('invoice', 'products', 'existingItems'));
    }

    public function update(Request $request, Invoice $invoice)
    {
        $validated = $request->validate([
            'invoice_date' => 'required|date',
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'nullable|string|max:255',
            'customer_email' => 'nullable|email|max:255',
            'customer_address' => 'nullable|string',
            'attention' => 'nullable|string|max:255',
            'po_no' => 'nullable|string|max:255',
            'po_date' => 'nullable|date',
            'item_name' => 'nullable|string|max:255',
            'discount' => 'nullable|numeric|min:0',
            'tax' => 'nullable|numeric|min:0',
            'payment_status' => 'required|in:pending,partial,paid',
            'payment_method' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.price_type' => 'nullable|in:selling,wholesale',
        ]);

        DB::beginTransaction();
        try {
            // Restore stock for all existing items
            foreach ($invoice->items as $item) {
                Stock::create([
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'type' => 'in',
                    'reference_type' => 'Invoice',
                    'reference_id' => $invoice->id,
                    'notes' => 'Invoice Edit - Stock Restored: ' . $invoice->invoice_number,
                    'created_by' => auth()->id(),
                ]);
            }

            // Delete existing items
            $invoice->items()->delete();

            // Calculate new totals
            $subtotal = 0;
            foreach ($validated['items'] as $item) {
                $subtotal += $item['quantity'] * $item['unit_price'];
            }

            $discount = $validated['discount'] ?? 0;
            $tax = $validated['tax'] ?? 0;
            $total = $subtotal - $discount + $tax;

            // Update invoice
            $invoice->update([
                'invoice_date' => $validated['invoice_date'],
                'customer_name' => $validated['customer_name'],
                'customer_phone' => $validated['customer_phone'] ?? null,
                'customer_email' => $validated['customer_email'] ?? null,
                'customer_address' => $validated['customer_address'] ?? null,
                'attention' => $validated['attention'] ?? null,
                'po_no' => $validated['po_no'] ?? null,
                'po_date' => $validated['po_date'] ?? null,
                'item_name' => $validated['item_name'] ?? null,
                'subtotal' => $subtotal,
                'discount' => $discount,
                'tax' => $tax,
                'total' => $total,
                'payment_status' => $validated['payment_status'],
                'payment_method' => $validated['payment_method'] ?? null,
                'notes' => $validated['notes'] ?? null,
            ]);

            // Create new invoice items and update stock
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
                    'reference_type' => 'Invoice',
                    'reference_id' => $invoice->id,
                    'notes' => 'Sales Invoice Updated: ' . $invoice->invoice_number,
                    'created_by' => auth()->id(),
                ]);
            }

            DB::commit();

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Sales invoice updated successfully',
                    'invoice_id' => $invoice->id,
                    'redirect' => route('sales')
                ]);
            }

            return redirect()->route('sales')->with('success', 'Sales invoice updated successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to update invoice: ' . $e->getMessage()
                ], 500);
            }

            return back()->withInput()->with('error', 'Failed to update invoice: ' . $e->getMessage());
        }
    }

    public function print(Invoice $invoice)
    {
        $invoice->load(['items.product.productCategory', 'creator']);
        
        $settings = \App\Models\Settings::getSettings();
        $logoBase64 = null;

        // Helper to convert image file to base64 (safe for Dompdf)
        $encodeImage = function (array $paths) {
            foreach ($paths as $path) {
                if (file_exists($path) && is_file($path)) {
                    try {
                        $imageData = file_get_contents($path);
                        $imageInfo = @getimagesize($path);
                        if ($imageInfo !== false) {
                            $mimeType = $imageInfo['mime'] ?? 'image/png';
                            return 'data:' . $mimeType . ';base64,' . base64_encode($imageData);
                        }
                    } catch (\Exception $e) {
                        continue;
                    }
                }
            }
            return null;
        };

        // Company logo (from settings)
        if ($settings->company_logo) {
            $logoBase64 = $encodeImage([
                storage_path('app/public/' . $settings->company_logo),
                public_path('storage/' . $settings->company_logo),
                storage_path('app/' . $settings->company_logo),
            ]);
        }

        // Notebook-style assets
        $notebookHeaderLogo = $encodeImage([
            public_path('storage/notepedimage/Eak43SxD8HMSdJXdmhZ1hCFeA88sHWNSjTpynE3T.jpg'),
        ]);

        $notebookQuoteLogo = $encodeImage([
            public_path('storage/notepedimage/header_side_logo.png'),
        ]);

        $notebookWatermark = $encodeImage([
            public_path('storage/notepedimage/wathermarklogonootpade.png'),
        ]);

        // Get background image (AC Pad - Copy.jpg)
        $backgroundImageBase64 = $this->getImageBase64('storage/pdf-image/AC Pad - Copy.jpg');
        
        // Return HTML view with action buttons (Print and PDF download)
        // Users can use the action buttons to print or download PDF
        return view('dashboard.sales.print', compact(
            'invoice',
            'settings',
            'logoBase64',
            'notebookHeaderLogo',
            'notebookQuoteLogo',
            'notebookWatermark',
            'backgroundImageBase64'
        ));
    }

    public function destroy(Invoice $invoice)
    {
        // Restore stock for all items
        foreach ($invoice->items as $item) {
            Stock::create([
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'type' => 'in',
                'reference_type' => 'Invoice',
                'reference_id' => $invoice->id,
                'notes' => 'Invoice Deleted: ' . $invoice->invoice_number,
                'created_by' => auth()->id(),
            ]);
        }
        
        $invoice->items()->delete();
        $invoice->delete();

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Sales invoice deleted successfully'
            ]);
        }

        return redirect()->route('sales')->with('success', 'Sales invoice deleted successfully!');
    }

    public function exportPdf(Request $request)
    {
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');
        $search = $request->get('search');
        $paymentStatus = $request->get('payment_status', 'all');
        $type = $request->get('type', 'filtered'); // filtered, today, monthly, total
        
        $invoicesQuery = Invoice::with(['items.product', 'creator']);
        
        // Apply filters based on type
        if ($type === 'today') {
            $invoicesQuery->whereDate('invoice_date', today());
        } elseif ($type === 'monthly') {
            $invoicesQuery->whereMonth('invoice_date', now()->month)
                ->whereYear('invoice_date', now()->year);
        } elseif ($type === 'total') {
            // No date filter for total
        } else {
            // Filtered - apply date filters
            if ($startDate) {
                $invoicesQuery->whereDate('invoice_date', '>=', $startDate);
            }
            if ($endDate) {
                $invoicesQuery->whereDate('invoice_date', '<=', $endDate);
            }
        }
        
        if ($paymentStatus !== 'all') {
            $invoicesQuery->where('payment_status', $paymentStatus);
        }
        if ($search) {
            $invoicesQuery->where(function($q) use ($search) {
                $q->where('invoice_number', 'like', '%' . $search . '%')
                  ->orWhere('customer_name', 'like', '%' . $search . '%')
                  ->orWhere('customer_phone', 'like', '%' . $search . '%')
                  ->orWhere('customer_email', 'like', '%' . $search . '%');
            });
        }
        
        $invoices = $invoicesQuery->orderBy('invoice_date', 'desc')->get();
        
        // Calculate totals
        $totalAmount = $invoices->sum('total');
        $totalInvoices = $invoices->count();
        $paidInvoices = $invoices->where('payment_status', 'paid')->count();
        $pendingInvoices = $invoices->where('payment_status', '!=', 'paid')->count();
        
        $settings = \App\Models\Settings::getSettings();
        $backgroundImageBase64 = $this->getImageBase64('storage/pdf-image/AC Pad - Copy.jpg');
        
        $generatedAt = now();
        $filters = [
            'type' => $type,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'search' => $search,
            'payment_status' => $paymentStatus,
        ];
        
        return view('dashboard.sales-list-pdf', compact(
            'invoices',
            'totalAmount',
            'totalInvoices',
            'paidInvoices',
            'pendingInvoices',
            'settings',
            'backgroundImageBase64',
            'generatedAt',
            'filters'
        ));
    }
    
    public function exportTodayPdf()
    {
        return $this->exportPdf(new Request(['type' => 'today']));
    }
    
    public function exportMonthlyPdf()
    {
        return $this->exportPdf(new Request(['type' => 'monthly']));
    }
    
    public function exportTotalPdf()
    {
        return $this->exportPdf(new Request(['type' => 'total']));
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
}

