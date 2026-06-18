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
            $table->enum('bill_type', ['income', 'expense'])->nullable()->after('status');
        });

        Schema::table('incomes', function (Blueprint $table) {
            $table->unsignedBigInteger('bill_id')->nullable()->after('id');
            $table->foreign('bill_id')->references('id')->on('bills')->onDelete('cascade');
        });

        Schema::table('expenses', function (Blueprint $table) {
            $table->unsignedBigInteger('bill_id')->nullable()->after('id');
            $table->foreign('bill_id')->references('id')->on('bills')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('expenses', function (Blueprint $table) {
            $table->dropForeign(['bill_id']);
            $table->dropColumn('bill_id');
        });

        Schema::table('incomes', function (Blueprint $table) {
            $table->dropForeign(['bill_id']);
            $table->dropColumn('bill_id');
        });

        Schema::table('bills', function (Blueprint $table) {
            $table->dropColumn('bill_type');
        });
    }
};
