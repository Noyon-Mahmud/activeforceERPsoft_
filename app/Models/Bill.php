<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use App\Models\InvoiceGenerator;

class Bill extends Model
{
    protected $fillable = [
        'bill_no',
        'bill_date',
        'subtotal',
        'vat',
        'tax',
        'vat_percent',
        'tax_percent',
        'discount_percent',
        'discount_amount',
        'customer_name',
        'customer_address',
        'attention',
        'po_no',
        'po_date',
        'item_name',
        'items',
        'total_amount',
        'status',
        'payment_method',
        'payment_reference',
        'created_by',
        'thanks_regards_name',
        'thanks_regards_title',
        'authorized_by_name',
        'authorized_by_title',
        'attachment',
        'subject',
        'background_image',
        'terms_conditions',
        'bill_type',
        'advance_amount',
        'due_amount',
        'source',
    ];

    protected $casts = [
        'bill_date' => 'date',
        'po_date' => 'date',
        'items' => 'array',
        'total_amount' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'vat' => 'decimal:2',
        'tax' => 'decimal:2',
        'vat_percent' => 'decimal:2',
        'tax_percent' => 'decimal:2',
        'discount_percent' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'terms_conditions' => 'array',
        'advance_amount' => 'decimal:2',
        'due_amount' => 'decimal:2',
    ];

    /**
     * Get the user that created the bill.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the income record associated with this bill (if bill_type is income).
     */
    public function income(): HasOne
    {
        return $this->hasOne(Income::class, 'bill_id');
    }

    /**
     * Get the expense record associated with this bill (if bill_type is expense).
     */
    public function expense(): HasOne
    {
        return $this->hasOne(Expense::class, 'bill_id');
    }

    /**
     * Generate the next bill number for a user.
     *
     * Pattern (as per requirement): A8 + [3 digit running serial] + [2 digit year]
     * Example current year 2025:
     *   First bill of year:  A815025  (serial 150, year 25)
     *   Next:                A815125  (serial 151, year 25)
     */
    public static function generateNextNumberForUser(int $userId): string
    {
        $fixedPrefix = 'A8';
        $yearSuffix = now()->format('y'); // e.g. '25'
        $startSerial = 150; // starting serial (can be changed later if needed)

        $maxSerial = null;

        // Last bill for this user/year
        $lastBill = self::where('created_by', $userId)
            ->where('bill_no', 'like', $fixedPrefix.'___'.$yearSuffix)
            ->orderByDesc('id')
            ->first();

        if ($lastBill && preg_match('/^'.preg_quote($fixedPrefix, '/').'(\d{3})'.$yearSuffix.'$/', $lastBill->bill_no, $matches)) {
            $maxSerial = (int) $matches[1];
        }

        // Last invoice for this user/year (to keep shared series)
        $lastInvoice = InvoiceGenerator::where('created_by', $userId)
            ->where('invoice_no', 'like', $fixedPrefix.'___'.$yearSuffix)
            ->orderByDesc('id')
            ->first();

        if ($lastInvoice && preg_match('/^'.preg_quote($fixedPrefix, '/').'(\d{3})'.$yearSuffix.'$/', $lastInvoice->invoice_no, $matches)) {
            $invoiceSerial = (int) $matches[1];
            $maxSerial = $maxSerial !== null ? max($maxSerial, $invoiceSerial) : $invoiceSerial;
        }

        if ($maxSerial !== null) {
            $nextSerial = $maxSerial + 1;
        } else {
            // First number for this year
            $nextSerial = $startSerial;
        }

        $serialPart = str_pad((string) $nextSerial, 3, '0', STR_PAD_LEFT);

        return $fixedPrefix.$serialPart.$yearSuffix;
    }
}

