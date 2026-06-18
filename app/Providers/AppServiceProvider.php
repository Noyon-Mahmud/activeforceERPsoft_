<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;
use App\Models\InvoiceGenerator;
use App\Models\Bill;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Explicit route model binding for InvoiceGenerator
        Route::bind('invoiceGenerator', function ($value) {
            return InvoiceGenerator::findOrFail($value);
        });

        // Explicit route model binding for Bill
        Route::bind('bill', function ($value) {
            return Bill::findOrFail($value);
        });
    }
}
