<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bills', function (Blueprint $table) {
            $table->decimal('vat_percent', 8, 2)->nullable()->default(0)->after('vat');
            $table->decimal('tax_percent', 8, 2)->nullable()->default(0)->after('tax');
        });
    }

    public function down(): void
    {
        Schema::table('bills', function (Blueprint $table) {
            $table->dropColumn(['vat_percent', 'tax_percent']);
        });
    }
};


