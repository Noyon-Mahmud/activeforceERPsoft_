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
        Schema::table('products', function (Blueprint $table) {
            // Add weight field (in kg) first
            $table->decimal('weight', 10, 3)->nullable()->after('unit')->comment('Weight in kg');
            
            // Add foreign keys for category, size, color
            $table->foreignId('category_id')->nullable()->after('category')->constrained('product_categories')->onDelete('set null');
            $table->foreignId('size_id')->nullable()->after('category_id')->constrained('product_sizes')->onDelete('set null');
            $table->foreignId('color_id')->nullable()->after('size_id')->constrained('product_colors')->onDelete('set null');
            
            // Keep old category field for backward compatibility but make it nullable
            // We'll migrate data later if needed
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
            $table->dropForeign(['size_id']);
            $table->dropForeign(['color_id']);
            $table->dropColumn(['category_id', 'size_id', 'color_id', 'weight']);
        });
    }
};

