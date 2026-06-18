<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Settings extends Model
{
    protected $fillable = [
        'company_name',
        'company_email',
        'company_phone',
        'company_address',
        'company_logo',
        'company_favicon',
        'company_website',
        'system_name',
        'timezone',
        'date_format',
        'time_format',
        'currency',
        'currency_symbol',
        'language',
        'mail_driver',
        'mail_host',
        'mail_port',
        'mail_username',
        'mail_password',
        'mail_encryption',
        'mail_from_address',
        'mail_from_name',
        'session_timeout',
        'maintenance_mode',
        'footer_text',
        'current_balance',
    ];

    protected $casts = [
        'maintenance_mode' => 'boolean',
        'session_timeout' => 'integer',
        'current_balance' => 'decimal:2',
    ];

    /**
     * Get settings as key-value pairs
     */
    public static function getSettings()
    {
        $settings = self::first();
        if (!$settings) {
            $settings = self::create([]);
        }
        return $settings;
    }
}
