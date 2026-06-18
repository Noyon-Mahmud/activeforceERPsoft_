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
        Schema::table('employees', function (Blueprint $table) {
            $table->string('father_name')->nullable()->after('last_name');
            $table->text('local_address')->nullable()->after('address');
            $table->text('permanent_address')->nullable()->after('local_address');
            $table->string('account_holder_name')->nullable()->after('notes');
            $table->string('account_number')->nullable()->after('account_holder_name');
            $table->string('bank_name')->nullable()->after('account_number');
            $table->string('ifsc_code')->nullable()->after('bank_name');
            $table->string('pan_number')->nullable()->after('ifsc_code');
            $table->string('branch')->nullable()->after('pan_number');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropColumn([
                'father_name',
                'local_address',
                'permanent_address',
                'account_holder_name',
                'account_number',
                'bank_name',
                'ifsc_code',
                'pan_number',
                'branch'
            ]);
        });
    }
};
