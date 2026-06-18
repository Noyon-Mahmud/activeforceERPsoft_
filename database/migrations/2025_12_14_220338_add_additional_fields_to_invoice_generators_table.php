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
        Schema::table('invoice_generators', function (Blueprint $table) {
            $table->string('attention')->nullable()->after('bill_to_address');
            $table->string('po_no')->nullable()->after('attention');
            $table->date('po_date')->nullable()->after('po_no');
            $table->string('item_name')->nullable()->after('po_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('invoice_generators', function (Blueprint $table) {
            $table->dropColumn(['attention', 'po_no', 'po_date', 'item_name']);
        });
    }
};
