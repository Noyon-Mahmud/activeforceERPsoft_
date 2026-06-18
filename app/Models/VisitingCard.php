<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VisitingCard extends Model
{
    protected $fillable = [
        'name',
        'designation',
        'phone',
        'phone2',
        'email',
        'website',
        'company_name',
        'company_address',
        'company_phone',
        'company_email',
        'company_website',
        'created_by',
    ];

    /**
     * Get the user that created the visiting card.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}


