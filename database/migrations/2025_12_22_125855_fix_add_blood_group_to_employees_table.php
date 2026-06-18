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
        // Check if column exists before adding
        if (!Schema::hasColumn('employees', 'blood_group')) {
            Schema::table('employees', function (Blueprint $table) {
                $table->string('blood_group', 5)->nullable()->after('gender');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('employees', 'blood_group')) {
            Schema::table('employees', function (Blueprint $table) {
                $table->dropColumn('blood_group');
            });
        }
    }
};
