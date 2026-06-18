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
        Schema::table('receivables', function (Blueprint $table) {
            $table->string('title')->nullable()->after('id');
            $table->string('income_no')->nullable()->after('title');
            $table->string('source')->nullable()->after('income_no');
            $table->text('description')->nullable()->after('source');
            $table->string('payment_method')->nullable()->after('amount');
            $table->string('reference')->nullable()->after('payment_method');
            $table->text('notes')->nullable()->after('reference');
            $table->foreignId('income_id')->nullable()->constrained('incomes')->onDelete('set null')->after('created_by');
        });

        Schema::table('payables', function (Blueprint $table) {
            $table->string('title')->nullable()->after('id');
            $table->string('expense_no')->nullable()->after('title');
            $table->string('category')->nullable()->after('expense_no');
            $table->text('description')->nullable()->after('category');
            $table->string('payment_method')->nullable()->after('amount');
            $table->string('vendor')->nullable()->after('payment_method');
            $table->string('reference')->nullable()->after('vendor');
            $table->text('notes')->nullable()->after('reference');
            $table->foreignId('expense_id')->nullable()->constrained('expenses')->onDelete('set null')->after('created_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('receivables', function (Blueprint $table) {
            $table->dropForeign(['income_id']);
            $table->dropColumn(['title', 'income_no', 'source', 'description', 'payment_method', 'reference', 'notes', 'income_id']);
        });

        Schema::table('payables', function (Blueprint $table) {
            $table->dropForeign(['expense_id']);
            $table->dropColumn(['title', 'expense_no', 'category', 'description', 'payment_method', 'vendor', 'reference', 'notes', 'expense_id']);
        });
    }
};
