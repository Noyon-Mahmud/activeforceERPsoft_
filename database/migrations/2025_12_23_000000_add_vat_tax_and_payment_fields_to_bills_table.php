<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('bills', function (Blueprint $table) {
            // Monetary breakdown
            $table->decimal('subtotal', 12, 2)->default(0)->after('items');
            $table->decimal('vat', 12, 2)->nullable()->default(0)->after('subtotal');
            $table->decimal('tax', 12, 2)->nullable()->default(0)->after('vat');

            // Receipt / payment info
            $table->string('payment_method')->nullable()->after('status'); // cash, bank, cheque
            $table->string('payment_reference')->nullable()->after('payment_method'); // cheque no, bank ref, etc.
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bills', function (Blueprint $table) {
            $table->dropColumn(['subtotal', 'vat', 'tax', 'payment_method', 'payment_reference']);
        });
    }
};


