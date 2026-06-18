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
            $table->string('thanks_regards_name')->nullable()->after('item_name')->default('Md. Abdul Aziz');
            $table->string('thanks_regards_title')->nullable()->after('thanks_regards_name')->default('Accounts & Admin');
            $table->string('authorized_by_name')->nullable()->after('thanks_regards_title')->default('Md. Mahadi Hasan');
            $table->string('authorized_by_title')->nullable()->after('authorized_by_name')->default('Chief Executive Officer');
            $table->text('attachment')->nullable()->after('authorized_by_title');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('invoice_generators', function (Blueprint $table) {
            $table->dropColumn(['thanks_regards_name', 'thanks_regards_title', 'authorized_by_name', 'authorized_by_title', 'attachment']);
        });
    }
};
