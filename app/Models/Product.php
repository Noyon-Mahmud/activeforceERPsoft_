<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    protected $fillable = [
        'product_code',
        'name',
        'description',
        'category',
        'category_id',
        'size_id',
        'color_id',
        'weight',
        'unit',
        'purchase_price',
        'selling_price',
        'wholesale_price',
        'reorder_level',
        'image',
        'is_active',
    ];

    protected $casts = [
        'purchase_price' => 'decimal:2',
        'selling_price' => 'decimal:2',
        'wholesale_price' => 'decimal:2',
        'weight' => 'decimal:3',
        'is_active' => 'boolean',
    ];

    /**
     * Get the category for the product.
     */
    public function productCategory(): BelongsTo
    {
        return $this->belongsTo(ProductCategory::class, 'category_id');
    }

    /**
     * Get the size for the product.
     */
    public function productSize(): BelongsTo
    {
        return $this->belongsTo(ProductSize::class, 'size_id');
    }

    /**
     * Get the color for the product.
     */
    public function productColor(): BelongsTo
    {
        return $this->belongsTo(ProductColor::class, 'color_id');
    }

    /**
     * Get the stocks for the product.
     */
    public function stocks(): HasMany
    {
        return $this->hasMany(Stock::class);
    }

    /**
     * Get current stock quantity
     */
    public function getCurrentStockAttribute(): int
    {
        $in = Stock::where('product_id', $this->id)->where('type', 'in')->sum('quantity');
        $out = Stock::where('product_id', $this->id)->where('type', 'out')->sum('quantity');
        return max(0, $in - $out);
    }

    /**
     * Get purchase items
     */
    public function purchaseItems(): HasMany
    {
        return $this->hasMany(PurchaseItem::class);
    }

    /**
     * Get invoice items
     */
    public function invoiceItems(): HasMany
    {
        return $this->hasMany(InvoiceItem::class);
    }
}

