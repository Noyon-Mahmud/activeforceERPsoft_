<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Bill;

class InvoiceGenerator extends Model
{
    protected $fillable = [
        'invoice_no',
        'invoice_date',
        'bill_to_name',
        'bill_to_address',
        'attention',
        'po_no',
        'po_date',
        'item_name',
        'ship_to_name',
        'ship_to_address',
        'items',
        'subtotal',
        'tax',
        'tax_percent',
        'total_amount',
        'status',
        'created_by',
        'thanks_regards_name',
        'thanks_regards_title',
        'authorized_by_name',
        'authorized_by_title',
        'attachment',
    ];

    protected $casts = [
        'invoice_date' => 'date',
        'po_date' => 'date',
        'items' => 'array',
        'subtotal' => 'decimal:2',
        'tax' => 'decimal:2',
        'tax_percent' => 'decimal:2',
        'total_amount' => 'decimal:2',
    ];

    /**
     * Get the user that created the invoice.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Generate the next invoice number for a user.
     *
     * Pattern (as per requirement): A8 + [3 digit running serial] + [2 digit year]
     * Example current year 2025:
     *   First invoice of year:  A815025  (serial 150, year 25)
     *   Next:                  A815125  (serial 151, year 25)
     */
    public static function generateNextNumberForUser(int $userId): string
    {
        // Use the same shared series as Bill numbers
        return Bill::generateNextNumberForUser($userId);
    }
}

