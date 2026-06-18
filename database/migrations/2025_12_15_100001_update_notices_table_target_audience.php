<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // First, convert existing enum values to JSON array
        $notices = DB::table('notices')->get();
        
        Schema::table('notices', function (Blueprint $table) {
            $table->dropColumn('target_audience');
        });
        
        Schema::table('notices', function (Blueprint $table) {
            $table->json('target_audience')->nullable()->after('end_date');
        });
        
        // Convert existing data
        foreach ($notices as $notice) {
            $oldValue = $notice->target_audience ?? 'all';
            DB::table('notices')
                ->where('id', $notice->id)
                ->update(['target_audience' => json_encode([$oldValue])]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Convert JSON back to enum
        $notices = DB::table('notices')->get();
        
        Schema::table('notices', function (Blueprint $table) {
            $table->dropColumn('target_audience');
        });
        
        Schema::table('notices', function (Blueprint $table) {
            $table->enum('target_audience', ['all', 'employees', 'managers', 'admin'])->default('all')->after('end_date');
        });
        
        // Convert existing data back
        foreach ($notices as $notice) {
            $jsonValue = json_decode($notice->target_audience, true);
            $enumValue = is_array($jsonValue) && count($jsonValue) > 0 ? $jsonValue[0] : 'all';
            DB::table('notices')
                ->where('id', $notice->id)
                ->update(['target_audience' => $enumValue]);
        }
    }
};

