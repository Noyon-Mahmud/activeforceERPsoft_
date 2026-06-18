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
            $table->string('attention')->nullable()->after('customer_address');
            $table->string('po_no')->nullable()->after('attention');
            $table->date('po_date')->nullable()->after('po_no');
            $table->string('item_name')->nullable()->after('po_date');
            $table->string('subject')->nullable()->after('item_name');
            $table->string('thanks_regards_name')->nullable()->after('subject')->default('Md. Abdul Aziz');
            $table->string('thanks_regards_title')->nullable()->after('thanks_regards_name')->default('Accounts & Admin');
            $table->string('authorized_by_name')->nullable()->after('thanks_regards_title')->default('Md. Mahadi Hasan');
            $table->string('authorized_by_title')->nullable()->after('authorized_by_name')->default('Chief Executive Officer');
            $table->text('attachment')->nullable()->after('authorized_by_title');
        });
    }


    public function down(): void
    {
        Schema::table('bills', function (Blueprint $table) {
            $table->dropColumn(['attention', 'po_no', 'po_date', 'item_name', 'subject', 'thanks_regards_name', 'thanks_regards_title', 'authorized_by_name', 'authorized_by_title', 'attachment']);
        });
    }
};
